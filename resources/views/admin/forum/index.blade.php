@extends('layouts.admin')

@section('title', 'Forum Diskusi')
@section('page-title', 'Forum Diskusi')
@section('page-description', 'Kelola forum diskusi alumni')

@section('header-actions')
<a href="{{ route('admin.forum.create') }}" class="px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
    <i class="fas fa-plus mr-2"></i>Buat Topik
</a>
@endsection

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('admin.forum.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari topik diskusi..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
        </div>

        <!-- Status Filter -->
        <div>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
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

<!-- Forum Topics -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-office-dark">Daftar Topik Diskusi ({{ $topics->total() }})</h3>
    </div>
    
    @if($topics->count() > 0)
        <div class="divide-y divide-gray-200">
            @foreach($topics as $topic)
            <div class="p-6 hover:bg-gray-50 transition-colors">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h4 class="font-semibold text-office-dark">{{ $topic->judul }}</h4>
                            @if($topic->status == 'active')
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    Active
                                </span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                    Closed
                                </span>
                            @endif
                        </div>
                        
                        @if($topic->deskripsi)
                        <p class="text-office-gray text-sm mb-3 line-clamp-2">{{ Str::limit($topic->deskripsi, 150) }}</p>
                        @endif
                        
                        <div class="flex items-center space-x-6 text-xs text-office-gray">
                            <div class="flex items-center">
                                <i class="fas fa-user mr-1"></i>
                                <span>{{ $topic->creator->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-1"></i>
                                <span>{{ $topic->created_at->format('d M Y') }}</span>
                            </div>
                            @if($topic->kategori)
                            <div class="flex items-center">
                                <i class="fas fa-tag mr-1"></i>
                                <span>{{ $topic->kategori }}</span>
                            </div>
                            @endif
                            <div class="flex items-center">
                                <i class="fas fa-comments mr-1"></i>
                                <span>{{ $topic->posts->count() }} balasan</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2 ml-4">
                        <a href="{{ route('admin.forum.show', $topic->id) }}" class="px-3 py-1 text-blue-600 border border-blue-600 rounded hover:bg-blue-50 text-sm font-medium transition-all">
                            View
                        </a>
                        <a href="{{ route('admin.forum.edit', $topic->id) }}" class="px-3 py-1 text-green-600 border border-green-600 rounded hover:bg-green-50 text-sm font-medium transition-all">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.forum.destroy', $topic->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus topik ini? Semua postingan terkait akan ikut terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 text-red-600 border border-red-600 rounded hover:bg-red-50 text-sm font-medium transition-all">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-200">
            {{ $topics->links() }}
        </div>
    @else
        <div class="p-12 text-center">
            <i class="fas fa-comments text-6xl text-office-gray mb-4"></i>
            <h3 class="text-xl font-semibold text-office-dark mb-2">Belum ada topik diskusi</h3>
            <p class="text-office-gray mb-4">Forum diskusi masih kosong. Buat topik pertama untuk memulai diskusi.</p>
            <a href="{{ route('admin.forum.create') }}" class="inline-flex items-center px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all">
                <i class="fas fa-plus mr-2"></i>Buat Topik Pertama
            </a>
        </div>
    @endif
</div>
@endsection
