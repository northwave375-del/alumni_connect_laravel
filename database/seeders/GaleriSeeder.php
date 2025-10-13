<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Galeri;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galeri = [
            [
                'judul' => 'Wisuda Angkatan 2024',
                'deskripsi' => 'Upacara wisuda siswa-siswi SMK Bina Sriwijaya angkatan 2024 yang diselenggarakan di Aula Utama sekolah.',
                'kategori' => 'wisuda',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Praktek Kerja Industri (PKL)',
                'deskripsi' => 'Dokumentasi kegiatan PKL siswa di berbagai perusahaan mitra SMK Bina Sriwijaya.',
                'kategori' => 'pkl',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Lomba Kompetensi Siswa (LKS)',
                'deskripsi' => 'Siswa SMK Bina Sriwijaya berpartisipasi dalam Lomba Kompetensi Siswa tingkat provinsi.',
                'kategori' => 'lomba',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Workshop Digital Marketing',
                'deskripsi' => 'Kegiatan workshop digital marketing yang diselenggarakan untuk siswa jurusan Bisnis Daring dan Pemasaran.',
                'kategori' => 'workshop',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pentas Seni Sekolah',
                'deskripsi' => 'Pertunjukan seni dan budaya yang menampilkan bakat siswa-siswi SMK Bina Sriwijaya.',
                'kategori' => 'seni',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Kunjungan Industri',
                'deskripsi' => 'Siswa mengunjungi berbagai industri untuk memperluas wawasan tentang dunia kerja.',
                'kategori' => 'kunjungan',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Upacara Hari Kemerdekaan',
                'deskripsi' => 'Upacara peringatan Hari Kemerdekaan RI ke-79 di halaman SMK Bina Sriwijaya.',
                'kategori' => 'upacara',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Bakti Sosial Masyarakat',
                'deskripsi' => 'Kegiatan bakti sosial siswa dan guru untuk membantu masyarakat sekitar sekolah.',
                'kategori' => 'baksos',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Seminar Karir dan Motivasi',
                'deskripsi' => 'Seminar motivasi dan persiapan karir untuk siswa kelas XII menjelang kelulusan.',
                'kategori' => 'seminar',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pameran Karya Siswa',
                'deskripsi' => 'Pameran hasil karya dan proyek siswa dari berbagai jurusan di SMK Bina Sriwijaya.',
                'kategori' => 'pameran',
                'gambar' => null,
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($galeri as $item) {
            Galeri::create($item);
        }
    }
}
