@extends('layouts.alumni')

@section('title', $topic->judul)
@section('page-title', 'Forum Diskusi')
@section('page-description', 'Diskusi: ' . $topic->judul)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-3">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('alumni.forum') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Forum
            </a>
        </div>

        <!-- Topic -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <!-- Topic Header -->
            <div class="mb-4">
                <div class="flex items-center space-x-2 mb-3">
                    @if($topic->kategori)
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            <i class="fas fa-tag mr-1"></i>
                            {{ ucfirst($topic->kategori) }}
                        </span>
                    @endif
                    <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                        <i class="fas fa-comments mr-1"></i>
                        {{ $posts->total() }} balasan
                    </span>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-900 mb-3">{{ $topic->judul }}</h1>
                
                <div class="flex items-center space-x-4 text-sm text-gray-600">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-2">
                            <i class="fas fa-user text-white text-xs"></i>
                        </div>
                        <span class="font-medium">{{ $topic->creator->name }}</span>
                    </div>
                    <span>•</span>
                    <span>{{ $topic->created_at->format('d F Y, H:i') }} WIB</span>
                </div>
            </div>

            <!-- Topic Content -->
            <div class="prose max-w-none text-gray-700">
                {!! nl2br(e($topic->deskripsi)) !!}
            </div>
        </div>

        <!-- Add New Post Form -->
        @if($topic->status == 'active')
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                Tambah Balasan
            </h3>
            <form method="POST" action="{{ route('alumni.forum.post.store', $topic->id) }}" class="space-y-4">
                @csrf
                <div>
                    <textarea name="konten" 
                              rows="4" 
                              placeholder="Tulis balasan Anda untuk topik ini..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"
                              required></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 font-medium transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Posts -->
        <div class="space-y-6">
            @forelse($posts as $post)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <!-- Post Header -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-blue-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-xs"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $post->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $post->created_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Post Content -->
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($post->konten)) !!}
                    </div>
                    
                    <!-- Reply Button -->
                    @if($topic->status == 'active')
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <button onclick="toggleReplyForm({{ $post->id }})" 
                                class="text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors">
                            <i class="fas fa-reply mr-1"></i>Balas postingan ini
                        </button>
                    </div>
                    
                    <!-- Reply Form (Hidden by default) -->
                    <div id="reply-form-{{ $post->id }}" class="mt-4 hidden">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <form method="POST" action="{{ route('alumni.forum.post.reply', $post->id) }}" class="space-y-3">
                                @csrf
                                <div>
                                    <textarea name="konten" 
                                              rows="3" 
                                              placeholder="Tulis balasan untuk {{ $post->user->name }}..."
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none text-sm"
                                              required></textarea>
                                </div>
                                <div class="flex justify-end space-x-2">
                                    <button type="button" 
                                            onclick="toggleReplyForm({{ $post->id }})"
                                            class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm transition-colors">
                                        Batal
                                    </button>
                                    <button type="submit" 
                                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-all">
                                        <i class="fas fa-paper-plane mr-1"></i>Kirim Balasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Replies -->
                    @if($post->replies && $post->replies->count() > 0)
                        <div class="mt-6 ml-8 space-y-4">
                            <h4 class="text-sm font-medium text-gray-700 border-b border-gray-200 pb-2">
                                <i class="fas fa-comments mr-1"></i>{{ $post->replies->count() }} Balasan
                            </h4>
                            @foreach($post->replies as $reply)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <!-- Reply Header -->
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="w-6 h-6 bg-gradient-to-br from-purple-500 to-pink-600 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-white text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $reply->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $reply->created_at->format('d F Y, H:i') }} WIB</p>
                                    </div>
                                </div>
                                
                                <!-- Reply Content -->
                                <div class="text-sm text-gray-700">
                                    {!! nl2br(e($reply->konten)) !!}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada balasan</h3>
                    <p class="text-gray-600">Jadilah yang pertama untuk membalas topik ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Topic Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                Info Topik
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Dibuat oleh</p>
                    <p class="font-medium">{{ $topic->creator->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tanggal dibuat</p>
                    <p class="font-medium">{{ $topic->created_at->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total balasan</p>
                    <p class="font-medium">{{ $posts->total() }} balasan</p>
                </div>
                @if($topic->kategori)
                    <div>
                        <p class="text-sm text-gray-600">Kategori</p>
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                            {{ ucfirst($topic->kategori) }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Topics -->
        @if($relatedTopics->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-list mr-2 text-blue-600"></i>
                    Topik Terkait
                </h3>
                <div class="space-y-3">
                    @foreach($relatedTopics as $relatedTopic)
                        <div class="border-b border-gray-100 pb-3 last:border-b-0 last:pb-0">
                            <h4 class="text-sm font-medium text-gray-900 mb-1">
                                <a href="{{ route('alumni.forum.show', $relatedTopic->id) }}" 
                                   class="hover:text-blue-600 transition-colors line-clamp-2">
                                    {{ $relatedTopic->judul }}
                                </a>
                            </h4>
                            <div class="flex items-center text-xs text-gray-500">
                                <span>{{ $relatedTopic->creator->name }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ $relatedTopic->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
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

@push('scripts')
<script>
function toggleReplyForm(postId) {
    const form = document.getElementById('reply-form-' + postId);
    if (form.classList.contains('hidden')) {
        form.classList.remove('hidden');
        form.querySelector('textarea').focus();
    } else {
        form.classList.add('hidden');
        form.querySelector('textarea').value = '';
    }
}
</script>
@endpush
