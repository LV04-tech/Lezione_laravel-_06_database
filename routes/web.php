<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/product/create',[ProductController::class,'store'])->name('product.store');
route::get('/product/index', [ProductController::class, 'index'])->name('product.index');