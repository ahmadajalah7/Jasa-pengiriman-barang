<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    DB::table('m_category_tab')->insert([
        ['title' => 'berat', 'isActive' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['title' => 'mudah pecah', 'isActive' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['title' => 'ringan', 'isActive' => 1, 'created_at' => now(), 'updated_at' => now()],
    ]);

    }
}
