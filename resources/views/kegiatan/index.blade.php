@extends('layouts.public')

@section('title', 'Kegiatan')
@section('page-badge', 'Kegiatan & Berita')
@section('page-title')
    Kegiatan & 
    <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
        Berita
    </span>
@endsection
@section('page-description', 'Informasi terkini tentang kegiatan sekolah, prestasi alumni, dan berita penting lainnya dari SMK Bina Sriwijaya')

@section('page-actions')
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        @guest
            <a href="{{ route('register') }}" 
               class="group bg-gradient-to-r from-orange-500 to-pink-500 text-white px-8 py-4 rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-user-plus mr-2 group-hover:animate-bounce"></i>Bergabung Sekarang
            </a>
        @endguest
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-12 card-hover">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Cari Kegiatan & Berita</h2>
                <p class="text-gray-600">Temukan informasi kegiatan dan berita terbaru dari SMK Bina Sriwijaya</p>
            </div>
            
            <form method="GET" action="{{ route('kegiatan.index') }}" class="flex flex-col md:flex-row gap-6">
                <!-- Search Input -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-blue-600"></i>Kata Kunci
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari berdasarkan judul atau konten..." 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="md:w-56">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2 text-green-600"></i>Kategori
                    </label>
                    <select name="kategori" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Semua Kategori</option>
                        <option value="kegiatan" {{ request('kategori') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="prestasi" {{ request('kategori') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="pengumuman" {{ request('kategori') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        <option value="berita" {{ request('kategori') == 'berita' ? 'selected' : '' }}>Berita</option>
                    </select>
                </div>

                <!-- Search Button -->
                <div class="md:w-40 flex items-end">
                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 font-medium transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Articles Grid -->
        <div class="mb-16">
            @if($berita->count() > 0)
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Kegiatan & Berita Terbaru</h2>
                    <p class="text-gray-600">Menampilkan {{ $berita->firstItem() }} - {{ $berita->lastItem() }} dari {{ $berita->total() }} artikel</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($berita as $item)
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                        <!-- Image -->
                        <div class="aspect-video bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center relative overflow-hidden">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->judul }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="text-center">
                                    <i class="fas fa-calendar-alt text-4xl text-blue-500 mb-2"></i>
                                    <p class="text-gray-600 text-sm">Kegiatan</p>
                                </div>
                            @endif
                            
                            @if($item->kategori)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-xs font-medium rounded-full">
                                        {{ ucfirst($item->kategori) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2 hover:text-blue-600 transition-colors">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ Str::limit(strip_tags($item->konten), 150) }}
                            </p>
                            
                            <!-- Meta Info -->
                            <div class="flex items-center justify-between text-xs text-gray-500 mb-6">
                                <div class="flex items-center">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $item->penulis->name ?? 'Admin' }}
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $item->created_at->format('d M Y') }}
                                </div>
                            </div>
                            
                            <!-- Read More Button -->
                            <a href="{{ route('kegiatan.show', $item->id) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105">
                                <span>Baca Selengkapnya</span>
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    {{ $berita->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-calendar-alt text-blue-500 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Belum Ada Kegiatan</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">Kegiatan dan berita terbaru akan ditampilkan di sini. Pantau terus untuk update terkini!</p>
                    @guest
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all">
                            <i class="fas fa-user-plus mr-2"></i>Bergabung Sekarang
                        </a>
                    @endguest
                </div>
            @endif
        </div>
    </div>
@endsection
