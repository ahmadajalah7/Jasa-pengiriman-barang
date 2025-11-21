<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DriverDummySeeder extends Seeder
{
    public function run(): void
    {
        // Tambahkan 1 driver dummy
        User::create([
            'name' => 'Driver Dummy',
            'email' => 'driver@example.com',
            'password' => bcrypt('password'), // default password
            'm_role_tab_id' => 3, // pastikan ini ID role untuk driver
            'latitude' => -6.208763,
            'longitude' => 106.845599,
        ]);
    }
}
