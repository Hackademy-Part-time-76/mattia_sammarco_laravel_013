<?php

use App\Http\Controllers\Anime;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [Anime::class, 'welcome']);

Route::get('/category/{id}', [Anime::class, 'category'])->name('category');
Route::get('/anime/{id}', [Anime::class, 'anime'])->name('anime');

Route::get('/prodotti', function () {
    return Product::all();
});
