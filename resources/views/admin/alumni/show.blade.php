@extends('layouts.admin')

@section('title', 'Detail Alumni')
@section('page-title', 'Detail Alumni')
@section('page-description', 'Detail alumni - ' . ($alumni->alumniProfile->nama_lengkap ?? $alumni->name))

@section('header-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.alumni.edit', $alumni->id) }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-edit mr-2"></i>Edit Alumni
    </a>
    <form method="POST" action="{{ route('admin.alumni.destroy', $alumni->id) }}" class="inline" 
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus alumni ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-trash mr-2"></i>Hapus Alumni
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 mb-8">
        <div class="flex items-start space-x-6">
            <!-- Profile Picture Placeholder -->
            <div class="w-32 h-32 bg-gradient-to-br from-office-blue to-blue-600 rounded-xl flex items-center justify-center text-white text-4xl font-bold shadow-lg">
                {{ strtoupper(substr($alumni->alumniProfile->nama_lengkap ?? $alumni->name, 0, 2)) }}
            </div>
            
            <!-- Basic Info -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-office-dark mb-2">
                    {{ $alumni->alumniProfile->nama_lengkap ?? $alumni->name }}
                </h2>
                <p class="text-office-gray text-lg mb-4">{{ $alumni->email }}</p>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-office-gray">NIM/NIS</p>
                        <p class="font-medium text-office-dark">{{ $alumni->alumniProfile->nim ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-office-gray">Jurusan</p>
                        <p class="font-medium text-office-dark">{{ $alumni->alumniProfile->jurusan ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-office-gray">Angkatan</p>
                        <p class="font-medium text-office-dark">{{ $alumni->alumniProfile->tahun_masuk ?? '-' }} - {{ $alumni->alumniProfile->tahun_lulus ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-office-gray">Status Verifikasi</p>
                        @if($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'verified')
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Verified
                            </span>
                        @elseif($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'pending')
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>Pending
                            </span>
                        @else
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Rejected
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Alumni Information -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-office-dark mb-6 border-b border-gray-200 pb-3">
                <i class="fas fa-graduation-cap mr-2 text-office-blue"></i>Informasi Alumni
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">Status Alumni</label>
                    <div class="flex items-center">
                        @php
                            $statusConfig = [
                                'bekerja' => ['icon' => 'fas fa-briefcase', 'color' => 'text-green-600', 'bg' => 'bg-green-100'],
                                'kuliah' => ['icon' => 'fas fa-university', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100'],
                                'wirausaha' => ['icon' => 'fas fa-store', 'color' => 'text-purple-600', 'bg' => 'bg-purple-100'],
                                'mencari_kerja' => ['icon' => 'fas fa-search', 'color' => 'text-orange-600', 'bg' => 'bg-orange-100']
                            ];
                            $status = $alumni->alumniProfile->status_alumni ?? 'mencari_kerja';
                            $config = $statusConfig[$status] ?? $statusConfig['mencari_kerja'];
                        @endphp
                        <span class="inline-flex items-center px-3 py-2 rounded-lg {{ $config['bg'] }} {{ $config['color'] }} text-sm font-medium">
                            <i class="{{ $config['icon'] }} mr-2"></i>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </span>
                    </div>
                </div>
                
                @if($alumni->alumniProfile->pekerjaan)
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">Pekerjaan</label>
                    <p class="text-office-dark">{{ $alumni->alumniProfile->pekerjaan }}</p>
                </div>
                @endif
                
                @if($alumni->alumniProfile->perusahaan)
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">Perusahaan</label>
                    <p class="text-office-dark">{{ $alumni->alumniProfile->perusahaan }}</p>
                </div>
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">Tanggal Bergabung</label>
                    <p class="text-office-dark">{{ $alumni->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Contact Information -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-office-dark mb-6 border-b border-gray-200 pb-3">
                <i class="fas fa-address-book mr-2 text-office-blue"></i>Informasi Kontak
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">Email</label>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-office-gray mr-2"></i>
                        <a href="mailto:{{ $alumni->email }}" class="text-office-blue hover:underline">{{ $alumni->email }}</a>
                    </div>
                </div>
                
                @if($alumni->alumniProfile->no_telepon)
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">No. Telepon</label>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-office-gray mr-2"></i>
                        <a href="tel:{{ $alumni->alumniProfile->no_telepon }}" class="text-office-blue hover:underline">{{ $alumni->alumniProfile->no_telepon }}</a>
                    </div>
                </div>
                @endif
                
                @if($alumni->alumniProfile->alamat)
                <div>
                    <label class="block text-sm font-medium text-office-gray mb-1">Alamat</label>
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-office-gray mr-2 mt-1"></i>
                        <p class="text-office-dark">{{ $alumni->alumniProfile->alamat }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Academic History -->
    @if($alumni->alumniProfile)
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mt-8">
        <h3 class="text-lg font-semibold text-office-dark mb-6 border-b border-gray-200 pb-3">
            <i class="fas fa-history mr-2 text-office-blue"></i>Riwayat Akademik
        </h3>
        
        <div class="relative">
            <!-- Timeline line -->
            <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>
            
            <!-- Timeline items -->
            <div class="relative flex items-center mb-6">
                <div class="w-8 h-8 bg-office-blue rounded-full flex items-center justify-center text-white text-sm font-bold z-10">
                    <i class="fas fa-graduation-cap text-xs"></i>
                </div>
                <div class="ml-6">
                    <h4 class="font-semibold text-office-dark">Lulus SMK</h4>
                    <p class="text-office-gray text-sm">{{ $alumni->alumniProfile->tahun_lulus ?? '-' }} • {{ $alumni->alumniProfile->jurusan ?? '-' }}</p>
                </div>
            </div>
            
            <div class="relative flex items-center">
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm font-bold z-10">
                    <i class="fas fa-sign-in-alt text-xs"></i>
                </div>
                <div class="ml-6">
                    <h4 class="font-semibold text-office-dark">Masuk SMK</h4>
                    <p class="text-office-gray text-sm">{{ $alumni->alumniProfile->tahun_masuk ?? '-' }} • {{ $alumni->alumniProfile->jurusan ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Action Buttons -->
    <div class="flex justify-center space-x-4 mt-8">
        <a href="{{ route('admin.alumni.index') }}" 
           class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
        </a>
        <a href="{{ route('admin.alumni.edit', $alumni->id) }}" 
           class="px-6 py-3 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
            <i class="fas fa-edit mr-2"></i>Edit Data
        </a>
    </div>
</div>
@endsection
