@extends('layouts.admin')

@section('title', 'Detail Jenis Pembayaran')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.jenis-pembayaran.index') }}" 
               class="mr-4 text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail Jenis Pembayaran</h1>
                <p class="text-gray-600 mt-1">Informasi lengkap jenis pembayaran</p>
            </div>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('admin.jenis-pembayaran.edit', $jenisPembayaran) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </a>
            
            <form action="{{ route('admin.jenis-pembayaran.toggle-active', $jenisPembayaran) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center
                        {{ $jenisPembayaran->is_active ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-green-600 hover:bg-green-700 text-white' }}">
                    @if($jenisPembayaran->is_active)
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                        </svg>
                        Nonaktifkan
                    @else
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Aktifkan
                    @endif
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Payment Type Details -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Jenis Pembayaran</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nama Jenis Pembayaran</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $jenisPembayaran->nama_jenis }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <span class="mt-1 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $jenisPembayaran->kategori === 'SPP' ? 'bg-blue-100 text-blue-800' : 
                                   ($jenisPembayaran->kategori === 'Daftar Ulang' ? 'bg-green-100 text-green-800' : 
                                   ($jenisPembayaran->kategori === 'Ujian' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($jenisPembayaran->kategori === 'Kegiatan' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'))) }}">
                                {{ $jenisPembayaran->kategori }}
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal</label>
                            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $jenisPembayaran->formatted_nominal }}</p>
                        </div>
                        
                        @if($jenisPembayaran->keterangan)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $jenisPembayaran->keterangan }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Riwayat Pembayaran</h3>
                        <span class="text-sm text-gray-500">
                            {{ $jenisPembayaran->pembayaranSiswa->count() }} transaksi
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    @if($jenisPembayaran->pembayaranSiswa->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Siswa
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jumlah
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Petugas
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($jenisPembayaran->pembayaranSiswa->take(10) as $pembayaran)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $pembayaran->siswa->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $pembayaran->siswa->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $pembayaran->tanggal_bayar->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $pembayaran->formatted_jumlah }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $pembayaran->status_badge }}">
                                                {{ $pembayaran->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $pembayaran->petugas->name }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if($jenisPembayaran->pembayaranSiswa->count() > 10)
                            <div class="px-6 py-4 bg-gray-50 text-center">
                                <a href="{{ route('admin.pembayaran-siswa.index', ['jenis_pembayaran_id' => $jenisPembayaran->id]) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Lihat semua {{ $jenisPembayaran->pembayaranSiswa->count() }} transaksi
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="p-6 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-sm">Belum ada transaksi untuk jenis pembayaran ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Status</h3>
                </div>
                <div class="p-6">
                    <div class="text-center">
                        <div class="mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4
                            {{ $jenisPembayaran->is_active ? 'bg-green-100' : 'bg-red-100' }}">
                            @if($jenisPembayaran->is_active)
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @else
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                                </svg>
                            @endif
                        </div>
                        <p class="text-lg font-medium text-gray-900">
                            {{ $jenisPembayaran->is_active ? 'Aktif' : 'Nonaktif' }}
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $jenisPembayaran->is_active ? 'Tersedia untuk pembayaran' : 'Tidak tersedia untuk pembayaran' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Statistik</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Total Transaksi</span>
                            <span class="text-sm font-medium text-gray-900">{{ $jenisPembayaran->pembayaranSiswa->count() }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Total Nominal</span>
                            <span class="text-sm font-medium text-gray-900">
                                Rp {{ number_format($jenisPembayaran->pembayaranSiswa->sum('jumlah'), 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Lunas</span>
                            <span class="text-sm font-medium text-green-600">
                                {{ $jenisPembayaran->pembayaranSiswa->where('status', 'Lunas')->count() }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Belum Lunas</span>
                            <span class="text-sm font-medium text-red-600">
                                {{ $jenisPembayaran->pembayaranSiswa->where('status', 'Belum Lunas')->count() }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Cicilan</span>
                            <span class="text-sm font-medium text-yellow-600">
                                {{ $jenisPembayaran->pembayaranSiswa->where('status', 'Cicilan')->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Aksi Cepat</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.pembayaran-siswa.create', ['jenis_pembayaran_id' => $jenisPembayaran->id]) }}" 
                           class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Catat Pembayaran
                        </a>
                        
                        <a href="{{ route('admin.pembayaran-siswa.index', ['jenis_pembayaran_id' => $jenisPembayaran->id]) }}" 
                           class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Lihat Transaksi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Timestamps -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Sistem</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm text-gray-600">
                        <div>
                            <span class="font-medium">Dibuat:</span>
                            <p>{{ $jenisPembayaran->created_at->format('d F Y H:i') }}</p>
                        </div>
                        @if($jenisPembayaran->updated_at != $jenisPembayaran->created_at)
                            <div>
                                <span class="font-medium">Diperbarui:</span>
                                <p>{{ $jenisPembayaran->updated_at->format('d F Y H:i') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
