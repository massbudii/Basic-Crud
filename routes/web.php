<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/data-produk', [ProductController::class, 'index'])->name('produk.tampil');
Route::get('/data-produk/create', [ProductController::class, 'create'])->name('produk.create');
Route::post('/data-produk/store', [ProductController::class, 'store'])->name('produk.store');
Route::get('/data-produk/edit/{id}', [ProductController::class, 'edit'])->name('produk.edit');
Route::put('/data-produk/update/{id}', [ProductController::class, 'update'])->name('produk.update');
Route::delete('/data-produk/delete/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');
