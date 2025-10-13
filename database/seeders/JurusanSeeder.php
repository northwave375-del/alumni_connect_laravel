<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusans = [
            [
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'kode_jurusan' => 'TKJ',
                'deskripsi' => 'Program keahlian yang mempelajari tentang cara instalasi PC, instalasi LAN, dan instalasi WAN.',
                'is_active' => true
            ],
            [
                'nama_jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_jurusan' => 'RPL',
                'deskripsi' => 'Program keahlian yang mempelajari dan mendalami cara-cara pengembangan perangkat lunak.',
                'is_active' => true
            ],
            [
                'nama_jurusan' => 'Multimedia',
                'kode_jurusan' => 'MM',
                'deskripsi' => 'Program keahlian yang mempelajari tentang penggunaan komputer untuk menyajikan data teks, suara, gambar, animasi, video dan film.',
                'is_active' => true
            ],
            [
                'nama_jurusan' => 'Akuntansi',
                'kode_jurusan' => 'AKL',
                'deskripsi' => 'Program keahlian yang mempelajari tentang pencatatan, penggolongan, dan peringkasan transaksi ekonomi.',
                'is_active' => true
            ],
            [
                'nama_jurusan' => 'Administrasi Perkantoran',
                'kode_jurusan' => 'AP',
                'deskripsi' => 'Program keahlian yang mempelajari tentang kegiatan administrasi dan manajemen perkantoran.',
                'is_active' => true
            ]
        ];

        foreach ($jurusans as $jurusan) {
            \App\Models\Jurusan::create($jurusan);
        }
    }
}
