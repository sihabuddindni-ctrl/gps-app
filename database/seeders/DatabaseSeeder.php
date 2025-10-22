<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Device;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'User contoh',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);

        Device::create([
            'user_id' => $user->id,
            'device_id' => 'DEVICE001',
            'name' => 'Vixion B 1234 TES',
        ]);
    }
}