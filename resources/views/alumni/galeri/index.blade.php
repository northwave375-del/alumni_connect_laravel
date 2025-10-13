@extends('layouts.alumni')

@section('title', 'Galeri Alumni')
@section('page-title', 'Galeri')
@section('page-description', 'Koleksi foto dan dokumentasi kegiatan SMK Bina Sriwijaya')

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('alumni.galeri') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Search -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-1"></i>Cari Foto
                </label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Judul foto atau deskripsi...">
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
                    <a href="{{ route('alumni.galeri') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="text-sm text-gray-600">
                {{ $galeri->count() }} dari {{ $galeri->total() }} foto
            </div>
        </div>
    </form>
</div>

<!-- Gallery Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($galeri as $item)
        <div class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <!-- Image -->
            <div class="aspect-square bg-gray-200 relative overflow-hidden">
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                         alt="{{ $item->judul }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                        <i class="fas fa-image text-gray-500 text-3xl"></i>
                    </div>
                @endif
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                    <a href="{{ route('alumni.galeri.show', $item->id) }}" 
                       class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white text-gray-900 px-4 py-2 rounded-lg font-medium hover:bg-gray-100">
                        <i class="fas fa-eye mr-2"></i>
                        Lihat Detail
                    </a>
                </div>

                <!-- Category Badge -->
                @if($item->kategori)
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center px-2 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">
                            {{ ucfirst($item->kategori) }}
                        </span>
                    </div>
                @endif
            </div>

            <!-- Content -->
            <div class="p-4">
                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $item->judul }}</h3>
                @if($item->deskripsi)
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $item->deskripsi }}</p>
                @endif
                
                <!-- Footer -->
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>{{ $item->created_at->format('d M Y') }}</span>
                    @if($item->uploader)
                        <span>oleh {{ $item->uploader->name }}</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-images text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada foto ditemukan</h3>
                <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian atau filter Anda</p>
                <a href="{{ route('alumni.galeri') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-refresh mr-2"></i>
                    Reset Pencarian
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($galeri->hasPages())
    <div class="mt-8">
        {{ $galeri->appends(request()->query())->links() }}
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
    
    .aspect-square {
        aspect-ratio: 1 / 1;
    }
</style>
@endpush
