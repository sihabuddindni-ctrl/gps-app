<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\OtpVerificationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('otp-verification', [OtpVerificationController::class, 'show'])->name('otp.verification');
Route::post('otp-verify', [OtpVerificationController::class, 'verify'])->name('otp.verify');


// SEMUA ROUTE YANG BUTUH LOGIN PINDAHKAN KE DALAM GRUP INI
    Route::middleware('auth')->group(function () {
        
    //Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource
    Route::resource('user', UserController::class);
    
    // Device
    Route::resource('Device', DeviceController::class)->parameters([
    'Device' => 'device'
    ]);
    
    //Report
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // API untuk mendapatkan lokasi semua device (untuk peta di dashboard)
    Route::get('/api/device-locations', [DeviceController::class, 'getAllDeviceLocations'])->name('devices.locations');

    // Notification
    Route::resource('Notifications', NotificationController::class);

    //Setting
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/notifications', [SettingsController::class, 'showNotificationSettings'])->name('settings.notifications');
    
    //Bahasa
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

    
    // // Profile
    // Route::resource('profile', ProfileController::class);
    
    //inventory
    Route::resource('Inventory', InventoryController::class)->parameters(['Inventory' => 'inventory']);
    
    //category
    Route::resource('category', CategoryController::class);

    // User Profiles
    Route::middleware('auth')->group(function () {
        Route::get('/userprofile', [UserProfileController::class, 'index'])->name('userprofile.index');
        Route::get('/userprofile/edit', [UserProfileController::class, 'edit'])->name('userprofile.edit');
        Route::put('/userprofile/update', [UserProfileController::class, 'update'])->name('userprofile.update');

    });
    
});

require __DIR__.'/auth.php';