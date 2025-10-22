<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LanguageMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek jika ada pilihan bahasa di session
        if (Session::has('locale')) {
            // Atur bahasa aplikasi sesuai pilihan di session
            App::setLocale(Session::get('locale'));
        }

        // Lanjutkan ke halaman yang dituju
        return $next($request);
    }
}