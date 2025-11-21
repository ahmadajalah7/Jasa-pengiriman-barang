<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->delete();
        DB::statement('ALTER TABLE users AUTO_INCREMENT = 1;');

        DB::table('users')->insert([
            [
                'name'           => 'Pelanggan',
                'email'          => 'pelanggan@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '08123456789',
                'address'        => 'Jl. Merdeka No. 1, Jakarta',
                'latitude'       => -6.200000,
                'longitude'      => 106.816666,
                'm_role_tab_id'  => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Driver',
                'email'          => 'driver@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '081298765432',
                'address'        => 'Jl. Sudirman No. 10, Bogor',
                'latitude'       => -6.175558,
                'longitude'      => 106.6298578,
                'm_role_tab_id'  => 2,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            [
                'name'           => 'Driver 1',
                'email'          => 'driver1@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '081200000001',
                'address'        => 'Jl. Raya No. 1, Jakarta',
                'latitude'       => -6.175558,
                'longitude'      => 106.6298578,
                'm_role_tab_id'  => 2, // driver
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Driver 2',
                'email'          => 'driver2@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '081200000002',
                'address'        => 'Jl. Raya No. 2, Jakarta',
                'latitude'       => -6.176000,
                'longitude'      => 106.630000,
                'm_role_tab_id'  => 2, // driver
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Driver 3',
                'email'          => 'driver3@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '081200000003',
                'address'        => 'Jl. Raya No. 3, Jakarta',
                'latitude'       => -6.177000,
                'longitude'      => 106.631000,
                'm_role_tab_id'  => 2, // driver
                'created_at'     => now(),
                'updated_at'     => now(),
            ],



            [
                'name'           => 'Admin',
                'email'          => 'admin@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '081212345678',
                'address'        => 'Jl. Gatot Subroto No. 5, Bandung',
                'latitude'       => -6.914744,
                'longitude'      => 107.609810,
                'm_role_tab_id'  => 3,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            [
                'name'           => 'Owner',
                'email'          => 'owner@example.com',
                'password'       => bcrypt('user123'),
                'phone'          => '081299988877',
                'address'        => 'Jl. Pemilik No. 1, Jakarta',
                'latitude'       => -6.210000,
                'longitude'      => 106.820000,
                'm_role_tab_id'  => 4, // role Owner
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
