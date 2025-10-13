@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')
@section('page-description', 'Edit berita - ' . $berita->judul)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.berita.update', $berita->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-info-circle mr-2"></i>Informasi Berita
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="judul" class="block text-sm font-medium text-office-gray mb-2">Judul Berita <span class="text-red-500">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('judul') border-red-500 @enderror"
                               placeholder="Contoh: Wisuda Angkatan 2024 SMK Bina Sriwijaya">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-office-gray mb-2">Status <span class="text-red-500">*</span></label>
                        <select id="status" name="status" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('status') border-red-500 @enderror">
                            <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $berita->status) == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="konten" class="block text-sm font-medium text-office-gray mb-2">Konten Berita <span class="text-red-500">*</span></label>
                        <textarea id="konten" name="konten" rows="12" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('konten') border-red-500 @enderror"
                                  placeholder="Tulis konten berita di sini...">{{ old('konten', $berita->konten) }}</textarea>
                        @error('konten')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Current Image -->
            @if($berita->gambar)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-image mr-2"></i>Gambar Saat Ini
                </h3>
                <div class="flex justify-center">
                    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" 
                         class="max-h-64 rounded-lg shadow-md">
                </div>
            </div>
            @endif
            
            <!-- Image Upload -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-upload mr-2"></i>{{ $berita->gambar ? 'Ganti Gambar (Opsional)' : 'Upload Gambar' }}
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-office-gray mb-2">Pilih Gambar Baru</label>
                        <div class="relative">
                            <input type="file" id="gambar" name="gambar" accept="image/*"
                                   class="hidden" onchange="previewImage(this)">
                            <div id="upload-area" class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-office-blue transition-colors cursor-pointer"
                                 onclick="document.getElementById('gambar').click()">
                                <div id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-office-gray mb-4"></i>
                                    <p class="text-office-gray mb-2">Klik untuk memilih gambar baru</p>
                                    <p class="text-sm text-office-gray">Atau drag & drop gambar di sini</p>
                                    <p class="text-xs text-office-gray mt-2">Format: JPG, PNG, GIF (Max: 2MB)</p>
                                    @if($berita->gambar)
                                        <p class="text-xs text-orange-600 mt-2">Kosongkan jika tidak ingin mengganti gambar</p>
                                    @endif
                                </div>
                                <div id="image-preview" class="hidden">
                                    <img id="preview-img" src="" alt="Preview" class="max-h-64 mx-auto rounded-lg shadow-md">
                                    <p class="text-office-gray mt-2">Klik untuk mengganti gambar</p>
                                </div>
                            </div>
                        </div>
                        @error('gambar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Article Stats -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-chart-bar mr-2"></i>Statistik Artikel
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $berita->penulis->name }}</div>
                        <div class="text-sm text-blue-800">Penulis</div>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $berita->created_at->format('d M Y') }}</div>
                        <div class="text-sm text-green-800">Dibuat</div>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $berita->updated_at->format('d M Y') }}</div>
                        <div class="text-sm text-purple-800">Update Terakhir</div>
                    </div>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-orange-600">{{ str_word_count(strip_tags($berita->konten)) }}</div>
                        <div class="text-sm text-orange-800">Jumlah Kata</div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.berita.index') }}" 
                   class="px-6 py-2 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                    Batal
                </a>
                <a href="{{ route('admin.berita.show', $berita->id) }}" 
                   class="px-6 py-2 border border-blue-300 text-blue-600 rounded-lg hover:bg-blue-50 font-medium transition-all">
                    <i class="fas fa-eye mr-2"></i>Lihat Detail
                </a>
                <button type="submit" name="action" value="draft"
                        class="px-6 py-2 border border-yellow-300 text-yellow-700 rounded-lg hover:bg-yellow-50 font-medium transition-all">
                    <i class="fas fa-save mr-2"></i>Simpan Draft
                </button>
                <button type="submit" name="action" value="publish"
                        class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                    <i class="fas fa-paper-plane mr-2"></i>Update & Publish
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('upload-placeholder').classList.add('hidden');
            document.getElementById('image-preview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}

// Drag and drop functionality
const uploadArea = document.getElementById('upload-area');

uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    uploadArea.classList.add('border-office-blue', 'bg-blue-50');
});

uploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    uploadArea.classList.remove('border-office-blue', 'bg-blue-50');
});

uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    uploadArea.classList.remove('border-office-blue', 'bg-blue-50');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('gambar').files = files;
        previewImage(document.getElementById('gambar'));
    }
});

// Handle form submission based on button clicked
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const statusSelect = document.getElementById('status');
    
    form.addEventListener('submit', function(e) {
        const submitter = e.submitter;
        if (submitter && submitter.name === 'action') {
            if (submitter.value === 'draft') {
                statusSelect.value = 'draft';
            } else if (submitter.value === 'publish') {
                statusSelect.value = 'published';
            }
        }
    });
});
</script>
@endsection
