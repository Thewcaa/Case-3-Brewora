<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\IngredientController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/auth/token', [AuthTokenController::class, 'store'])->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/auth/logout', [AuthTokenController::class, 'destroy']);

    Route::apiResource('products', ProductController::class)->names('api.products');
    Route::apiResource('ingredients', IngredientController::class)->names('api.ingredients');
});
