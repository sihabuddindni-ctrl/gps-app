<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    
    public function index(Request $request)
    {
        $devices = null;
        $locations = null;
        $user = Auth::user();

        // 1. Cek peran (role) pengguna untuk menentukan device mana yang akan ditampilkan di dropdown.
        if ($user->role == 'admin') {
            // Jika pengguna adalah admin, ambil SEMUA device dan sertakan nama pemiliknya.
            $devices = Device::with('user')->get();
        } else {
            // Jika pengguna biasa, hanya ambil device miliknya sendiri.
            $devices = $user->devices()->get();
        }

        // 2. Cek jika form sudah disubmit dengan filter yang dibutuhkan.
        if ($request->filled('device_id') && $request->filled('start_date') && $request->filled('end_date')) {
            
            // Validasi data yang dikirim.
            $request->validate([
                'device_id' => 'required|exists:devices,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            // Pengecekan keamanan (opsional tapi direkomendasikan):
            // Pastikan pengguna non-admin hanya bisa membuat laporan untuk devicenya sendiri.
            if ($user->role != 'admin' && !$user->devices()->where('id', $request->device_id)->exists()) {
                // Jika pengguna mencoba mengakses device milik orang lain, blokir.
                abort(403, 'Aksi tidak diizinkan.');
            }

            // 3. Ambil data lokasi dari database sesuai filter.
            $locations = Location::where('device_id', $request->device_id)
                ->whereBetween('tracked_at', [$request->start_date, $request->end_date])
                ->orderBy('tracked_at', 'asc') // Urutkan dari yang paling awal ke terbaru untuk menunjukkan rute yang jelas.
                ->get();
        }
        
        // 4. Kirim semua data yang diperlukan ke view.
        return view('reports.index', compact('devices', 'locations'));
    }
}