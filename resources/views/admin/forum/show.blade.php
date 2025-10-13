@extends('layouts.admin')

@section('title', 'Detail Topik Forum')
@section('page-title', 'Detail Topik Forum')
@section('page-description', 'Detail topik - ' . $topic->judul)

@section('header-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.forum.edit', $topic->id) }}" 
       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-edit mr-2"></i>Edit Topik
    </a>
    <form method="POST" action="{{ route('admin.forum.destroy', $topic->id) }}" class="inline" 
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus topik ini? Semua postingan terkait akan ikut terhapus.')">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-trash mr-2"></i>Hapus Topik
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Topic Header -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 mb-8">
        <div class="flex items-start justify-between mb-6">
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-4">
                    <h1 class="text-2xl font-bold text-office-dark">{{ $topic->judul }}</h1>
                    @if($topic->status == 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Active
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Closed
                        </span>
                    @endif
                </div>
                
                <div class="flex items-center space-x-6 text-sm text-office-gray mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $topic->creator->name }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2"></i>
                        <span>{{ $topic->created_at->format('d F Y, H:i') }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-tag mr-2"></i>
                        <span>{{ $topic->kategori }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-comments mr-2"></i>
                        <span>{{ $topic->posts->count() }} postingan</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Topic Description -->
        <div class="prose max-w-none">
            <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-office-blue">
                <h4 class="text-sm font-medium text-office-gray mb-2">Deskripsi Topik:</h4>
                <div class="text-office-dark">
                    {!! nl2br(e($topic->deskripsi)) !!}
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content - Forum Posts -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-office-dark">
                        Postingan ({{ $topic->posts->count() }})
                    </h3>
                </div>
                
                <!-- Add New Post Form -->
                @if($topic->status == 'active')
                <div class="p-6 border-b border-gray-200 bg-gray-50">
                    <h4 class="text-md font-semibold text-office-dark mb-4">Tambah Postingan Baru</h4>
                    <form method="POST" action="{{ route('admin.forum.post.store', $topic->id) }}" class="space-y-4">
                        @csrf
                        <div>
                            <textarea name="konten" 
                                      rows="4" 
                                      placeholder="Tulis postingan Anda di sini..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all resize-none"
                                      required></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                                <i class="fas fa-paper-plane mr-2"></i>Kirim Postingan
                            </button>
                        </div>
                    </form>
                </div>
                @endif

                @if($topic->posts->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($topic->posts->where('parent_id', null) as $post)
                        <div class="p-6">
                            <!-- Main Post -->
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-office-blue rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center space-x-2">
                                            <h4 class="font-medium text-office-dark">{{ $post->user->name }}</h4>
                                            <span class="text-xs text-office-gray">{{ $post->created_at->format('d M Y, H:i') }}</span>
                                        </div>
                                        <form method="POST" action="{{ route('admin.forum.post.delete', $post->id) }}" class="inline" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus postingan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="text-office-gray text-sm">
                                        {!! nl2br(e($post->konten)) !!}
                                    </div>
                                    
                                    <!-- Reply Button -->
                                    @if($topic->status == 'active')
                                    <div class="mt-3">
                                        <button onclick="toggleReplyForm({{ $post->id }})" 
                                                class="text-office-blue hover:text-blue-700 text-sm font-medium transition-colors">
                                            <i class="fas fa-reply mr-1"></i>Balas
                                        </button>
                                    </div>
                                    
                                    <!-- Reply Form (Hidden by default) -->
                                    <div id="reply-form-{{ $post->id }}" class="mt-4 hidden">
                                        <form method="POST" action="{{ route('admin.forum.post.reply', $post->id) }}" class="space-y-3">
                                            @csrf
                                            <div>
                                                <textarea name="konten" 
                                                          rows="3" 
                                                          placeholder="Tulis balasan Anda..."
                                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all resize-none text-sm"
                                                          required></textarea>
                                            </div>
                                            <div class="flex justify-end space-x-2">
                                                <button type="button" 
                                                        onclick="toggleReplyForm({{ $post->id }})"
                                                        class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm transition-colors">
                                                    Batal
                                                </button>
                                                <button type="submit" 
                                                        class="px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-all">
                                                    <i class="fas fa-paper-plane mr-1"></i>Kirim Balasan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    @endif
                                    
                                    <!-- Replies -->
                                    @if($post->replies->count() > 0)
                                        <div class="mt-4 ml-6 space-y-4">
                                            @foreach($post->replies as $reply)
                                            <div class="flex items-start space-x-3 bg-gray-50 rounded-lg p-4">
                                                <div class="w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                    {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <div class="flex items-center space-x-2">
                                                            <span class="font-medium text-office-dark text-sm">{{ $reply->user->name }}</span>
                                                            <span class="text-xs text-office-gray">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                                                        </div>
                                                        <form method="POST" action="{{ route('admin.forum.post.delete', $reply->id) }}" class="inline" 
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus balasan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <div class="text-office-gray text-sm">
                                                        {!! nl2br(e($reply->konten)) !!}
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-12 text-center">
                        <i class="fas fa-comments text-4xl text-office-gray mb-4"></i>
                        <h4 class="text-lg font-semibold text-office-dark mb-2">Belum ada postingan</h4>
                        <p class="text-office-gray">Topik ini belum memiliki postingan dari pengguna.</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Topic Stats -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-chart-bar mr-2 text-office-blue"></i>Statistik Topik
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Total Postingan</span>
                        <span class="font-medium text-office-dark">{{ $topic->posts->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Balasan</span>
                        <span class="font-medium text-office-dark">{{ $topic->posts->where('parent_id', '!=', null)->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Status</span>
                        <span class="font-medium {{ $topic->status == 'active' ? 'text-green-600' : 'text-red-600' }}">
                            {{ ucfirst($topic->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-office-gray">Kategori</span>
                        <span class="font-medium text-office-dark">{{ $topic->kategori }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Topic Details -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-info-circle mr-2 text-office-blue"></i>Detail Topik
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Dibuat oleh</label>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-office-blue rounded-full flex items-center justify-center text-white text-sm font-bold mr-2">
                                {{ strtoupper(substr($topic->creator->name, 0, 1)) }}
                            </div>
                            <span class="text-office-dark">{{ $topic->creator->name }}</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Tanggal Dibuat</label>
                        <p class="text-office-dark">{{ $topic->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    
                    @if($topic->updated_at != $topic->created_at)
                    <div>
                        <label class="block text-sm font-medium text-office-gray mb-1">Terakhir Diupdate</label>
                        <p class="text-office-dark">{{ $topic->updated_at->format('d F Y, H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
                    <i class="fas fa-tools mr-2 text-office-blue"></i>Aksi Cepat
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.forum.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-list text-office-blue mr-3"></i>
                        <span class="text-office-dark">Semua Topik</span>
                    </a>
                    
                    <a href="{{ route('admin.forum.edit', $topic->id) }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-edit text-office-blue mr-3"></i>
                        <span class="text-office-dark">Edit Topik</span>
                    </a>
                    
                    <a href="{{ route('admin.forum.create') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-plus text-office-blue mr-3"></i>
                        <span class="text-office-dark">Buat Topik Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex justify-center space-x-4 mt-8">
        <a href="{{ route('admin.forum.index') }}" 
           class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Forum
        </a>
        <a href="{{ route('admin.forum.edit', $topic->id) }}" 
           class="px-6 py-3 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
            <i class="fas fa-edit mr-2"></i>Edit Topik
        </a>
    </div>
</div>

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
@endsection
