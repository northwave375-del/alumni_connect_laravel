@extends('layouts.admin')

@section('title', 'Catat Pembayaran Siswa')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.pembayaran-siswa.index') }}" 
           class="mr-4 text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Catat Pembayaran Siswa</h1>
            <p class="text-gray-600 mt-1">Input pembayaran baru dari siswa</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Informasi Pembayaran</h3>
        </div>

        <form action="{{ route('admin.pembayaran-siswa.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div class="md:col-span-2">
                    <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Siswa <span class="text-red-500">*</span>
                    </label>
                    <select name="siswa_id" 
                            id="siswa_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('siswa_id') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Siswa</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->name }} - {{ $s->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Pembayaran -->
                <div>
                    <label for="jenis_pembayaran_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="jenis_pembayaran_id" 
                            id="jenis_pembayaran_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('jenis_pembayaran_id') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Jenis Pembayaran</option>
                        @foreach($jenisPembayaran->groupBy('kategori') as $kategori => $items)
                            <optgroup label="{{ $kategori }}">
                                @foreach($items as $jenis)
                                    <option value="{{ $jenis->id }}" 
                                            data-nominal="{{ $jenis->nominal }}"
                                            {{ old('jenis_pembayaran_id') == $jenis->id ? 'selected' : '' }}>
                                        {{ $jenis->nama_jenis }} - {{ $jenis->formatted_nominal }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('jenis_pembayaran_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Bayar -->
                <div>
                    <label for="tanggal_bayar" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Bayar <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="tanggal_bayar" 
                           id="tanggal_bayar"
                           value="{{ old('tanggal_bayar', date('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('tanggal_bayar') border-red-500 @enderror"
                           required>
                    @error('tanggal_bayar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah -->
                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah Bayar (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">Rp</span>
                        </div>
                        <input type="number" 
                               name="jumlah" 
                               id="jumlah"
                               value="{{ old('jumlah') }}"
                               class="w-full pl-12 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('jumlah') border-red-500 @enderror"
                               placeholder="0"
                               min="0"
                               step="1000"
                               required>
                    </div>
                    @error('jumlah')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="status" 
                            id="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Status</option>
                        <option value="Lunas" {{ old('status') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ old('status') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="Cicilan" {{ old('status') === 'Cicilan' ? 'selected' : '' }}>Cicilan</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Metode Bayar -->
                <div>
                    <label for="metode_bayar" class="block text-sm font-medium text-gray-700 mb-2">
                        Metode Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="metode_bayar" 
                            id="metode_bayar"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('metode_bayar') border-red-500 @enderror"
                            required>
                        <option value="">Pilih Metode</option>
                        <option value="Tunai" {{ old('metode_bayar') === 'Tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="Transfer Bank" {{ old('metode_bayar') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="Kartu Debit" {{ old('metode_bayar') === 'Kartu Debit' ? 'selected' : '' }}>Kartu Debit</option>
                        <option value="E-Wallet" {{ old('metode_bayar') === 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                    </select>
                    @error('metode_bayar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No Referensi -->
                <div>
                    <label for="no_referensi" class="block text-sm font-medium text-gray-700 mb-2">
                        No. Referensi/Bukti
                    </label>
                    <input type="text" 
                           name="no_referensi" 
                           id="no_referensi"
                           value="{{ old('no_referensi') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('no_referensi') border-red-500 @enderror"
                           placeholder="Contoh: TRF123456789">
                    @error('no_referensi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Opsional. Isi jika pembayaran melalui transfer atau e-wallet
                    </p>
                </div>

                <!-- Catatan -->
                <div class="md:col-span-2">
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan
                    </label>
                    <textarea name="catatan" 
                              id="catatan"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('catatan') border-red-500 @enderror"
                              placeholder="Catatan tambahan tentang pembayaran ini">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.pembayaran-siswa.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto fill jumlah berdasarkan jenis pembayaran
    document.getElementById('jenis_pembayaran_id').addEventListener('change', function(e) {
        const selectedOption = e.target.options[e.target.selectedIndex];
        const nominal = selectedOption.getAttribute('data-nominal');
        
        if (nominal) {
            document.getElementById('jumlah').value = nominal;
        }
    });

    // Format number input
    document.getElementById('jumlah').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        e.target.value = value;
    });

    // Show/hide no_referensi based on metode_bayar
    document.getElementById('metode_bayar').addEventListener('change', function(e) {
        const noReferensiDiv = document.getElementById('no_referensi').closest('div');
        const noReferensiInput = document.getElementById('no_referensi');
        
        if (e.target.value === 'Tunai') {
            noReferensiInput.value = '';
            noReferensiDiv.style.opacity = '0.5';
        } else {
            noReferensiDiv.style.opacity = '1';
        }
    });

    // Initialize Select2 for better UX (if available)
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#siswa_id').select2({
            placeholder: 'Cari dan pilih siswa...',
            allowClear: true
        });
        
        $('#jenis_pembayaran_id').select2({
            placeholder: 'Pilih jenis pembayaran...',
            allowClear: true
        });
    }
</script>
@endpush
@endsection
