<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider within the
| "api" middleware group. All routes are prefixed with /api.
|
*/

// Product Events
Route::post('/product/view', [ProductController::class, 'trackView']);
Route::post('/product/purchase', [ProductController::class, 'trackPurchase']);

// Product Stats
Route::get('/product/{id}/stats', [ProductController::class, 'stats']);

// Product Listings (bonus)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/product/{id}', [ProductController::class, 'show']);
