@extends('layouts.admin')

@section('title', 'Edit Pembayaran Alumni')
@section('page-title', 'Edit Pembayaran Alumni')
@section('page-description', 'Ubah data pembayaran alumni')

@section('header-actions')
<a href="{{ route('admin.alumni-payments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors shadow-lg hover:shadow-xl">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
</a>
@endsection

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                <i class="fas fa-home mr-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <div class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                <a href="{{ route('admin.alumni-payments.index') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600">Pembayaran Alumni</a>
            </div>
        </li>
        <li>
            <div class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                <span class="ml-1 text-sm font-medium text-gray-500">Edit</span>
            </div>
        </li>
    </ol>
</nav>

<!-- Form Card -->
<div class="bg-white rounded-xl shadow-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-edit mr-2 text-blue-500"></i>
            Form Edit Pembayaran Alumni
        </h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.alumni-payments.update', $alumniPayment) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Alumni Selection -->
                <div>
                    <label for="alumni_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Alumni <span class="text-red-500">*</span>
                    </label>
                    <select name="alumni_id" id="alumni_id" 
                            class="alumni-search w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('alumni_id') border-red-500 @enderror" 
                            required>
                        <option value="{{ $alumniPayment->alumni_id }}" selected>
                            {{ $alumniPayment->alumni->name }} - {{ $alumniPayment->alumni->email }}
                        </option>
                    </select>
                    @error('alumni_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Ketik nama, email, atau NIM untuk mencari alumni</p>
                </div>
                
                <!-- Payment Type -->
                <div>
                    <label for="payment_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Tipe Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="payment_type" id="payment_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('payment_type') border-red-500 @enderror" 
                            required>
                        <option value="">Pilih Tipe Pembayaran</option>
                        @foreach($paymentTypes as $type)
                            <option value="{{ $type }}" {{ old('payment_type', $alumniPayment->payment_type) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <input type="text" name="description" id="description" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror" 
                       value="{{ old('description', $alumniPayment->description) }}" 
                       placeholder="Masukkan deskripsi pembayaran"
                       required>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Amount -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="amount" id="amount" 
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('amount') border-red-500 @enderror" 
                               value="{{ old('amount', $alumniPayment->amount) }}" 
                               step="1000" 
                               min="0" 
                               placeholder="0"
                               required>
                    </div>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror" 
                            required>
                        <option value="Pending" {{ old('status', $alumniPayment->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Paid" {{ old('status', $alumniPayment->status) == 'Paid' ? 'selected' : '' }}>Paid</option>
                        <option value="Cancelled" {{ old('status', $alumniPayment->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Payment Method -->
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                        Metode Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="payment_method" id="payment_method" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('payment_method') border-red-500 @enderror" 
                            required>
                        <option value="Transfer" {{ old('payment_method', $alumniPayment->payment_method) == 'Transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="Cash" {{ old('payment_method', $alumniPayment->payment_method) == 'Cash' ? 'selected' : '' }}>Tunai</option>
                        <option value="E-Wallet" {{ old('payment_method', $alumniPayment->payment_method) == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        <option value="Credit Card" {{ old('payment_method', $alumniPayment->payment_method) == 'Credit Card' ? 'selected' : '' }}>Kartu Kredit</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Reference Number -->
                <div>
                    <label for="reference_number" class="block text-sm font-medium text-gray-700 mb-2">
                        Nomor Referensi
                    </label>
                    <input type="text" name="reference_number" id="reference_number" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('reference_number') border-red-500 @enderror" 
                           value="{{ old('reference_number', $alumniPayment->reference_number) }}"
                           placeholder="Nomor transaksi/referensi (opsional)">
                    @error('reference_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Payment Date -->
                <div>
                    <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Pembayaran
                    </label>
                    <input type="date" name="payment_date" id="payment_date" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('payment_date') border-red-500 @enderror" 
                           value="{{ old('payment_date', $alumniPayment->payment_date ? $alumniPayment->payment_date->format('Y-m-d') : '') }}">
                    @error('payment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika belum dibayar</p>
                </div>
                
                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Jatuh Tempo
                    </label>
                    <input type="date" name="due_date" id="due_date" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('due_date') border-red-500 @enderror" 
                           value="{{ old('due_date', $alumniPayment->due_date ? $alumniPayment->due_date->format('Y-m-d') : '') }}">
                    @error('due_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Tanggal batas pembayaran</p>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>
                <textarea name="notes" id="notes" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror"
                          placeholder="Tambahkan catatan tambahan (opsional)">{{ old('notes', $alumniPayment->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if($alumniPayment->receipt_number)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    <span class="text-blue-800 font-medium">Nomor Kwitansi: {{ $alumniPayment->receipt_number }}</span>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>
                    Update Pembayaran
                </button>
                <a href="{{ route('admin.alumni-payments.index') }}" class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--single {
    height: 42px;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 26px;
    padding-left: 0;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
    right: 8px;
}
.select2-dropdown {
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
}
.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.alumni-search').select2({
        placeholder: 'Cari dan pilih alumni...',
        allowClear: true,
        ajax: {
            url: '{{ route("admin.alumni-payments.search-alumni") }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    page: params.page
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: {
                        more: (params.page * 10) < data.total_count
                    }
                };
            },
            cache: true
        },
        minimumInputLength: 2,
        templateResult: function(alumni) {
            if (alumni.loading) {
                return alumni.text;
            }
            return $('<span>' + alumni.text + '</span>');
        },
        templateSelection: function(alumni) {
            return alumni.text || alumni.id;
        }
    });
});
</script>
@endpush

@endsection
