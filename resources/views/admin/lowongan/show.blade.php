@extends('layouts.admin')

@section('title', 'Detail Lowongan Kerja')
@section('page-title', 'Detail Lowongan Kerja')
@section('page-description', 'Detail lowongan - ' . $lowongan->judul)

@section('header-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.lowongan.edit', $lowongan->id) }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-edit mr-2"></i>Edit Lowongan
    </a>
    <form method="POST" action="{{ route('admin.lowongan.destroy', $lowongan->id) }}" class="inline" 
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-trash mr-2"></i>Hapus Lowongan
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Job Header -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 mb-8">
        <div class="flex items-start justify-between mb-6">
            <div class="flex-1">
                <div class="mb-4">
                    <h2 class="text-2xl font-bold text-office-dark">{{ $lowongan->judul }}</h2>
                    <p class="text-office-blue text-lg font-medium">{{ $lowongan->perusahaan }}</p>
                    <p class="text-office-gray">{{ $lowongan->lokasi }}</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <!-- Status Badge -->
                    @if($lowongan->status == 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Active
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Closed
                        </span>
                    @endif
                    
                    <!-- Job Type Badge -->
                    @php
                        $typeConfig = [
                            'full-time' => ['color' => 'bg-blue-100 text-blue-800', 'label' => 'Full Time'],
                            'part-time' => ['color' => 'bg-purple-100 text-purple-800', 'label' => 'Part Time'],
                            'contract' => ['color' => 'bg-orange-100 text-orange-800', 'label' => 'Contract'],
                            'internship' => ['color' => 'bg-yellow-100 text-yellow-800', 'label' => 'Internship']
                        ];
                        $config = $typeConfig[$lowongan->tipe_pekerjaan] ?? $typeConfig['full-time'];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $config['color'] }}">
                        <i class="fas fa-briefcase mr-1"></i>{{ $config['label'] }}
                    </span>
                    
                    <!-- Deadline Badge -->
                    @if($lowongan->deadline)
                        @php
                            $isExpired = $lowongan->deadline->isPast();
                            $badgeColor = $isExpired ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800';
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $badgeColor }}">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $isExpired ? 'Expired' : 'Deadline: ' . $lowongan->deadline->format('d M Y') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-6 border-t border-gray-200">
            <div class="text-center">
                <p class="text-sm text-office-gray">Dibuat oleh</p>
                <p class="font-medium text-office-dark">{{ $lowongan->creator->name }}</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-office-gray">Tanggal Posting</p>
                <p class="font-medium text-office-dark">{{ $lowongan->created_at->format('d M Y') }}</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-office-gray">Terakhir Update</p>
                <p class="font-medium text-office-dark">{{ $lowongan->updated_at->format('d M Y') }}</p>
            </div>
            <div class="text-center">
                <p class="text-sm text-office-gray">Deadline</p>
                <p class="font-medium text-office-dark">{{ $lowongan->deadline ? $lowongan->deadline->format('d M Y') : '-' }}</p>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Job Image/Poster -->
            @if($lowongan->gambar)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-image mr-2 text-office-blue"></i>Gambar/Poster Lowongan
                </h3>
                <div class="text-center">
                    <div class="inline-block rounded-lg overflow-hidden shadow-lg border border-gray-200">
                        <img src="{{ asset('storage/' . $lowongan->gambar) }}" 
                             alt="Poster {{ $lowongan->judul }}" 
                             class="max-w-full h-auto max-h-96 object-contain">
                    </div>
                    <p class="text-sm text-office-gray mt-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Gambar/poster untuk lowongan {{ $lowongan->judul }}
                    </p>
                </div>
            </div>
            @endif
            <!-- Job Description -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-file-alt mr-2 text-office-blue"></i>Deskripsi Pekerjaan
                </h3>
                <div class="prose max-w-none text-office-gray">
                    {!! nl2br(e($lowongan->deskripsi)) !!}
                </div>
            </div>
            
            <!-- Requirements -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-list-check mr-2 text-office-blue"></i>Persyaratan
                </h3>
                <div class="prose max-w-none text-office-gray">
                    {!! nl2br(e($lowongan->requirements)) !!}
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Salary Information -->
            @if($lowongan->gaji_min || $lowongan->gaji_max)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-money-bill-wave mr-2 text-office-blue"></i>Informasi Gaji
                </h3>
                <div class="text-center">
                    @if($lowongan->gaji_min && $lowongan->gaji_max)
                        <p class="text-2xl font-bold text-office-dark">
                            Rp {{ number_format($lowongan->gaji_min, 0, ',', '.') }} - {{ number_format($lowongan->gaji_max, 0, ',', '.') }}
                        </p>
                        <p class="text-office-gray text-sm">per bulan</p>
                    @elseif($lowongan->gaji_min)
                        <p class="text-2xl font-bold text-office-dark">
                            Rp {{ number_format($lowongan->gaji_min, 0, ',', '.') }}+
                        </p>
                        <p class="text-office-gray text-sm">minimum per bulan</p>
                    @elseif($lowongan->gaji_max)
                        <p class="text-2xl font-bold text-office-dark">
                            Rp {{ number_format($lowongan->gaji_max, 0, ',', '.') }}
                        </p>
                        <p class="text-office-gray text-sm">maksimum per bulan</p>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Contact Information -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-address-book mr-2 text-office-blue"></i>Informasi Kontak
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Email</label>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-office-gray mr-2"></i>
                            <a href="mailto:{{ $lowongan->contact_email }}" class="text-office-blue hover:underline">{{ $lowongan->contact_email }}</a>
                        </div>
                    </div>
                    
                    @if($lowongan->contact_phone)
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Telepon</label>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-office-gray mr-2"></i>
                            <a href="tel:{{ $lowongan->contact_phone }}" class="text-office-blue hover:underline">{{ $lowongan->contact_phone }}</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Job Details -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-info-circle mr-2 text-office-blue"></i>Detail Pekerjaan
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-office-gray">Tipe Pekerjaan</span>
                        <span class="font-medium text-office-dark">{{ $config['label'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-office-gray">Status</span>
                        <span class="font-medium {{ $lowongan->status == 'active' ? 'text-green-600' : 'text-red-600' }}">
                            {{ ucfirst($lowongan->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-office-gray">Lokasi</span>
                        <span class="font-medium text-office-dark">{{ $lowongan->lokasi }}</span>
                    </div>
                    @if($lowongan->deadline)
                    <div class="flex justify-between">
                        <span class="text-office-gray">Deadline</span>
                        <span class="font-medium text-office-dark">{{ $lowongan->deadline->format('d M Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex justify-center space-x-4 mt-8">
        <a href="{{ route('admin.lowongan.index') }}" 
           class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
        </a>
        <a href="{{ route('admin.lowongan.edit', $lowongan->id) }}" 
           class="px-6 py-3 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
            <i class="fas fa-edit mr-2"></i>Edit Lowongan
        </a>
    </div>
</div>
@endsection
