<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Mail\SendOtpMail;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // --- Logika OTP Dimulai Di Sini ---

        // 1. Generate 6 digit OTP
        $otp = rand(100000, 999999);

        // 2. Simpan OTP dan waktu kedaluwarsa ke user
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(10); // OTP berlaku 10 menit
        $user->save();

        // 3. Kirim OTP ke email user
        Mail::to($user->email)->send(new SendOtpMail($otp));
        
        // Baris event ini boleh tetap ada
        event(new Registered($user));

        // Kita HAPUS Auth::login($user); dan redirect ke dashboard.
        // Ganti dengan redirect ke halaman verifikasi OTP.
        return redirect()->route('otp.verification')->with('email', $user->email);
    }
}