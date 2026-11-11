<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            // Kalau seeder dummy bawaan lu mau ikut dijalankan, tinggal un-comment (hapus //) di bawah ini:
            // DummyDataSeeder::class,
            // DummyFeedSeeder::class,
        ]);
    }
}