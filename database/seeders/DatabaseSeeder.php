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
        // 1. Akun Super Admin HIMATIKA
        User::updateOrCreate(
            ['email' => 'admin@himatika.test'],
            [
                'name' => 'Ketua HIMATIKA',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
            ]
        );

        // 2. Akun Mahasiswa Biasa
        User::updateOrCreate(
            ['email' => 'mahasiswa@himatika.test'],
            [
                'name' => 'Fulan Mahasiswa',
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
            ]
        );
    }
}