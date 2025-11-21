<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_role_tab')->insert([
            [
                'id' => 1,
                'title' => 'pelanggan',
            ],
            [
                'id' => 2,
                'title' => 'driver',
            ],
            [
                'id' => 3,
                'title' => 'admin',
            ],
                        [
                'id' => 4,
                'title' => 'owner',
            ],
        ]);
    }
}
