<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OverspeedNotification extends Notification
{
    use Queueable;

    protected $device;
    protected $speed;

    public function __construct($device, $speed)
    {
        $this->device = $device;
        $this->speed = $speed;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'device_name' => $this->device->name,
            'device_id' => $this->device->id,
            'speed' => $this->speed,
            'message' => 'Device ' . $this->device->name . ' terdeteksi melaju dengan kecepatan ' . $this->speed . ' km/jam.',
        ];
    }
}