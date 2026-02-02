<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\ProdukController;

//rute utama
Route::get('/', [ProdukController::class, 'index'])->name('produk.index');
// rute import data API
Route::get('/import-data', [ApiController::class, 'import']);

// rute tambah
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
//rute edit 
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');

// Route Delete (Hapus)
Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');