@extends('layouts.admin')

@section('title', 'Feedback')
@section('page-title', 'Feedback')
@section('page-description', 'Kelola feedback dan saran dari alumni')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Total Feedback</p>
                <p class="text-3xl font-bold text-office-dark">{{ $feedback->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-comment-dots text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Belum Dibaca</p>
                <p class="text-3xl font-bold text-office-dark">{{ $feedback->where('status', 'unread')->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-envelope text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Sudah Dibaca</p>
                <p class="text-3xl font-bold text-office-dark">{{ $feedback->where('status', 'read')->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-envelope-open text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Feedback List -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-office-dark">Daftar Feedback</h3>
    </div>
    
    @if($feedback->count() > 0)
        <div class="divide-y divide-gray-200">
            @foreach($feedback as $item)
            <div class="p-6 hover:bg-gray-50 transition-colors {{ $item->status == 'unread' ? 'bg-blue-50' : '' }}">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h4 class="font-semibold text-office-dark">{{ $item->subjek }}</h4>
                            @if($item->status == 'unread')
                                <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">
                                    Belum Dibaca
                                </span>
                            @else
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    Sudah Dibaca
                                </span>
                            @endif
                        </div>
                        
                        <div class="mb-3">
                            <p class="text-sm text-office-gray mb-1">
                                <strong>Dari:</strong> {{ $item->nama }} ({{ $item->email }})
                            </p>
                            <p class="text-sm text-office-gray line-clamp-2">{{ $item->pesan }}</p>
                        </div>
                        
                        <div class="flex items-center space-x-4 text-xs text-office-gray">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-1"></i>
                                <span>{{ $item->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-1"></i>
                                <span>{{ $item->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2 ml-4">
                        <a href="{{ route('admin.feedback.show', $item->id) }}" 
                           class="px-3 py-1 text-blue-600 border border-blue-600 rounded hover:bg-blue-50 text-sm font-medium transition-all">
                            <i class="fas fa-eye mr-1"></i>Baca
                        </a>
                        <button onclick="openReplyModal({{ $item->id }}, '{{ $item->nama }}')" 
                                class="px-3 py-1 text-green-600 border border-green-600 rounded hover:bg-green-50 text-sm font-medium transition-all">
                            <i class="fas fa-reply mr-1"></i>Balas
                        </button>
                        <form method="POST" action="{{ route('admin.feedback.destroy', $item->id) }}" class="inline" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus feedback ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-3 py-1 text-red-600 border border-red-600 rounded hover:bg-red-50 text-sm font-medium transition-all">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center">
            <i class="fas fa-comment-dots text-6xl text-office-gray mb-4"></i>
            <h3 class="text-xl font-semibold text-office-dark mb-2">Belum ada feedback</h3>
            <p class="text-office-gray">Feedback dari alumni akan ditampilkan di sini.</p>
        </div>
    @endif
</div>

<!-- Reply Modal -->
<div id="replyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-office-dark">Balas Feedback</h3>
                    <button onclick="closeReplyModal()" class="text-office-gray hover:text-office-dark">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <p class="text-sm text-office-gray mt-2">Balas feedback dari <span id="feedbackSender"></span></p>
            </div>
            
            <form id="replyForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-office-gray mb-2">Balasan Anda</label>
                    <textarea name="admin_reply" rows="8" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-transparent resize-none"
                              placeholder="Tulis balasan Anda..." required></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeReplyModal()" 
                            class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openReplyModal(feedbackId, senderName) {
    document.getElementById('feedbackSender').textContent = senderName;
    document.getElementById('replyForm').action = `/admin/feedback/${feedbackId}`;
    document.getElementById('replyModal').classList.remove('hidden');
}

function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
    document.querySelector('textarea[name="admin_reply"]').value = '';
}

// Close modal when clicking outside
document.getElementById('replyModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReplyModal();
    }
});
</script>
@endsection
