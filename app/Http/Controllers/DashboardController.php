<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Device;
use App\Models\Alert;
use App\Models\ActivityLog;
use App\Models\Location; 

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $device = $user->devices()->first();
        $latestLocation = null;
        if ($device) {
            $latestLocation = Location::where('device_id', $device->id)->latest('tracked_at')->first();
        }

        $totalDevices = Device::count();
        $onlineDevices = Device::where('status', 'online')->count();
        $offlineDevices = Device::where('status', 'offline')->count();
        $alertsToday = Alert::whereDate('created_at', today())->count();

        // Variabel baru untuk timeline
        $recentActivities = ActivityLog::latest()->take(5)->get();

        // Kirim SEMUA variabel ke view
        return view('dashboard', compact(
            'user',
            'device',
            'latestLocation',
            'totalDevices', 
            'onlineDevices', 
            'offlineDevices', 
            'alertsToday',
            'recentActivities'
        ));
    }
}