@extends('layouts.alumni')

@section('title', 'Lowongan Kerja Alumni')
@section('page-title', 'Lowongan Kerja')
@section('page-description', 'Temukan peluang karir terbaik untuk alumni SMK Bina Sriwijaya')

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('alumni.lowongan') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-1"></i>Cari Lowongan
                </label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Posisi, perusahaan, atau lokasi...">
            </div>

            <!-- Location Filter -->
            <div>
                <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt mr-1"></i>Lokasi
                </label>
                <select id="lokasi" 
                        name="lokasi" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $location)
                        <option value="{{ $location }}" {{ request('lokasi') == $location ? 'selected' : '' }}>
                            {{ $location }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Job Type Filter -->
            <div>
                <label for="tipe_pekerjaan" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-briefcase mr-1"></i>Tipe Pekerjaan
                </label>
                <select id="tipe_pekerjaan" 
                        name="tipe_pekerjaan" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Tipe</option>
                    @foreach($jobTypes as $type)
                        <option value="{{ $type }}" {{ request('tipe_pekerjaan') == $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('-', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Cari
                </button>
                
                @if(request()->hasAny(['search', 'lokasi', 'tipe_pekerjaan', 'gaji_min']))
                    <a href="{{ route('alumni.lowongan') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="text-sm text-gray-600">
                Menampilkan {{ $lowongan->count() }} dari {{ $lowongan->total() }} lowongan
            </div>
        </div>
    </form>
</div>

<!-- Lowongan Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @forelse($lowongan as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
            <!-- Header -->
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 text-lg mb-2">{{ $item->judul }}</h3>
                    <p class="text-blue-600 font-medium mb-1">{{ $item->perusahaan }}</p>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-1 text-red-500"></i>
                        <span>{{ $item->lokasi }}</span>
                    </div>
                </div>
                <div class="text-right">
                    @if($item->tipe_pekerjaan)
                        <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                            {{ ucfirst(str_replace('-', ' ', $item->tipe_pekerjaan)) }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $item->deskripsi }}</p>

            <!-- Details -->
            <div class="space-y-2 mb-4">
                @if($item->gaji_min && $item->gaji_max)
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-money-bill-wave mr-2 text-green-500 w-4"></i>
                        <span>Rp {{ number_format($item->gaji_min) }} - Rp {{ number_format($item->gaji_max) }}</span>
                    </div>
                @elseif($item->gaji_min)
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-money-bill-wave mr-2 text-green-500 w-4"></i>
                        <span>Mulai dari Rp {{ number_format($item->gaji_min) }}</span>
                    </div>
                @endif

                @if($item->pengalaman_min)
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-user-tie mr-2 text-blue-500 w-4"></i>
                        <span>Min. {{ $item->pengalaman_min }} tahun pengalaman</span>
                    </div>
                @endif

                @if($item->pendidikan_min)
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-graduation-cap mr-2 text-purple-500 w-4"></i>
                        <span>{{ $item->pendidikan_min }}</span>
                    </div>
                @endif

                @if($item->deadline)
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-calendar-times mr-2 text-red-500 w-4"></i>
                        <span>Deadline: {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}</span>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <span class="text-xs text-gray-500">
                    {{ $item->created_at->diffForHumans() }}
                </span>
                
                <a href="{{ route('alumni.lowongan.show', $item->id) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Detail
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-briefcase text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada lowongan ditemukan</h3>
                <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian atau filter Anda</p>
                <a href="{{ route('alumni.lowongan') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-refresh mr-2"></i>
                    Reset Pencarian
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($lowongan->hasPages())
    <div class="mt-8">
        {{ $lowongan->appends(request()->query())->links() }}
    </div>
@endif
@endsection

@push('styles')
<style>
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
