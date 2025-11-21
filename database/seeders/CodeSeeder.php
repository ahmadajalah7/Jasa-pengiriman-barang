<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_code_tab')->updateOrInsert(
            ['prefix' => 'BAR'],
            [
                'lenght' => 4,
                'years'  => (int) Carbon::now()->format('y'),
            ]
        );
    }
}
