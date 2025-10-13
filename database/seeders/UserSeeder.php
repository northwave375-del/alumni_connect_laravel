<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AlumniProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@alumniconnect.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Sample Alumni Users
        $alumni1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'alumni',
            'email_verified_at' => now(),
        ]);

        $alumni2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'alumni',
            'email_verified_at' => now(),
        ]);

        // Create Alumni Profiles
        AlumniProfile::create([
            'user_id' => $alumni1->id,
            'nama_lengkap' => 'John Doe',
            'nim' => '12345678',
            'jurusan' => 'Teknik Informatika',
            'tahun_masuk' => 2018,
            'tahun_lulus' => 2022,
            'pekerjaan' => 'Software Developer',
            'perusahaan' => 'PT. Tech Indonesia',
            'status_alumni' => 'bekerja',
            'status_verifikasi' => 'verified',
        ]);

        AlumniProfile::create([
            'user_id' => $alumni2->id,
            'nama_lengkap' => 'Jane Smith',
            'nim' => '12345679',
            'jurusan' => 'Sistem Informasi',
            'tahun_masuk' => 2017,
            'tahun_lulus' => 2021,
            'pekerjaan' => 'Data Analyst',
            'perusahaan' => 'PT. Data Solutions',
            'status_alumni' => 'bekerja',
            'status_verifikasi' => 'verified',
        ]);
    }
}
