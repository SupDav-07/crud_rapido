<?php

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::resource('products', ProductController::class);

Route::redirect('/', '/products');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::post('/productos/procesar', [ProductoController::class, 'procesar'])->name('productos.procesar');