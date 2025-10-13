@extends('layouts.alumni')

@section('title', 'Forum Diskusi Alumni')
@section('page-title', 'Forum Diskusi')
@section('page-description', 'Bergabunglah dalam diskusi dengan sesama alumni SMK Bina Sriwijaya')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-3">
        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <form method="GET" action="{{ route('alumni.forum') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Search -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-1"></i>Cari Topik
                        </label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Judul topik atau deskripsi...">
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
                            <a href="{{ route('alumni.forum') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                                <i class="fas fa-times mr-2"></i>
                                Reset Filter
                            </a>
                        @endif
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ $topics->count() }} dari {{ $topics->total() }} topik
                    </div>
                </div>
            </form>
        </div>

        <!-- Topics List -->
        <div class="space-y-4">
            @forelse($topics as $topic)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                    <!-- Topic Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                @if($topic->kategori)
                                    <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ ucfirst($topic->kategori) }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    <i class="fas fa-comments mr-1"></i>
                                    {{ $topic->posts_count }} balasan
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                <a href="{{ route('alumni.forum.show', $topic->id) }}" 
                                   class="hover:text-blue-600 transition-colors">
                                    {{ $topic->judul }}
                                </a>
                            </h3>
                            
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $topic->deskripsi }}</p>
                        </div>
                    </div>

                    <!-- Topic Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-2">
                                    <i class="fas fa-user text-white text-xs"></i>
                                </div>
                                <span>{{ $topic->user->name }}</span>
                            </div>
                            <span class="text-xs text-gray-500">
                                {{ $topic->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        <a href="{{ route('alumni.forum.show', $topic->id) }}" 
                           class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Baca
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada topik ditemukan</h3>
                    <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian atau filter Anda</p>
                    <a href="{{ route('alumni.forum') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-refresh mr-2"></i>
                        Reset Pencarian
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($topics->hasPages())
            <div class="mt-8">
                {{ $topics->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Recent Posts -->
        @if($recentPosts->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-clock mr-2 text-blue-600"></i>
                    Postingan Terbaru
                </h3>
                <div class="space-y-4">
                    @foreach($recentPosts as $post)
                        <div class="border-b border-gray-100 pb-3 last:border-b-0 last:pb-0">
                            <h4 class="text-sm font-medium text-gray-900 mb-1">
                                <a href="{{ route('alumni.forum.show', $post->topic->id) }}" 
                                   class="hover:text-blue-600 transition-colors line-clamp-2">
                                    {{ $post->topic->judul }}
                                </a>
                            </h4>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>{{ $post->user->name }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Categories -->
        @if($categories->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-tags mr-2 text-blue-600"></i>
                    Kategori
                </h3>
                <div class="space-y-2">
                    @foreach($categories as $category)
                        <a href="{{ route('alumni.forum', ['kategori' => $category]) }}" 
                           class="block px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-50 hover:text-blue-600 transition-colors {{ request('kategori') == $category ? 'bg-blue-50 text-blue-600' : '' }}">
                            <i class="fas fa-tag mr-2"></i>
                            {{ ucfirst($category) }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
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
</style>
@endpush
