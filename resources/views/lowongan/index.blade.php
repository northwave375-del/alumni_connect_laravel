@extends('layouts.public')

@section('title', 'Lowongan Kerja')
@section('page-badge', 'Peluang Karir')
@section('page-title')
    Lowongan
    <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
        Kerja
    </span>
@endsection
@section('page-description', 'Temukan peluang karir terbaik dari berbagai perusahaan dan alumni SMK Bina Sriwijaya')

@section('page-actions')
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        @guest
            <a href="{{ route('register') }}" 
               class="group bg-gradient-to-r from-orange-500 to-pink-500 text-white px-8 py-4 rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-user-plus mr-2 group-hover:animate-bounce"></i>Daftar Untuk Melamar
            </a>
        @endguest
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-12 card-hover">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Cari Lowongan Kerja</h2>
                <p class="text-gray-600">Temukan peluang karir terbaik dari berbagai perusahaan dan alumni</p>
            </div>
            
            <form method="GET" action="{{ route('lowongan.index') }}" class="flex flex-col md:flex-row gap-6">
                <!-- Search Input -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-blue-600"></i>Posisi / Perusahaan
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari berdasarkan posisi atau perusahaan..." 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Location Filter -->
                <div class="md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt mr-2 text-red-600"></i>Lokasi
                    </label>
                    <select name="lokasi" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Semua Lokasi</option>
                        <option value="palembang" {{ request('lokasi') == 'palembang' ? 'selected' : '' }}>Palembang</option>
                        <option value="jakarta" {{ request('lokasi') == 'jakarta' ? 'selected' : '' }}>Jakarta</option>
                        <option value="surabaya" {{ request('lokasi') == 'surabaya' ? 'selected' : '' }}>Surabaya</option>
                        <option value="bandung" {{ request('lokasi') == 'bandung' ? 'selected' : '' }}>Bandung</option>
                    </select>
                </div>

                <!-- Type Filter -->
                <div class="md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-clock mr-2 text-green-600"></i>Tipe Kerja
                    </label>
                    <select name="tipe" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Semua Tipe</option>
                        <option value="full-time" {{ request('tipe') == 'full-time' ? 'selected' : '' }}>Full Time</option>
                        <option value="part-time" {{ request('tipe') == 'part-time' ? 'selected' : '' }}>Part Time</option>
                        <option value="internship" {{ request('tipe') == 'internship' ? 'selected' : '' }}>Magang</option>
                        <option value="freelance" {{ request('tipe') == 'freelance' ? 'selected' : '' }}>Freelance</option>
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

        <!-- Jobs Grid -->
        <div class="mb-16">
            @if($lowongan->count() > 0)
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Lowongan Kerja Tersedia</h2>
                    <p class="text-gray-600">Menampilkan {{ $lowongan->firstItem() }} - {{ $lowongan->lastItem() }} dari {{ $lowongan->total() }} lowongan</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($lowongan as $item)
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 card-hover">
                        <!-- Company Header -->
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex items-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-building text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-1 hover:text-blue-600 transition-colors">
                                        {{ $item->posisi }}
                                    </h3>
                                    <p class="text-gray-600 font-medium">{{ $item->perusahaan }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 text-xs font-medium rounded-full border border-green-200">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>
                        
                        <!-- Job Details -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-map-marker-alt text-red-600 text-xs"></i>
                                </div>
                                <span>{{ $item->lokasi }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-clock text-blue-600 text-xs"></i>
                                </div>
                                <span>{{ $item->tipe_pekerjaan ?? 'Full Time' }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-money-bill text-green-600 text-xs"></i>
                                </div>
                                <span>{{ $item->gaji ? 'Rp ' . number_format($item->gaji, 0, ',', '.') : 'Kompetitif' }}</span>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-6 line-clamp-3 leading-relaxed">
                            {{ Str::limit(strip_tags($item->deskripsi), 150) }}
                        </p>
                        
                        <!-- Meta Info -->
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-6 pt-4 border-t border-gray-100">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i>
                                Diposting {{ $item->created_at->format('d M Y') }}
                            </div>
                            @if($item->deadline)
                                <div class="flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    Deadline {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Apply Button -->
                        <a href="{{ route('lowongan.show', $item->id) }}" 
                           class="inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                            <i class="fas fa-eye mr-2"></i>
                            <span>Lihat Detail & Lamar</span>
                        </a>
                    </article>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    {{ $lowongan->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-briefcase text-blue-500 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Belum Ada Lowongan</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">Lowongan kerja terbaru akan ditampilkan di sini. Pantau terus untuk peluang karir terbaik!</p>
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
