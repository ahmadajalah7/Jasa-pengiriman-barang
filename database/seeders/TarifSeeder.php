<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tarif;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $tujuans = [
            ['tujuan' => 'bogor', 'harga_per_kg' => 1200, 'harga_per_item' => 2500],
            ['tujuan' => 'bandung', 'harga_per_kg' => 1000, 'harga_per_item' => 2000],
            ['tujuan' => 'surabaya', 'harga_per_kg' => 1800, 'harga_per_item' => 3500],
            ['tujuan' => 'semarang', 'harga_per_kg' => 1700, 'harga_per_item' => 3200],
            ['tujuan' => 'medan', 'harga_per_kg' => 5000, 'harga_per_item' => 7500],
            ['tujuan' => 'padang', 'harga_per_kg' => 4800, 'harga_per_item' => 7200],
            ['tujuan' => 'palembang', 'harga_per_kg' => 4500, 'harga_per_item' => 7000],
            ['tujuan' => 'makassar', 'harga_per_kg' => 7000, 'harga_per_item' => 9000],
            ['tujuan' => 'denpasar', 'harga_per_kg' => 5500, 'harga_per_item' => 8000],
            ['tujuan' => 'yogyakarta', 'harga_per_kg' => 3000, 'harga_per_item' => 5000],
            ['tujuan' => 'solo', 'harga_per_kg' => 3200, 'harga_per_item' => 5200],
            ['tujuan' => 'samarinda', 'harga_per_kg' => 6800, 'harga_per_item' => 8800],
        ];

        $asals = ['banten', 'dki jakarta'];

        foreach ($asals as $asal) {
            foreach ($tujuans as $tujuan) {
                Tarif::create([
                    'asal' => $asal,
                    'tujuan' => $tujuan['tujuan'],
                    'harga_per_kg' => $tujuan['harga_per_kg'],
                    'harga_per_item' => $tujuan['harga_per_item'],
                ]);
            }
        }
    }
}
