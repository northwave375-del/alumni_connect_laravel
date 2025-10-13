<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kegiatan;
use Carbon\Carbon;

class KegiatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kegiatan = [
            [
                'judul' => 'Workshop Digital Marketing untuk Alumni',
                'deskripsi' => 'Workshop intensif tentang strategi digital marketing modern untuk meningkatkan skill alumni dalam bidang pemasaran digital. Materi meliputi SEO, social media marketing, content marketing, dan analytics.',
                'kategori' => 'workshop',
                'tanggal_kegiatan' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '16:00:00',
                'lokasi' => 'Aula SMK Bina Sriwijaya',
                'kapasitas' => 50,
                'persyaratan' => 'Alumni SMK Bina Sriwijaya, membawa laptop, basic knowledge tentang internet',
                'contact_person' => 'Ibu Sarah - 08123456789',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Reuni Alumni Angkatan 2020',
                'deskripsi' => 'Acara reuni untuk mempererat silaturahmi antar alumni angkatan 2020. Akan ada sharing session, networking, dan hiburan menarik.',
                'kategori' => 'reuni',
                'tanggal_kegiatan' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'waktu_mulai' => '18:00:00',
                'waktu_selesai' => '22:00:00',
                'lokasi' => 'Hotel Grand Palembang',
                'kapasitas' => 100,
                'persyaratan' => 'Alumni angkatan 2020, konfirmasi kehadiran H-7',
                'contact_person' => 'Budi Santoso - 08987654321',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Seminar Entrepreneurship: Memulai Bisnis dari Nol',
                'deskripsi' => 'Seminar inspiratif tentang kewirausahaan dengan pembicara alumni sukses yang telah membangun bisnis dari nol. Tips praktis dan strategi memulai usaha.',
                'kategori' => 'seminar',
                'tanggal_kegiatan' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'waktu_mulai' => '13:00:00',
                'waktu_selesai' => '17:00:00',
                'lokasi' => 'Gedung Serbaguna SMK Bina Sriwijaya',
                'kapasitas' => 75,
                'persyaratan' => 'Terbuka untuk semua alumni, registrasi online',
                'contact_person' => 'Andi Wijaya - 08111222333',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Bakti Sosial Alumni: Bantuan untuk Masyarakat',
                'deskripsi' => 'Kegiatan bakti sosial berupa pembagian sembako dan pakaian layak pakai untuk masyarakat kurang mampu di sekitar sekolah.',
                'kategori' => 'baksos',
                'tanggal_kegiatan' => Carbon::now()->addDays(20)->format('Y-m-d'),
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '12:00:00',
                'lokasi' => 'Kelurahan Sako Baru',
                'kapasitas' => 30,
                'persyaratan' => 'Alumni yang ingin berpartisipasi, membawa donasi sesuai kemampuan',
                'contact_person' => 'Siti Nurhaliza - 08555666777',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Training Soft Skills: Communication & Leadership',
                'deskripsi' => 'Pelatihan pengembangan soft skills fokus pada komunikasi efektif dan kepemimpinan untuk meningkatkan karir alumni.',
                'kategori' => 'training',
                'tanggal_kegiatan' => Carbon::now()->addDays(45)->format('Y-m-d'),
                'waktu_mulai' => '08:30:00',
                'waktu_selesai' => '15:30:00',
                'lokasi' => 'Ruang Meeting SMK Bina Sriwijaya',
                'kapasitas' => 25,
                'persyaratan' => 'Alumni yang bekerja atau sedang mencari kerja, komitmen mengikuti full session',
                'contact_person' => 'Drs. Ahmad Fauzi - 08444555666',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Alumni Gathering: Networking Night',
                'deskripsi' => 'Acara networking informal untuk alumni dari berbagai angkatan. Kesempatan untuk berbagi pengalaman karir dan membangun koneksi profesional.',
                'kategori' => 'networking',
                'tanggal_kegiatan' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'waktu_mulai' => '19:00:00',
                'waktu_selesai' => '22:00:00',
                'lokasi' => 'Cafe Alumni Corner',
                'kapasitas' => 40,
                'persyaratan' => 'Alumni dari semua angkatan, dress code smart casual',
                'contact_person' => 'Maya Sari - 08777888999',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($kegiatan as $item) {
            Kegiatan::create($item);
        }
    }
}
