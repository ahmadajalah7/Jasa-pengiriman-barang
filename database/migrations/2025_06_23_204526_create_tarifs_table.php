<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk insert data

return new class extends Migration {
    public function up() {
        Schema::create('tarifs', function (Blueprint $table) {
            $table->id();
            $table->string('asal');
            $table->string('tujuan');
            $table->integer('harga_per_kg');
            $table->integer('harga_per_item');
            $table->timestamps();
        });

        // Isi data awal
        DB::table('tarifs')->insert([
            [
                'asal' => 'banten',
                'tujuan' => 'bogor',
                'harga_per_kg' => 1200,
                'harga_per_item' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'asal' => 'banten',
                'tujuan' => 'bandung',
                'harga_per_kg' => 1000,
                'harga_per_item' => 2000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'asal' => 'dki jakarta',
                'tujuan' => 'bandung',
                'harga_per_kg' => 1500,
                'harga_per_item' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'asal' => 'dki jakarta',
                'tujuan' => 'surabaya',
                'harga_per_kg' => 1800,
                'harga_per_item' => 3500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'asal' => 'dki jakarta',
                'tujuan' => 'semarang',
                'harga_per_kg' => 1700,
                'harga_per_item' => 3200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down() {
        Schema::dropIfExists('tarifs');
    }
};
