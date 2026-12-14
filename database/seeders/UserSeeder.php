<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        User::firstOrCreate(
            ['email' => 'admin@uinsi.ac.id'],
            [
                'name' => 'Administrator UINSI',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
                'nim' => null,
                'faculty' => 'Biro Administrasi Akademik & Kemahasiswaan',
                'study_program' => 'Pusat Komputer & IT',
                'phone_number' => '081234567890',
                'is_verified' => true,
            ]
        );

        // 2. Mahasiswa Demo 1
        User::firstOrCreate(
            ['email' => 'fauzi@mhs.uinsi.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('Password123!'),
                'role' => 'student',
                'nim' => '2111102431001',
                'faculty' => 'Fakultas Tarbiyah dan Ilmu Keguruan (FTIK)',
                'study_program' => 'Pendidikan Agama Islam',
                'phone_number' => '082155667788',
                'is_verified' => true,
            ]
        );

        // 3. Mahasiswa Demo 2
        User::firstOrCreate(
            ['email' => 'siti@mhs.uinsi.ac.id'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('Password123!'),
                'role' => 'student',
                'nim' => '2111102431002',
                'faculty' => 'Fakultas Ekonomi dan Bisnis Islam (FEBI)',
                'study_program' => 'Perbankan Syariah',
                'phone_number' => '085244332211',
                'is_verified' => true,
            ]
        );

        // 4. Mahasiswa Demo 3
        User::firstOrCreate(
            ['email' => 'rizky@mhs.uinsi.ac.id'],
            [
                'name' => 'Rizky Pratama',
                'password' => Hash::make('Password123!'),
                'role' => 'student',
                'nim' => '2111102431003',
                'faculty' => 'Fakultas Ushuluddin, Adab, dan Dakwah (FUAD)',
                'study_program' => 'Komunikasi dan Penyiaran Islam',
                'phone_number' => '081399887766',
                'is_verified' => true,
            ]
        );
    }
}
