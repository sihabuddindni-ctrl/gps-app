<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DeviceController extends Controller
{
    public function index()
    { 
        
    $role = Auth::user()->role;

    if (in_array($role, ['Admin', 'sales', 'manajemen'])) {
        $devices = Device::with('user')->get(); // Bisa lihat semua device
    } else {
      $devices = Device::with('user')->where('user_id', Auth::id())->get(); // Hanya device milik sendiri
    }

    return view('Device.index', compact('devices'));
    }


    public function create()
    {
        return view('Device.create'); 
        
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'device_id' => 'required|string|unique:devices,device_id',
    ]);

    Device::create([
        'name' => $request->name,
        'device_id' => $request->device_id,
        // 'user_id' => auth()->id(), 
        'user_id' => Auth::id(),

        
    ]);

    return redirect()->route('Device.index')->with('success', 'Device berhasil ditambahkan.');
}

    
    public function edit(Device $device)
    {
        return view('Device.edit', compact('device')); 
    }

    public function update(Request $request, Device $device)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'device_id' => 'required|string|unique:devices,device_id,' . $device->id, // Nama tabel di DB tetap 'devices'
            'user_id' => 'required|integer'
        ]);
        $device->update($request->all());
        return redirect()->route('Device.index')->with('success', 'Device berhasil diperbarui.');
    }
    
    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('Device.index')->with('success', 'Device berhasil dihapus.');
    }

    public function getAllDeviceLocations()
    {
        // Ambil semua perangkat dengan kolom yang dibutuhkan peta saja
        $devices = \App\Models\Device::select('id', 'name', 'latitude', 'longitude', 'status')->get();
        
        // Kembalikan data dalam format JSON
        return response()->json($devices);
    }
}