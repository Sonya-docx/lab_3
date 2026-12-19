<?php

namespace App\Http\Controllers;

use App\Data\CatalogFilterData;
use App\Http\Requests\CatalogFilterRequest;
use App\Services\CatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalogService
    ) {}

    
 public function index(CatalogFilterRequest $request): View
    {
        $filters = CatalogFilterData::fromArray(
            $request->validated()
        );

        $categories = $this->catalogService->categories();
        $items = $this->catalogService->featured(3);

        return view('home', [
            'categories' => $categories,
            'items' => $items,
            'filters' => $filters,
        ]);
    }
}
