<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| 1. AREA PUBLIK (Bisa diakses TANPA Token)
|--------------------------------------------------------------------------
*/
// PENTING: Jangan taruh categories/products di sini kalau mau diproteksi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login'); // <-- Bagus, ini sudah benar ada name-nya

/*
|--------------------------------------------------------------------------
| 2. AREA PRIVATE (Harus bawa Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Logout butuh token biar sistem tahu siapa yang mau logout
    Route::post('/logout', [AuthController::class, 'logout']); 
    
    // User profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD Produk & Kategori (Hanya bisa diakses kalau punya token)
    Route::apiResource('/categories', CategoryController::class);
    Route::apiResource('/products', ProductController::class);
});