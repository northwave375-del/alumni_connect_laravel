<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisPembayaran;

class JenisPembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisPembayaran = [
            // SPP
            [
                'nama_jenis' => 'SPP Bulan Januari 2024',
                'nominal' => 500000,
                'kategori' => 'SPP',
                'keterangan' => 'Sumbangan Pembinaan Pendidikan bulan Januari 2024',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'SPP Bulan Februari 2024',
                'nominal' => 500000,
                'kategori' => 'SPP',
                'keterangan' => 'Sumbangan Pembinaan Pendidikan bulan Februari 2024',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'SPP Bulan Maret 2024',
                'nominal' => 500000,
                'kategori' => 'SPP',
                'keterangan' => 'Sumbangan Pembinaan Pendidikan bulan Maret 2024',
                'is_active' => true
            ],
            
            // Daftar Ulang
            [
                'nama_jenis' => 'Daftar Ulang Kelas X',
                'nominal' => 2500000,
                'kategori' => 'Daftar Ulang',
                'keterangan' => 'Biaya daftar ulang untuk siswa kelas X',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Daftar Ulang Kelas XI',
                'nominal' => 2000000,
                'kategori' => 'Daftar Ulang',
                'keterangan' => 'Biaya daftar ulang untuk siswa kelas XI',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Daftar Ulang Kelas XII',
                'nominal' => 2000000,
                'kategori' => 'Daftar Ulang',
                'keterangan' => 'Biaya daftar ulang untuk siswa kelas XII',
                'is_active' => true
            ],
            
            // Ujian
            [
                'nama_jenis' => 'Ujian Tengah Semester',
                'nominal' => 150000,
                'kategori' => 'Ujian',
                'keterangan' => 'Biaya ujian tengah semester',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Ujian Akhir Semester',
                'nominal' => 200000,
                'kategori' => 'Ujian',
                'keterangan' => 'Biaya ujian akhir semester',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Ujian Nasional',
                'nominal' => 300000,
                'kategori' => 'Ujian',
                'keterangan' => 'Biaya ujian nasional untuk kelas XII',
                'is_active' => true
            ],
            
            // Kegiatan
            [
                'nama_jenis' => 'Study Tour',
                'nominal' => 1500000,
                'kategori' => 'Kegiatan',
                'keterangan' => 'Biaya study tour ke tempat wisata edukasi',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Ekstrakurikuler',
                'nominal' => 100000,
                'kategori' => 'Kegiatan',
                'keterangan' => 'Biaya kegiatan ekstrakurikuler per semester',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Wisuda/Graduation',
                'nominal' => 750000,
                'kategori' => 'Kegiatan',
                'keterangan' => 'Biaya wisuda dan acara kelulusan',
                'is_active' => true
            ],
            
            // Lainnya
            [
                'nama_jenis' => 'Seragam Sekolah',
                'nominal' => 400000,
                'kategori' => 'Lainnya',
                'keterangan' => 'Biaya pembelian seragam sekolah lengkap',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Buku Pelajaran',
                'nominal' => 800000,
                'kategori' => 'Lainnya',
                'keterangan' => 'Biaya buku pelajaran per semester',
                'is_active' => true
            ],
            [
                'nama_jenis' => 'Praktikum Laboratorium',
                'nominal' => 250000,
                'kategori' => 'Lainnya',
                'keterangan' => 'Biaya praktikum di laboratorium',
                'is_active' => true
            ]
        ];

        foreach ($jenisPembayaran as $jenis) {
            JenisPembayaran::create($jenis);
        }
    }
}
