<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LowonganKerja;
use App\Models\ForumTopic;
use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@alumniconnect.com')->first();
        $alumni = User::where('email', 'john@example.com')->first();

        // Sample Lowongan Kerja
        LowonganKerja::create([
            'judul' => 'Software Developer',
            'perusahaan' => 'PT. Tech Indonesia',
            'lokasi' => 'Jakarta',
            'tipe_pekerjaan' => 'full-time',
            'gaji_min' => 8000000,
            'gaji_max' => 12000000,
            'deskripsi' => 'Mencari software developer berpengalaman untuk mengembangkan aplikasi web.',
            'requirements' => 'Minimal 2 tahun pengalaman, menguasai PHP, Laravel, JavaScript',
            'contact_email' => 'hr@techindo.com',
            'deadline' => now()->addDays(30),
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        LowonganKerja::create([
            'judul' => 'Data Analyst',
            'perusahaan' => 'PT. Data Solutions',
            'lokasi' => 'Bandung',
            'tipe_pekerjaan' => 'full-time',
            'gaji_min' => 6000000,
            'gaji_max' => 9000000,
            'deskripsi' => 'Posisi data analyst untuk menganalisis data bisnis dan membuat laporan.',
            'requirements' => 'Menguasai Excel, SQL, Python atau R, pengalaman minimal 1 tahun',
            'contact_email' => 'recruitment@datasol.com',
            'deadline' => now()->addDays(20),
            'status' => 'active',
            'created_by' => $admin->id,
        ]);

        // Sample Forum Topics
        $topic1 = ForumTopic::create([
            'judul' => 'Tips Mencari Kerja untuk Fresh Graduate',
            'deskripsi' => 'Mari berbagi tips dan pengalaman dalam mencari pekerjaan pertama',
            'kategori' => 'Karir',
            'created_by' => $alumni->id,
            'status' => 'active',
        ]);

        $topic2 = ForumTopic::create([
            'judul' => 'Reuni Alumni 2024',
            'deskripsi' => 'Diskusi persiapan acara reuni alumni tahun 2024',
            'kategori' => 'Acara',
            'created_by' => $admin->id,
            'status' => 'active',
        ]);

        ForumTopic::create([
            'judul' => 'Sharing Pengalaman Magang',
            'deskripsi' => 'Ceritakan pengalaman magang kalian dan tips untuk yang akan magang',
            'kategori' => 'Pengalaman',
            'created_by' => $alumni->id,
            'status' => 'active',
        ]);

        // Sample Forum Posts
        \App\Models\ForumPost::create([
            'topic_id' => $topic1->id,
            'user_id' => $admin->id,
            'konten' => 'Menurut saya yang paling penting adalah mempersiapkan CV yang menarik dan berlatih interview.',
        ]);

        \App\Models\ForumPost::create([
            'topic_id' => $topic2->id,
            'user_id' => $alumni->id,
            'konten' => 'Saya setuju dengan rencana reuni di hotel. Bagaimana dengan rundown acaranya?',
        ]);

        // Sample Berita
        Berita::create([
            'judul' => 'Prestasi Alumni di Bidang Teknologi',
            'konten' => 'Alumni SMK Bina Sriwijaya meraih penghargaan sebagai developer terbaik di perusahaan teknologi ternama. Pencapaian ini membanggakan dan menjadi inspirasi bagi alumni lainnya untuk terus berkarya di bidang teknologi.',
            'penulis_id' => $admin->id,
            'status' => 'published',
        ]);

        Berita::create([
            'judul' => 'Workshop Pengembangan Karir',
            'konten' => 'SMK Bina Sriwijaya mengadakan workshop pengembangan karir untuk alumni yang akan dilaksanakan bulan depan. Workshop ini akan membahas strategi pengembangan karir, tips interview, dan networking.',
            'penulis_id' => $admin->id,
            'status' => 'published',
        ]);

        Berita::create([
            'judul' => 'Reuni Alumni Angkatan 2020',
            'konten' => 'Acara reuni alumni angkatan 2020 akan diselenggarakan pada akhir bulan ini. Kegiatan meliputi sharing session, networking, dan berbagai aktivitas menarik lainnya.',
            'penulis_id' => $admin->id,
            'status' => 'published',
        ]);

        Berita::create([
            'judul' => 'Program Magang di Perusahaan Partner',
            'konten' => 'SMK Bina Sriwijaya membuka program magang untuk siswa di berbagai perusahaan partner. Program ini bertujuan untuk memberikan pengalaman kerja nyata kepada siswa.',
            'penulis_id' => $admin->id,
            'status' => 'published',
        ]);

        Berita::create([
            'judul' => 'Seminar Kewirausahaan untuk Alumni',
            'konten' => 'Seminar kewirausahaan khusus alumni akan diselenggarakan dengan menghadirkan narasumber yang berpengalaman di bidang bisnis dan startup.',
            'penulis_id' => $admin->id,
            'status' => 'published',
        ]);

        // Sample Galeri
        Galeri::create([
            'judul' => 'Wisuda Angkatan 2023',
            'deskripsi' => 'Dokumentasi acara wisuda angkatan 2023 SMK Bina Sriwijaya',
            'gambar' => 'wisuda-2023.jpg',
            'kategori' => 'Wisuda',
            'uploaded_by' => $admin->id,
        ]);

        Galeri::create([
            'judul' => 'Kegiatan Prakerin',
            'deskripsi' => 'Foto kegiatan praktek kerja industri siswa',
            'gambar' => 'prakerin-2023.jpg',
            'kategori' => 'Kegiatan',
            'uploaded_by' => $admin->id,
        ]);
    }
}
