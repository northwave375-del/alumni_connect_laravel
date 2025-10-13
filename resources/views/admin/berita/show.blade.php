@extends('layouts.admin')

@section('title', 'Detail Berita')
@section('page-title', 'Detail Berita')
@section('page-description', 'Detail berita - ' . $berita->judul)

@section('header-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.berita.edit', $berita->id) }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-edit mr-2"></i>Edit Berita
    </a>
    <form method="POST" action="{{ route('admin.berita.destroy', $berita->id) }}" class="inline" 
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-trash mr-2"></i>Hapus Berita
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Article Header -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-8">
        @if($berita->gambar)
            <div class="relative">
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" 
                     class="w-full h-96 object-cover">
                
                <!-- Overlay with title -->
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-white mb-2">{{ $berita->judul }}</h1>
                            <div class="flex items-center space-x-4 text-white/90 text-sm">
                                <span class="flex items-center">
                                    <i class="fas fa-user mr-1"></i>{{ $berita->penulis->name }}
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-calendar mr-1"></i>{{ $berita->created_at->format('d F Y') }}
                                </span>
                            </div>
                        </div>
                        @if($berita->status == 'published')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500 text-white">
                                <i class="fas fa-check-circle mr-1"></i>Published
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-500 text-white">
                                <i class="fas fa-clock mr-1"></i>Draft
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="p-8 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-office-dark mb-2">{{ $berita->judul }}</h1>
                        <div class="flex items-center space-x-4 text-office-gray text-sm">
                            <span class="flex items-center">
                                <i class="fas fa-user mr-1"></i>{{ $berita->penulis->name }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-calendar mr-1"></i>{{ $berita->created_at->format('d F Y') }}
                            </span>
                        </div>
                    </div>
                    @if($berita->status == 'published')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Published
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>Draft
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Article Content -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 mb-6">
                <h3 class="text-lg font-semibold text-office-dark mb-6 border-b border-gray-200 pb-3">
                    <i class="fas fa-file-alt mr-2 text-office-blue"></i>Konten Berita
                </h3>
                <div class="prose max-w-none text-office-gray leading-relaxed">
                    {!! nl2br(e($berita->konten)) !!}
                </div>
            </div>
            
            <!-- Article Actions -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-tools mr-2 text-office-blue"></i>Aksi Artikel
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('admin.berita.edit', $berita->id) }}"
                       class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-edit text-2xl text-blue-600 mb-2"></i>
                        <span class="text-sm text-office-gray">Edit</span>
                    </a>
                    
                    @if($berita->status == 'draft')
                    <button onclick="updateStatus('published')"
                            class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-paper-plane text-2xl text-green-600 mb-2"></i>
                        <span class="text-sm text-office-gray">Publish</span>
                    </button>
                    @else
                    <button onclick="updateStatus('draft')"
                            class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-archive text-2xl text-yellow-600 mb-2"></i>
                        <span class="text-sm text-office-gray">Draft</span>
                    </button>
                    @endif
                    
                    <a href="{{ route('admin.berita.create') }}"
                       class="flex flex-col items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-plus text-2xl text-purple-600 mb-2"></i>
                        <span class="text-sm text-office-gray">Buat Baru</span>
                    </a>
                    
                    <form method="POST" action="{{ route('admin.berita.destroy', $berita->id) }}" class="inline" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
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
            <!-- Article Stats -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-chart-bar mr-2 text-office-blue"></i>Statistik Artikel
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Jumlah Kata</span>
                        <span class="font-medium text-office-dark">{{ str_word_count(strip_tags($berita->konten)) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Jumlah Karakter</span>
                        <span class="font-medium text-office-dark">{{ strlen($berita->konten) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Status</span>
                        <span class="font-medium {{ $berita->status == 'published' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($berita->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Gambar</span>
                        <span class="font-medium text-office-dark">{{ $berita->gambar ? 'Ada' : 'Tidak ada' }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Article Details -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-info-circle mr-2 text-office-blue"></i>Detail Artikel
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Penulis</label>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-office-blue rounded-full flex items-center justify-center text-white text-sm font-bold mr-2">
                                {{ strtoupper(substr($berita->penulis->name, 0, 1)) }}
                            </div>
                            <span class="text-office-dark">{{ $berita->penulis->name }}</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Tanggal Dibuat</label>
                        <p class="text-office-dark">{{ $berita->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    
                    @if($berita->updated_at != $berita->created_at)
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Terakhir Diupdate</label>
                        <p class="text-office-dark">{{ $berita->updated_at->format('d F Y, H:i') }}</p>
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
                    <a href="{{ route('admin.berita.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-list text-office-blue mr-3"></i>
                        <span class="text-office-dark">Semua Berita</span>
                    </a>
                    
                    <a href="{{ route('admin.berita.edit', $berita->id) }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-edit text-office-blue mr-3"></i>
                        <span class="text-office-dark">Edit Artikel</span>
                    </a>
                    
                    <a href="{{ route('admin.berita.create') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-plus text-office-blue mr-3"></i>
                        <span class="text-office-dark">Buat Artikel Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex justify-center space-x-4 mt-8">
        <a href="{{ route('admin.berita.index') }}" 
           class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Berita
        </a>
        <a href="{{ route('admin.berita.edit', $berita->id) }}" 
           class="px-6 py-3 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
            <i class="fas fa-edit mr-2"></i>Edit Artikel
        </a>
    </div>
</div>

<script>
function updateStatus(status) {
    if (confirm('Apakah Anda yakin ingin mengubah status artikel ini?')) {
        fetch(`{{ route('admin.berita.status', $berita->id) }}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Terjadi kesalahan saat mengubah status.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengubah status.');
        });
    }
}
</script>
@endsection
