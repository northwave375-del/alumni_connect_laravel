@extends('layouts.public')

@section('title', 'Forum Diskusi')
@section('page-badge', 'Komunitas Alumni')
@section('page-title')
    Forum
    <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
        Diskusi
    </span>
@endsection
@section('page-description', 'Bergabunglah dalam diskusi dengan sesama alumni SMK Bina Sriwijaya. Berbagi pengalaman, tips karir, dan informasi bermanfaat lainnya')

@section('page-actions')
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        @guest
            <a href="{{ route('register') }}" 
               class="group bg-gradient-to-r from-orange-500 to-pink-500 text-white px-8 py-4 rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                <i class="fas fa-user-plus mr-2 group-hover:animate-bounce"></i>Bergabung Diskusi
            </a>
        @endguest
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-12 card-hover">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Cari Topik Diskusi</h2>
                <p class="text-gray-600">Temukan diskusi menarik atau mulai topik baru dengan sesama alumni</p>
            </div>
            
            <form method="GET" action="{{ route('forum.index') }}" class="flex flex-col md:flex-row gap-6">
                <!-- Search Input -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-blue-600"></i>Kata Kunci
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari berdasarkan judul atau konten diskusi..." 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tags mr-2 text-purple-600"></i>Kategori
                    </label>
                    <select name="kategori" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Semua Kategori</option>
                        <option value="karir" {{ request('kategori') == 'karir' ? 'selected' : '' }}>Karir</option>
                        <option value="networking" {{ request('kategori') == 'networking' ? 'selected' : '' }}>Networking</option>
                        <option value="tips" {{ request('kategori') == 'tips' ? 'selected' : '' }}>Tips & Trik</option>
                        <option value="umum" {{ request('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="teknologi" {{ request('kategori') == 'teknologi' ? 'selected' : '' }}>Teknologi</option>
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

        <!-- Forum Topics -->
        <div class="mb-16">
            @if($topics->count() > 0)
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Topik Diskusi Terbaru</h2>
                    <p class="text-gray-600">Menampilkan {{ $topics->firstItem() }} - {{ $topics->lastItem() }} dari {{ $topics->total() }} topik diskusi</p>
                </div>
                
                <div class="space-y-6">
                    @foreach($topics as $topic)
                    <article class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 card-hover">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <!-- Topic Header -->
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-900 mb-1 hover:text-blue-600 transition-colors">
                                            {{ $topic->judul }}
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            oleh <span class="font-medium">{{ $topic->user->name ?? 'Alumni' }}</span> • {{ $topic->created_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Topic Content -->
                                <p class="text-gray-600 text-sm mb-6 line-clamp-3 leading-relaxed ml-16">
                                    {{ Str::limit(strip_tags($topic->konten), 200) }}
                                </p>
                                
                                <!-- Topic Stats -->
                                <div class="flex items-center space-x-8 text-sm text-gray-500 ml-16">
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center mr-2">
                                            <i class="fas fa-comments text-blue-600 text-xs"></i>
                                        </div>
                                        <span>{{ $topic->posts_count ?? 0 }} balasan</span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 bg-green-100 rounded-lg flex items-center justify-center mr-2">
                                            <i class="fas fa-eye text-green-600 text-xs"></i>
                                        </div>
                                        <span>{{ $topic->views ?? 0 }} views</span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 bg-purple-100 rounded-lg flex items-center justify-center mr-2">
                                            <i class="fas fa-clock text-purple-600 text-xs"></i>
                                        </div>
                                        <span>{{ $topic->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Topic Category & Status -->
                            <div class="flex flex-col items-end space-y-2">
                                @if($topic->kategori)
                                    <span class="px-3 py-1 bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 text-xs font-medium rounded-full border border-blue-200">
                                        {{ ucfirst($topic->kategori) }}
                                    </span>
                                @endif
                                <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 text-xs font-medium rounded-full border border-green-200">
                                    {{ ucfirst($topic->status ?? 'aktif') }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- View Topic Button -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <a href="{{ route('forum.show', $topic->id) }}" 
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                                <i class="fas fa-comments mr-2"></i>
                                <span>Ikut Diskusi</span>
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    {{ $topics->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-comments text-blue-500 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Belum Ada Diskusi</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">Jadilah yang pertama memulai diskusi dengan sesama alumni. Berbagi pengalaman dan tips karir!</p>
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
