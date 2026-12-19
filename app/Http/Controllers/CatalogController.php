<?php

namespace App\Http\Controllers;

use App\Data\CatalogFilterData;
use App\Services\CatalogService;
use App\Http\Requests\CatalogFilterRequest;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalogService
    ) {}

    public function index(CatalogFilterRequest $request): View {
        // dd($request->query('q'));
        $validated = $request->validated();
    
        $filters = CatalogFilterData::fromArray($validated);

        $items = $this->catalogService->paginate($filters);
        $categories = $this->catalogService->categories();

        $items->appends(collect($validated)->except('page')->all());

        return view('catalog.index', [
            'items' => $items,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    public function show(string $slug): View
    {
        $item = $this->catalogService->findBySlug($slug);

        return view('catalog.show', [
            'item' => $item,
        ]);
    }
}
