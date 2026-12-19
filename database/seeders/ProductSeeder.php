<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            throw new \RuntimeException(
                'Спочатку потрібно створити категорії!'
            );
        }

        Product::query()->delete();

        Product::factory()
            ->count(12)
            ->sequence(fn ($sequence) => [
                'category_id' => $categories[
                    $sequence->index % $categories->count()
                ]->id,
            ])
            ->create();
    }
}
