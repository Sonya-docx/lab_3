<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CatalogController;

Route::get('/catalog', [CatalogController::class, 'index'])
    ->name('api.catalog.index');

Route::get('/catalog/{slug}', [CatalogController::class, 'show'])
    ->name('api.catalog.show');

Route::get('/test-response', function () {
    return response()->json([
        'message' => 'Тестова відповідь',
    ], 422);
});