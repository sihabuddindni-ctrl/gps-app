<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        // Cek apakah bahasa yang dipilih ada di dalam daftar yang kita sediakan
        if (in_array($locale, ['en', 'id', 'jv', 'de', 'pt', 'es'])) {

            // Simpan pilihan bahasa ke dalam session
            Session::put('locale', $locale);
        }

        // Kembalikan pengguna ke halaman yang mereka buka sebelumnya
        return redirect()->back();
    }
}