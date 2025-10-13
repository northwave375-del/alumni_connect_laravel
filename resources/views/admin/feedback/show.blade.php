@extends('layouts.admin')

@section('title', 'Detail Feedback')
@section('page-title', 'Detail Feedback')
@section('page-description', 'Detail feedback dari ' . $feedback->nama)

@section('header-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.feedback.index') }}" 
       class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    @if($feedback->status !== 'replied')
    <button onclick="openReplyModal()" 
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition-all shadow-md hover:shadow-lg">
        <i class="fas fa-reply mr-2"></i>Balas
    </button>
    @endif
    <form method="POST" action="{{ route('admin.feedback.destroy', $feedback->id) }}" class="inline" 
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus feedback ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-trash mr-2"></i>Hapus
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Feedback Header -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 mb-8">
        <div class="flex items-start justify-between mb-6">
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-4">
                    <h2 class="text-2xl font-bold text-office-dark">{{ $feedback->subjek }}</h2>
                    @if($feedback->status == 'unread')
                        <span class="px-3 py-1 bg-orange-100 text-orange-800 text-sm font-medium rounded-full">
                            Belum Dibaca
                        </span>
                    @elseif($feedback->status == 'read')
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            Sudah Dibaca
                        </span>
                    @else
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                            Sudah Dibalas
                        </span>
                    @endif
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-office-gray">
                    <div>
                        <strong>Dari:</strong> {{ $feedback->nama }}
                    </div>
                    <div>
                        <strong>Email:</strong> {{ $feedback->email }}
                    </div>
                    <div>
                        <strong>Tanggal:</strong> {{ $feedback->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Feedback Content -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 mb-8">
        <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-3">
            <i class="fas fa-comment mr-2 text-office-blue"></i>Pesan Feedback
        </h3>
        <div class="prose max-w-none text-office-gray leading-relaxed">
            {!! nl2br(e($feedback->pesan)) !!}
        </div>
    </div>
    
    <!-- Admin Reply -->
    @if($feedback->admin_reply)
    <div class="bg-green-50 border border-green-200 rounded-xl shadow-lg p-8">
        <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-green-200 pb-3">
            <i class="fas fa-reply mr-2 text-green-600"></i>Balasan Admin
        </h3>
        <div class="prose max-w-none text-office-gray leading-relaxed mb-4">
            {!! nl2br(e($feedback->admin_reply)) !!}
        </div>
        <div class="text-sm text-office-gray">
            <strong>Dibalas oleh:</strong> {{ $feedback->repliedBy->name ?? 'Admin' }} • 
            <strong>Tanggal:</strong> {{ $feedback->replied_at->format('d M Y H:i') }}
        </div>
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
            </div>
            
            <form method="POST" action="{{ route('admin.feedback.update', $feedback->id) }}" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-office-gray mb-2">Balasan Anda</label>
                    <textarea name="admin_reply" rows="8" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-transparent resize-none"
                              placeholder="Tulis balasan Anda untuk {{ $feedback->nama }}..." required></textarea>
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
function openReplyModal() {
    document.getElementById('replyModal').classList.remove('hidden');
}

function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('replyModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReplyModal();
    }
});
</script>
@endsection
