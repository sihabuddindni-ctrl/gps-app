<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user', function () {
    return view('user.index');
});

Route::get('/Notification', function () {
    return view('Notification');
});

Route::get('/Setting', function () {
    return view('Setting');
});
Route::get('/Report', function () {
    return view('Report');
});

Route::get('/Profile', function () {
    return view('Profile');
});

// Route::get('device', DeviceController::class);
Route::get('/device', [DeviceController::class, 'index'])->name('device.index');
Route::get('/device-create', [DeviceController::class, 'create'])->name('device.create');
Route::post('/device', [DeviceController::class, 'store'])->name('device.store');
Route::get('/device/{device}/edit', [DeviceController::class, 'edit'])->name('device.edit');
Route::delete('/device/{device}', [DeviceController::class, 'destroy'])->name('device.destroy');
Route::put('/device/{device}', [DeviceController::class, 'update'])->name('device.update');

Route::resource('user', UserController::class);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';