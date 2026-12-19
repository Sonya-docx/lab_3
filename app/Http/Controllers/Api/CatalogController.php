<?php

namespace App\Http\Controllers\Api;

use App\Data\CatalogFilterData;
use App\Http\Controllers\Controller;
use App\Http\Requests\CatalogFilterRequest;
use App\Http\Resources\ProductResource;
use App\Services\CatalogService;

class CatalogController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalogService
    ) {}

    // Отримання списку оголошень
    public function index(CatalogFilterRequest $request)
    {
        $validated = $request->validated();

        $filters = CatalogFilterData::fromArray($validated);

        $items = $this->catalogService->paginate($filters);

        return ProductResource::collection($items);
    }

    // Отримання одного оголошення за slug
    public function show(string $slug)
    {
        $item = $this->catalogService->findBySlug($slug);

        return new ProductResource($item);
    }
}

