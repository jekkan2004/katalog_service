<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProdukController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini kamu bisa daftarin semua route API.
| Route otomatis prefix: /api/...
|
*/

// Route default untuk cek API jalan
Route::get('/ping', function () {
    return response()->json(['message' => 'API OK']);
});

// Resource route untuk produk
Route::apiResource('produks', ProdukController::class);
