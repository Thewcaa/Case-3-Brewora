<?php

use App\Http\Controllers\AuthController;
use App\Livewire\ApiTokens\Index as ApiTokensIndex;
use App\Livewire\Categories\Index as CategoriesIndex;
use App\Livewire\Dashboard;
use App\Livewire\Ingredients\Index as IngredientsIndex;
use App\Livewire\Products\Index as ProductsIndex;
use App\Livewire\Trash\Index as TrashIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/categories', CategoriesIndex::class)->name('categories.index');
    Route::get('/products', ProductsIndex::class)->name('products.index');
    Route::get('/ingredients', IngredientsIndex::class)->name('ingredients.index');
    Route::get('/trash', TrashIndex::class)->name('trash.index');
    Route::get('/api-tokens', ApiTokensIndex::class)->name('api-tokens.index');
});
