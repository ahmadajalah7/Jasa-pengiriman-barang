<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel
        DB::table('m_status_tab')->delete();
        DB::statement('ALTER TABLE m_status_tab AUTO_INCREMENT = 1;');

        DB::table('m_status_tab')->insert([
            ['id' => 1, 'title' => 'Dipesan',          'color' => 'secondary'],
            ['id' => 2, 'title' => 'Diproses',         'color' => 'primary'],
            ['id' => 3, 'title' => 'Dibatalkan',       'color' => 'danger'],
            ['id' => 4, 'title' => 'Draft',            'color' => 'warning'],
            ['id' => 5, 'title' => 'Dalam Pengiriman', 'color' => 'info'],
            ['id' => 6, 'title' => 'Selesai',          'color' => 'success'],
        ]);
    }
}
