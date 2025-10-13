@extends('layouts.admin')

@section('title', 'Detail Foto Galeri')
@section('page-title', 'Detail Foto Galeri')
@section('page-description', 'Detail foto - ' . $galeri->judul)

@section('header-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.galeri.edit', $galeri->id) }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-edit mr-2"></i>Edit Foto
    </a>
    <form method="POST" action="{{ route('admin.galeri.destroy', $galeri->id) }}" class="inline" 
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-trash mr-2"></i>Hapus Foto
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Main Image Display -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-8">
        @if($galeri->gambar)
            <div class="relative">
                <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" 
                     class="w-full h-96 object-cover">
                
                <!-- Overlay with title -->
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
                    <h1 class="text-2xl font-bold text-white mb-2">{{ $galeri->judul }}</h1>
                    <div class="flex items-center space-x-4 text-white/90 text-sm">
                        <span class="flex items-center">
                            <i class="fas fa-tag mr-1"></i>{{ $galeri->kategori }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-calendar mr-1"></i>{{ $galeri->created_at->format('d F Y') }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-user mr-1"></i>{{ $galeri->uploader->name }}
                        </span>
                    </div>
                </div>
            </div>
        @else
            <div class="h-96 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-image text-6xl text-office-gray mb-4"></i>
                    <p class="text-office-gray text-lg">Gambar tidak tersedia</p>
                </div>
            </div>
        @endif
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Description -->
            @if($galeri->deskripsi)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-align-left mr-2 text-office-blue"></i>Deskripsi
                </h3>
                <div class="prose max-w-none text-office-gray">
                    {!! nl2br(e($galeri->deskripsi)) !!}
                </div>
            </div>
            @endif
            
            <!-- Image Actions -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-tools mr-2 text-office-blue"></i>Aksi
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @if($galeri->gambar)
                    <a href="{{ asset('storage/' . $galeri->gambar) }}" target="_blank"
                       class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-external-link-alt text-2xl text-office-blue mb-2"></i>
                        <span class="text-sm text-office-gray">Buka Gambar</span>
                    </a>
                    
                    <a href="{{ asset('storage/' . $galeri->gambar) }}" download="{{ $galeri->judul }}"
                       class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-download text-2xl text-green-600 mb-2"></i>
                        <span class="text-sm text-office-gray">Download</span>
                    </a>
                    @endif
                    
                    <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                       class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-edit text-2xl text-blue-600 mb-2"></i>
                        <span class="text-sm text-office-gray">Edit</span>
                    </a>
                    
                    <form method="POST" action="{{ route('admin.galeri.destroy', $galeri->id) }}" class="inline" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                            <i class="fas fa-trash text-2xl text-red-600 mb-2"></i>
                            <span class="text-sm text-office-gray">Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Photo Details -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-info-circle mr-2 text-office-blue"></i>Detail Foto
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Judul</label>
                        <p class="text-office-dark font-medium">{{ $galeri->judul }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Kategori</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-office-blue bg-opacity-10 text-office-blue">
                            <i class="fas fa-tag mr-1"></i>{{ $galeri->kategori }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Diunggah oleh</label>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-office-blue rounded-full flex items-center justify-center text-white text-sm font-bold mr-2">
                                {{ strtoupper(substr($galeri->uploader->name, 0, 1)) }}
                            </div>
                            <span class="text-office-dark">{{ $galeri->uploader->name }}</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Tanggal Upload</label>
                        <p class="text-office-dark">{{ $galeri->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    
                    @if($galeri->updated_at != $galeri->created_at)
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Terakhir Diupdate</label>
                        <p class="text-office-dark">{{ $galeri->updated_at->format('d F Y, H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Quick Navigation -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-compass mr-2 text-office-blue"></i>Navigasi
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.galeri.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-images text-office-blue mr-3"></i>
                        <span class="text-office-dark">Semua Galeri</span>
                    </a>
                    
                    <a href="{{ route('admin.galeri.index', ['kategori' => $galeri->kategori]) }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-filter text-office-blue mr-3"></i>
                        <span class="text-office-dark">Kategori: {{ $galeri->kategori }}</span>
                    </a>
                    
                    <a href="{{ route('admin.galeri.create') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-plus text-office-blue mr-3"></i>
                        <span class="text-office-dark">Tambah Foto Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex justify-center space-x-4 mt-8">
        <a href="{{ route('admin.galeri.index') }}" 
           class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Galeri
        </a>
        <a href="{{ route('admin.galeri.edit', $galeri->id) }}" 
           class="px-6 py-3 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
            <i class="fas fa-edit mr-2"></i>Edit Foto
        </a>
    </div>
</div>
@endsection
