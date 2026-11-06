<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin HIMATIKA
        User::factory()->create([
            'name' => 'Ketua HIMATIKA',
            'email' => 'admin@himatika.test',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        // 2. Akun Mahasiswa Biasa
        User::factory()->create([
            'name' => 'Fulan Mahasiswa',
            'email' => 'mahasiswa@himatika.test',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);
    }
}