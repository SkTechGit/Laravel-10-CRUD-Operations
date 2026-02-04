<<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// INDEX route (ADD THIS)
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// CREATE + STORE
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');

Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');


Route::resource('products', ProductController::class);
