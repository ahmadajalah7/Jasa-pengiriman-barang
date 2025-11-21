<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CodeSeeder::class,
            CategorySeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            StatusSeeder::class,
            TarifSeeder:: class,

        ]);
    }
}
