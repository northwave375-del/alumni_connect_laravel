@extends('layouts.admin')

@section('title', 'Detail Pembayaran Alumni')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-office-dark">Detail Pembayaran Alumni</h1>
                <nav class="flex mt-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('admin.dashboard') }}" class="text-office-gray hover:text-office-blue">Dashboard</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-office-gray text-sm mx-2"></i>
                                <a href="{{ route('admin.alumni-payments.index') }}" class="text-office-gray hover:text-office-blue">Pembayaran Alumni</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-office-gray text-sm mx-2"></i>
                                <span class="text-office-dark font-medium">Detail</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            
            <!-- Status Badge -->
            <div class="flex items-center space-x-3">
                <span class="px-4 py-2 rounded-full text-sm font-medium {{ $alumniPayment->status_badge }}">
                    {{ $alumniPayment->status }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Payment Details - Takes 2 columns on large screens -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-office-blue mr-2"></i>
                        <h3 class="text-lg font-semibold text-office-dark">Informasi Pembayaran</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Alumni:</span>
                                <span class="text-office-dark">{{ $alumniPayment->alumni->name }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Email:</span>
                                <span class="text-office-dark">{{ $alumniPayment->alumni->email }}</span>
                            </div>
                            @if($alumniPayment->alumni->alumniProfile)
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">NIM:</span>
                                <span class="text-office-dark">{{ $alumniPayment->alumni->alumniProfile->nim ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Jurusan:</span>
                                <span class="text-office-dark">{{ $alumniPayment->alumni->alumniProfile->jurusan ?? '-' }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Tipe Pembayaran:</span>
                                <span class="text-office-dark">{{ $alumniPayment->payment_type }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="font-medium text-office-gray">Deskripsi:</span>
                                <span class="text-office-dark text-right">{{ $alumniPayment->description }}</span>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Jumlah:</span>
                                <span class="text-green-600 font-bold text-lg">{{ $alumniPayment->formatted_amount }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Metode Bayar:</span>
                                <span class="text-office-dark">{{ $alumniPayment->payment_method }}</span>
                            </div>
                            @if($alumniPayment->reference_number)
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">No. Referensi:</span>
                                <span class="text-office-dark">{{ $alumniPayment->reference_number }}</span>
                            </div>
                            @endif
                            @if($alumniPayment->receipt_number)
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">No. Kwitansi:</span>
                                <span class="text-office-dark">{{ $alumniPayment->receipt_number }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-office-gray">Tanggal Bayar:</span>
                                <span class="text-office-dark">{{ $alumniPayment->payment_date ? $alumniPayment->payment_date->format('d F Y') : '-' }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="font-medium text-office-gray">Jatuh Tempo:</span>
                                <div class="text-right">
                                    <span class="text-office-dark">{{ $alumniPayment->due_date ? $alumniPayment->due_date->format('d F Y') : '-' }}</span>
                                    @if($alumniPayment->is_overdue)
                                        <span class="block mt-1 px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Terlambat</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($alumniPayment->notes)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-semibold text-office-dark mb-2">Catatan:</h4>
                        <p class="text-office-gray bg-gray-50 p-4 rounded-lg">{{ $alumniPayment->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions & Timeline - Takes 1 column on large screens -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <i class="fas fa-bolt text-accent-orange mr-2"></i>
                        <h3 class="text-lg font-semibold text-office-dark">Aksi Cepat</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.alumni-payments.edit', $alumniPayment) }}" 
                           class="w-full flex items-center justify-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Pembayaran
                        </a>
                        
                        @if($alumniPayment->status === 'Paid')
                            <a href="{{ route('admin.alumni-payments.pdf', $alumniPayment) }}" 
                               class="w-full flex items-center justify-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                                <i class="fas fa-file-pdf mr-2"></i>
                                Download PDF
                            </a>
                        @endif
                        
                        <a href="{{ route('admin.alumni-payments.index') }}" 
                           class="w-full flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke List
                        </a>
                        
                        <form action="{{ route('admin.alumni-payments.destroy', $alumniPayment) }}" 
                              method="POST" class="w-full"
                              onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus Pembayaran
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Payment Timeline -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <i class="fas fa-history text-office-blue mr-2"></i>
                        <h3 class="text-lg font-semibold text-office-dark">Timeline Pembayaran</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-office-blue"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Pembayaran Dibuat</h6>
                                <p class="timeline-text">{{ $alumniPayment->created_at->format('d F Y H:i') }}</p>
                            </div>
                        </div>
                        
                        @if($alumniPayment->payment_date)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-green-500"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Pembayaran Diterima</h6>
                                <p class="timeline-text">{{ $alumniPayment->payment_date->format('d F Y') }}</p>
                                @if($alumniPayment->processedBy)
                                    <small class="text-office-gray">Diproses oleh: {{ $alumniPayment->processedBy->name }}</small>
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        @if($alumniPayment->updated_at != $alumniPayment->created_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-blue-400"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Terakhir Diupdate</h6>
                                <p class="timeline-text">{{ $alumniPayment->updated_at->format('d F Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e5e7eb;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e5e7eb;
}

.timeline-content {
    background: #f9fafb;
    padding: 12px 16px;
    border-radius: 8px;
    border-left: 3px solid #2563eb;
}

.timeline-title {
    margin: 0 0 4px 0;
    font-size: 14px;
    font-weight: 600;
    color: #1f2937;
}

.timeline-text {
    margin: 0;
    font-size: 13px;
    color: #64748b;
}
</style>
@endpush
@endsection
