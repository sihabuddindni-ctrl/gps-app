<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        // Tampilkan view 'settings.index' dan kirim data user ke sana
        return view('settings.index', compact('user'));
    }

    
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi input: pastikan speed_limit adalah angka
        $request->validate([
            'speed_limit' => 'required|numeric|min:0',
        ]);

        // Simpan atau update data di tabel user_profiles
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id], // Cari berdasarkan user_id
            ['speed_limit' => $request->speed_limit] // Data yang akan diupdate/dibuat
        );

        // Arahkan kembali ke halaman settings dengan pesan sukses
        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil disimpan!');
    }

    public function showNotificationSettings()
    {
        $user = Auth::user();
        
        return view('settings.notifications', compact('user'));
    }
    
}