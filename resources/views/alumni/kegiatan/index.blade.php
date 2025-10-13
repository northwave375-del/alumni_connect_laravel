@extends('layouts.alumni')

@section('title', 'Kegiatan Alumni')
@section('page-title', 'Kegiatan Alumni')
@section('page-description', 'Temukan berbagai kegiatan menarik untuk alumni SMK Bina Sriwijaya')

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('alumni.kegiatan') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-1"></i>Cari Kegiatan
                </label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Judul kegiatan, lokasi, atau deskripsi...">
            </div>

            <!-- Category Filter -->
            <div>
                <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-tag mr-1"></i>Kategori
                </label>
                <select id="kategori" 
                        name="kategori" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('kategori') == $category ? 'selected' : '' }}>
                            {{ ucfirst($category) }}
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
                
                @if(request()->hasAny(['search', 'kategori']))
                    <a href="{{ route('alumni.kegiatan') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="text-sm text-gray-600">
                Menampilkan {{ $kegiatan->count() }} dari {{ $kegiatan->total() }} kegiatan
            </div>
        </div>
    </form>
</div>

<!-- Kegiatan Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($kegiatan as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
            <!-- Image -->
            @if($item->gambar)
                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                         alt="{{ $item->judul }}"
                         class="w-full h-full object-cover">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center px-2 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}
                        </span>
                    </div>
                </div>
            @else
                <div class="aspect-video bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-white text-4xl"></i>
                </div>
            @endif

            <!-- Content -->
            <div class="p-6">
                <div class="mb-3">
                    @if($item->kategori)
                        <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded-full">
                            <i class="fas fa-tag mr-1"></i>
                            {{ ucfirst($item->kategori) }}
                        </span>
                    @endif
                </div>

                <h3 class="font-semibold text-gray-900 text-lg mb-2 line-clamp-2">{{ $item->judul }}</h3>
                
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $item->deskripsi }}</p>

                <div class="space-y-2 mb-4">
                    @if($item->lokasi)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-red-500 w-4"></i>
                            <span>{{ $item->lokasi }}</span>
                        </div>
                    @endif

                    @if($item->waktu_mulai)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2 text-green-500 w-4"></i>
                            <span>{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} WIB</span>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">
                        {{ $item->created_at->diffForHumans() }}
                    </span>
                    
                    <a href="{{ route('alumni.kegiatan.show', $item->id) }}" 
                       class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-eye mr-1"></i>
                        Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-alt text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada kegiatan ditemukan</h3>
                <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian atau filter Anda</p>
                <a href="{{ route('alumni.kegiatan') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-refresh mr-2"></i>
                    Reset Pencarian
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($kegiatan->hasPages())
    <div class="mt-8">
        {{ $kegiatan->appends(request()->query())->links() }}
    </div>
@endif
@endsection

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
