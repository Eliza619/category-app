<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryApiController;

// GET semua kategori
Route::get('/categories', [CategoryApiController::class, 'index']);

// GET detail kategori berdasarkan ID
Route::get('/categories/{category}', [CategoryApiController::class, 'show']);

// POST tambah kategori
Route::post('/categories', [CategoryApiController::class, 'store']);

// PUT update kategori
Route::put('/categories/{category}', [CategoryApiController::class, 'update']);

// PATCH update sebagian data kategori (opsional)
Route::patch('/categories/{category}', [CategoryApiController::class, 'update']);

// DELETE hapus kategori
Route::delete('/categories/{category}', [CategoryApiController::class, 'destroy']);