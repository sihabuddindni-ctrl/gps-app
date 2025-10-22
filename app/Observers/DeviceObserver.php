<?php

namespace App\Observers;

use App\Models\Device;
use App\Notifications\OverspeedNotification;

class DeviceObserver
{
    public function updated(Device $device)
    {
        $limit = 80;

        if ($device->speed > $limit && $device->vehicle_type === 'mobil') {
            $device->user->notify(new OverspeedNotification($device, $device->speed));
        }
    }
}