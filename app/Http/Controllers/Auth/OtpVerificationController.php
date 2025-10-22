<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OtpVerificationController extends Controller
{
    /**
     * Menampilkan halaman form OTP.
     */
    public function show()
    {
        return view('auth.otp_verification');
    }

    /**
     * Memproses verifikasi OTP.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|numeric|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        if ($user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan daftar ulang.']);
        }

        // Jika semua benar, verifikasi user
        $user->email_verified_at = now();
        $user->otp = null; // Hapus OTP setelah berhasil
        $user->otp_expires_at = null;
        $user->save();

        // Login user
        Auth::login($user);

        return redirect(route('dashboard', absolute: false))->with('status', 'Akun Anda berhasil diverifikasi!');
    }
}