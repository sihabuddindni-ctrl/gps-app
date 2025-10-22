<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LocationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/track', [LocationController::class, 'store']);

Route::get('/tes', function () {
    return response()->json([
        'status' => 'Sukses',
        'pesan' => 'Halo! API dari Laravel saya sudah berjalan!'
    ]);
});

// --- BAGIAN UNTUK BUKU ---
Route::get('/buku', [BookController::class, 'index']);
Route::post('/buku', [BookController::class, 'store']);
Route::get('/buku/{id}', [BookController::class, 'show']);Route::put('/buku/{id}', [BookController::class, 'update']);
Route::delete('/buku/{id}', [BookController::class, 'destroy']);