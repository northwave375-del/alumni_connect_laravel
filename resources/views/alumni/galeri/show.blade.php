@extends('layouts.alumni')

@section('title', $galeri->judul)
@section('page-title', 'Detail Galeri')
@section('page-description', 'Foto: ' . $galeri->judul)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('alumni.galeri') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Galeri
        </a>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Image Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                @if($galeri->gambar)
                    <div class="aspect-video bg-gray-200 relative">
                        <img src="{{ asset('storage/' . $galeri->gambar) }}" 
                             alt="{{ $galeri->judul }}"
                             class="w-full h-full object-cover cursor-pointer"
                             onclick="openImageModal(this.src)">
                    </div>
                @else
                    <div class="aspect-video bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                        <i class="fas fa-image text-gray-500 text-6xl"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Section -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <!-- Category -->
                @if($galeri->kategori)
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            <i class="fas fa-tag mr-1"></i>
                            {{ ucfirst($galeri->kategori) }}
                        </span>
                    </div>
                @endif

                <!-- Title -->
                <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $galeri->judul }}</h1>

                <!-- Description -->
                @if($galeri->deskripsi)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $galeri->deskripsi }}</p>
                    </div>
                @endif

                <!-- Meta Information -->
                <div class="space-y-3 pt-4 border-t border-gray-200">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-calendar mr-3 text-blue-500 w-4"></i>
                        <span>{{ $galeri->created_at->format('d F Y, H:i') }} WIB</span>
                    </div>

                    @if($galeri->uploader)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user mr-3 text-green-500 w-4"></i>
                            <span>Diupload oleh {{ $galeri->uploader->name }}</span>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="mt-6 pt-4 border-t border-gray-200">
                    @if($galeri->gambar)
                        <a href="{{ asset('storage/' . $galeri->gambar) }}" 
                           target="_blank"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors w-full justify-center">
                            <i class="fas fa-download mr-2"></i>
                            Lihat Ukuran Penuh
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Gallery -->
    @if($relatedGaleri->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Foto Lainnya</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($relatedGaleri as $item)
                    <div class="group bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <div class="aspect-square bg-gray-200 relative overflow-hidden">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-500 text-xl"></i>
                                </div>
                            @endif
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
                                <a href="{{ route('alumni.galeri.show', $item->id) }}" 
                                   class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-white">
                                    <i class="fas fa-eye text-xl"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-3">
                            <h3 class="text-sm font-medium text-gray-900 line-clamp-2">{{ $item->judul }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button onclick="closeImageModal()" 
                class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
            <i class="fas fa-times text-2xl"></i>
        </button>
        <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
    </div>
</div>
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
    
    .aspect-video {
        aspect-ratio: 16 / 9;
    }
</style>
@endpush

@push('scripts')
<script>
    function openImageModal(src) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        modalImage.src = src;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside the image
    document.getElementById('imageModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeImageModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
</script>
@endpush
