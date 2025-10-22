<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Device;
use App\Observers\DeviceObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Kosongkan jika tidak ada service tambahan
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ✅ Daftarkan observer untuk model Device
        Device::observe(DeviceObserver::class);

        // ✅ Inject notifikasi ke semua view
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $unreadNotifications = Auth::user()->unreadNotifications->take(5);
                $view->with('unreadNotifications', $unreadNotifications);
            }
        });
    }
}