<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreLocationRequest; // 1. Panggil file validasi kita
use App\Models\Location;                         // 2. Panggil Model Location untuk menyimpan ke database

class LocationController extends Controller
{
    // Nama fungsinya 'store' yang berarti menyimpan
    public function store(StoreLocationRequest $request) // 3. Gunakan StoreLocationRequest, bukan Request biasa
    {
        // 4. Jika validasi lolos, kode di bawah ini akan dijalankan
        Location::create([
            'device_id'  => $request->device_id,
            'latitude'   => $request->latitude,
            'longitude'  => $request->longitude,
            'tracked_at' => now() // Kita pakai waktu server saat data diterima
        ]);

        // 5. Beri respons sukses dalam format JSON
        return response()->json(['message' => 'Location data stored successfully'], 201);
    }
}