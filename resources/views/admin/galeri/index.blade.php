@extends('layouts.admin')

@section('title', 'Galeri Kegiatan')
@section('page-title', 'Galeri Kegiatan')
@section('page-description', 'Momen dan kenangan dari SMK Bina Sriwijaya.')

@section('header-actions')
<a href="{{ route('admin.galeri.create') }}" class="px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
    <i class="fas fa-plus mr-2"></i>Unggah Foto
</a>
@endsection

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('admin.galeri.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari foto..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
        </div>

        <!-- Category Filter -->
        <div>
            <select name="kategori" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category }}" {{ request('kategori') == $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>
        </div>

        <!-- Search Button -->
        <div>
            <button type="submit" class="w-full px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

<!-- Gallery Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($galeri as $item)
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all group">
        <!-- Image -->
        <div class="aspect-square bg-gradient-to-br from-gray-100 to-gray-200 relative overflow-hidden">
            @if($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @elseif($item->gambar)
                <!-- Debug: Image path exists in DB but file not found -->
                <div class="w-full h-full flex items-center justify-center bg-red-50">
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-2"></i>
                        <p class="text-red-600 text-sm">Image not found</p>
                        <p class="text-xs text-gray-500">{{ $item->gambar }}</p>
                    </div>
                </div>
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-image text-4xl text-office-gray mb-2"></i>
                        <p class="text-office-gray text-sm">Image</p>
                    </div>
                </div>
            @endif
            
            <!-- Overlay Actions -->
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.galeri.show', $item->id) }}" 
                       class="inline-flex items-center justify-center px-3 py-2 h-8 bg-white text-gray-800 rounded-md hover:bg-gray-100 text-xs font-medium transition-colors">
                        <i class="fas fa-eye mr-1 text-xs"></i>View
                    </a>
                    <a href="{{ route('admin.galeri.edit', $item->id) }}" 
                       class="inline-flex items-center justify-center px-3 py-2 h-8 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-xs font-medium transition-colors">
                        <i class="fas fa-edit mr-1 text-xs"></i>Edit
                    </a>
                    <form method="POST" action="{{ route('admin.galeri.destroy', $item->id) }}" 
                          class="inline-flex" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center justify-center px-3 py-2 h-8 bg-red-600 text-white rounded-md hover:bg-red-700 text-xs font-medium transition-colors">
                            <i class="fas fa-trash mr-1 text-xs"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-4">
            <h4 class="font-semibold text-office-dark mb-1 line-clamp-1">{{ $item->judul }}</h4>
            <p class="text-sm text-office-gray mb-2 line-clamp-2">{{ $item->deskripsi }}</p>
            
            <div class="flex items-center justify-between text-xs text-office-gray">
                <span>{{ $item->kategori }}</span>
                <span>{{ $item->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-12 text-center">
            <i class="fas fa-images text-6xl text-office-gray mb-4"></i>
            <h3 class="text-xl font-semibold text-office-dark mb-2">Belum ada foto</h3>
            <p class="text-office-gray mb-4">Mulai unggah foto kegiatan sekolah dan alumni.</p>
            <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all">
                <i class="fas fa-plus mr-2"></i>Unggah Foto Pertama
            </a>
        </div>
    </div>
    @endforelse
</div>

@if($galeri->count() > 0)
<!-- Pagination -->
<div class="mt-8">
    {{ $galeri->links() }}
</div>
@endif
@endsection
