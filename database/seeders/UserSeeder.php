<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Super Admin HUS',
                'nim'      => '0000000001',
                'email'    => 'superadmin@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'super_admin',
                'division' => 'DPH',
            ],
            [
                'name'     => 'Admin CMS Web',
                'nim'      => '0000000002',
                'email'    => 'admincms@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'admin_cms',
                'division' => 'Media',
            ],
            [
                'name'     => 'Ketua HIMATIKA (Kahim)',
                'nim'      => '2301010001',
                'email'    => 'kahim@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'kahim',
                'division' => 'DPH',
            ],
            [
                'name'     => 'Wakil Ketua (Wakahim)',
                'nim'      => '2301010002',
                'email'    => 'wakahim@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'wakahim',
                'division' => 'DPH',
            ],
            [
                'name'     => 'Sekretaris Umum',
                'nim'      => '2301010003',
                'email'    => 'sekretaris@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'sekretaris',
                'division' => 'DPH',
            ],
            [
                'name'     => 'Bendahara Umum',
                'nim'      => '2301010004',
                'email'    => 'bendahara@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'bendahara',
                'division' => 'DPH',
            ],
            [
                'name'     => 'Kadiv Media & Informasi',
                'nim'      => '2301010005',
                'email'    => 'kadiv.media@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'kadiv',
                'division' => 'Media',
            ],
            [
                'name'     => 'Anggota Divisi Media',
                'nim'      => '2301010006',
                'email'    => 'anggota@himatika.uui.ac.id',
                'password' => Hash::make('password'),
                'role'     => 'anggota',
                'division' => 'Media',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}