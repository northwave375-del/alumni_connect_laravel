@extends('layouts.admin')

@section('title', 'Tambah Jenis Pembayaran')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.jenis-pembayaran.index') }}" 
           class="mr-4 text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Tambah Jenis Pembayaran</h1>
            <p class="text-gray-600 mt-1">Buat jenis pembayaran baru untuk sistem</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Informasi Jenis Pembayaran</h3>
        </div>

        <form action="{{ route('admin.jenis-pembayaran.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Jenis -->
                <div class="md:col-span-2">
                    <label for="nama_jenis" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Jenis Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_jenis" 
                           id="nama_jenis"
                           value="{{ old('nama_jenis') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nama_jenis') border-red-500 @enderror"
                           placeholder="Contoh: SPP Bulan Januari 2024"
                           required>
                    @error('nama_jenis')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori" 
                            id="kategori"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('kategori') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Kategori</option>
                        <option value="SPP" {{ old('kategori') === 'SPP' ? 'selected' : '' }}>SPP</option>
                        <option value="Daftar Ulang" {{ old('kategori') === 'Daftar Ulang' ? 'selected' : '' }}>Daftar Ulang</option>
                        <option value="Ujian" {{ old('kategori') === 'Ujian' ? 'selected' : '' }}>Ujian</option>
                        <option value="Kegiatan" {{ old('kategori') === 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="Lainnya" {{ old('kategori') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('kategori')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nominal -->
                <div>
                    <label for="nominal" class="block text-sm font-medium text-gray-700 mb-2">
                        Nominal (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">Rp</span>
                        </div>
                        <input type="number" 
                               name="nominal" 
                               id="nominal"
                               value="{{ old('nominal') }}"
                               class="w-full pl-12 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('nominal') border-red-500 @enderror"
                               placeholder="0"
                               min="0"
                               step="1000"
                               required>
                    </div>
                    @error('nominal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                        Keterangan
                    </label>
                    <textarea name="keterangan" 
                              id="keterangan"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('keterangan') border-red-500 @enderror"
                              placeholder="Deskripsi atau keterangan tambahan tentang jenis pembayaran ini">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Aktif -->
                <div class="md:col-span-2">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               id="is_active"
                               value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            Aktifkan jenis pembayaran ini
                        </label>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">
                        Jenis pembayaran yang aktif akan muncul dalam pilihan saat mencatat pembayaran siswa
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.jenis-pembayaran.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Jenis Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Format nominal input
    document.getElementById('nominal').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        e.target.value = value;
    });

    // Auto generate nama jenis based on kategori
    document.getElementById('kategori').addEventListener('change', function(e) {
        const namaJenisInput = document.getElementById('nama_jenis');
        const currentDate = new Date();
        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        if (e.target.value === 'SPP' && !namaJenisInput.value) {
            const currentMonth = monthNames[currentDate.getMonth()];
            const currentYear = currentDate.getFullYear();
            namaJenisInput.value = `SPP Bulan ${currentMonth} ${currentYear}`;
        }
    });
</script>
@endpush
@endsection
