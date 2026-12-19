<?php

namespace App\Services;

use App\Data\CatalogFilterData;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CatalogService
{
    public function featured(int $limit = 3): Collection
    {
        return Product::query()
            ->with('category')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->limit(max(0, $limit))
            ->get();
    }

    public function paginate(
        CatalogFilterData $filters
    ): LengthAwarePaginator {

        $query = Product::query()
            ->with('category')
            ->where('status', 'published');

        // Пошук за назвою або коротким описом
        if ($filters->q !== null && trim($filters->q) !== '') {
            $q = trim($filters->q);

            $query->where(function (Builder $query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%");
            });
        }

        // Фільтрація за назвою категорії
        if ($filters->category !== null && $filters->category !== '') {
            $query->whereHas('category', function (Builder $query) use ($filters) {
                $query->where('name', $filters->category);
            });
        }

        // Фільтрація за операцією
        if ($filters->operation !== null && $filters->operation !== '') {
            $query->where('operation', $filters->operation);
        }

        // Сортування
        switch ($filters->sort) {
            case 'price_asc':
                $query->orderBy('price')->orderBy('id');
                break;

            case 'price_desc':
                $query->orderByDesc('price')->orderByDesc('id');
                break;

            case 'newest':
            default:
                $query->orderByDesc('published_at')
                    ->orderByDesc('id');
                break;
        }

        // Пагінація
        return $query->paginate(
            $filters->perPage,
            ['*'],
            'page',
            $filters->page
        );
    }


    public function findBySlug(string $slug): Product
    {
        return Product::query()
        ->with('category')
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();
    }

    public function categories(): Collection {
        return Category::query()
                ->orderBy('name')
                ->get();
    }

    public function count(): int {
        return Product::query()->count();
    }

}