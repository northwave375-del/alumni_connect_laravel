<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\JenisPembayaran;
use App\Models\PembayaranSiswa;
use App\Models\AlumniProfile;

class SamplePembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample student if not exists
        $user = User::where('email', 'john@example.com')->first();
        if (!$user) {
            $user = User::create([
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => bcrypt('password'),
                'role' => 'alumni'
            ]);

            // Create alumni profile
            AlumniProfile::create([
                'user_id' => $user->id,
                'nama_lengkap' => 'John Doe',
                'nim' => '2020001',
                'jurusan' => 'Teknik Informatika',
                'tahun_masuk' => 2020,
                'tahun_lulus' => 2023,
                'pekerjaan' => 'Software Developer',
                'perusahaan' => 'Tech Company'
            ]);
        }

        $jenisPembayaran = JenisPembayaran::first();
        $admin = User::where('role', 'admin')->first();

        if ($jenisPembayaran && $admin) {
            PembayaranSiswa::create([
                'siswa_id' => $user->id,
                'payment_type_id' => $jenisPembayaran->id,
                'tanggal_bayar' => now(),
                'jumlah' => $jenisPembayaran->nominal,
                'status' => 'Lunas',
                'petugas_id' => $admin->id,
                'metode_bayar' => 'Tunai',
                'catatan' => 'Pembayaran test untuk demo sistem'
            ]);

            echo "Sample payment created successfully!\n";
        }
    }
}
