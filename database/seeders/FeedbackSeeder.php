<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeedbackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Feedback::create([
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'subjek' => 'Saran untuk website',
            'pesan' => 'Website sudah bagus, tapi perlu ditambahkan fitur notifikasi untuk update lowongan kerja terbaru. Juga mungkin bisa ditambahkan fitur chat atau forum diskusi antar alumni.',
            'status' => 'unread',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1)
        ]);

        \App\Models\Feedback::create([
            'nama' => 'Jane Smith',
            'email' => 'jane@example.com',
            'subjek' => 'Bug report - Form registrasi',
            'pesan' => 'Ada masalah dengan form registrasi yang tidak bisa disubmit. Setelah mengisi semua data dan klik submit, halaman hanya reload tanpa ada konfirmasi atau error message.',
            'status' => 'read',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(2)
        ]);

        \App\Models\Feedback::create([
            'nama' => 'Ahmad Rahman',
            'email' => 'ahmad@example.com',
            'subjek' => 'Permintaan fitur baru',
            'pesan' => 'Mohon ditambahkan fitur untuk upload CV dan portfolio di profil alumni. Ini akan membantu alumni untuk lebih mudah ditemukan oleh perusahaan yang mencari kandidat.',
            'status' => 'replied',
            'admin_reply' => 'Terima kasih atas sarannya. Fitur upload CV dan portfolio sudah masuk dalam roadmap pengembangan kami dan akan segera diimplementasikan dalam update berikutnya.',
            'replied_at' => now()->subHours(6),
            'replied_by' => 1,
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subHours(6)
        ]);

        \App\Models\Feedback::create([
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'subjek' => 'Masalah login',
            'pesan' => 'Saya tidak bisa login ke akun saya. Sudah mencoba reset password tapi email reset tidak masuk ke inbox maupun spam folder.',
            'status' => 'unread',
            'created_at' => now()->subHours(12),
            'updated_at' => now()->subHours(12)
        ]);
    }
}
