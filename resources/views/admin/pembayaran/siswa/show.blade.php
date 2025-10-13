@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.pembayaran-siswa.index') }}" 
               class="mr-4 text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail Pembayaran</h1>
                <p class="text-gray-600 mt-1">Informasi lengkap pembayaran siswa</p>
            </div>
        </div>
        
        <div class="flex space-x-3">
            @if($pembayaranSiswa->status === 'Lunas' && $pembayaranSiswa->kwitansi)
                <a href="{{ route('admin.pembayaran-siswa.cetak-kwitansi', $pembayaranSiswa) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Cetak Kwitansi
                </a>
            @endif
            
            <a href="{{ route('admin.pembayaran-siswa.edit', $pembayaranSiswa) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Pembayaran
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Payment Details -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Pembayaran</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Pembayaran</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $pembayaranSiswa->jenisPembayaran->nama_jenis }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $pembayaranSiswa->jenisPembayaran->kategori === 'SPP' ? 'bg-blue-100 text-blue-800' : 
                                   ($pembayaranSiswa->jenisPembayaran->kategori === 'Daftar Ulang' ? 'bg-green-100 text-green-800' : 
                                   ($pembayaranSiswa->jenisPembayaran->kategori === 'Ujian' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($pembayaranSiswa->jenisPembayaran->kategori === 'Kegiatan' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'))) }}">
                                {{ $pembayaranSiswa->jenisPembayaran->kategori }}
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Bayar</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $pembayaranSiswa->tanggal_bayar->format('d F Y') }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $pembayaranSiswa->formatted_jumlah }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $pembayaranSiswa->status_badge }}">
                                {{ $pembayaranSiswa->status }}
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Metode Bayar</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $pembayaranSiswa->metode_bayar }}</p>
                        </div>
                        
                        @if($pembayaranSiswa->no_referensi)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">No. Referensi</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono">{{ $pembayaranSiswa->no_referensi }}</p>
                        </div>
                        @endif
                        
                        @if($pembayaranSiswa->catatan)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Catatan</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $pembayaranSiswa->catatan }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Student Information -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Siswa</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 h-16 w-16">
                            <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="text-xl font-medium text-blue-600">
                                    {{ substr($pembayaranSiswa->siswa->name, 0, 2) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-lg font-medium text-gray-900">{{ $pembayaranSiswa->siswa->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $pembayaranSiswa->siswa->email }}</p>
                            @if($pembayaranSiswa->siswa->alumniProfile)
                                <p class="text-sm text-gray-600">
                                    {{ $pembayaranSiswa->siswa->alumniProfile->jurusan ?? 'Jurusan tidak diketahui' }} - 
                                    {{ $pembayaranSiswa->siswa->alumniProfile->nim ?? 'NIM tidak diketahui' }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Payment Status -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Status Pembayaran</h3>
                </div>
                <div class="p-6">
                    <div class="text-center">
                        <div class="mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4
                            {{ $pembayaranSiswa->status === 'Lunas' ? 'bg-green-100' : 
                               ($pembayaranSiswa->status === 'Belum Lunas' ? 'bg-red-100' : 'bg-yellow-100') }}">
                            @if($pembayaranSiswa->status === 'Lunas')
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @elseif($pembayaranSiswa->status === 'Belum Lunas')
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @else
                                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>
                        <p class="text-lg font-medium text-gray-900">{{ $pembayaranSiswa->status }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            @if($pembayaranSiswa->status === 'Lunas')
                                Pembayaran telah lunas
                            @elseif($pembayaranSiswa->status === 'Belum Lunas')
                                Pembayaran belum lunas
                            @else
                                Pembayaran cicilan
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Receipt Information -->
            @if($pembayaranSiswa->kwitansi)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Kwitansi</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">No. Kwitansi</label>
                            <p class="mt-1 text-sm font-mono text-gray-900">{{ $pembayaranSiswa->kwitansi->no_kwitansi }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Cetak</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $pembayaranSiswa->kwitansi->tanggal_cetak->format('d F Y H:i') }}</p>
                        </div>
                        <div class="pt-3">
                            <a href="{{ route('admin.pembayaran-siswa.cetak-kwitansi', $pembayaranSiswa) }}" 
                               class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Download Kwitansi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Officer Information -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Petugas</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="text-sm font-medium text-blue-600">
                                    {{ substr($pembayaranSiswa->petugas->name, 0, 2) }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $pembayaranSiswa->petugas->name }}</p>
                            <p class="text-xs text-gray-600">{{ $pembayaranSiswa->petugas->email }}</p>
                        </div>
                    </div>
                    <div class="mt-4 text-xs text-gray-500">
                        <p>Dicatat pada: {{ $pembayaranSiswa->created_at->format('d F Y H:i') }}</p>
                        @if($pembayaranSiswa->updated_at != $pembayaranSiswa->created_at)
                            <p>Diperbarui: {{ $pembayaranSiswa->updated_at->format('d F Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
