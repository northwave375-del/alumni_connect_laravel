@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('page-title', 'Edit Foto Galeri')
@section('page-description', 'Edit foto - ' . $galeri->judul)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.galeri.update', $galeri->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-info-circle mr-2"></i>Informasi Foto
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="judul" class="block text-sm font-medium text-office-gray mb-2">Judul Foto <span class="text-red-500">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('judul') border-red-500 @enderror"
                               placeholder="Contoh: Wisuda Angkatan 2024">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-office-gray mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select id="kategori" name="kategori" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('kategori') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            <option value="Wisuda" {{ old('kategori', $galeri->kategori) == 'Wisuda' ? 'selected' : '' }}>Wisuda</option>
                            <option value="Kegiatan Sekolah" {{ old('kategori', $galeri->kategori) == 'Kegiatan Sekolah' ? 'selected' : '' }}>Kegiatan Sekolah</option>
                            <option value="Alumni Gathering" {{ old('kategori', $galeri->kategori) == 'Alumni Gathering' ? 'selected' : '' }}>Alumni Gathering</option>
                            <option value="Lomba" {{ old('kategori', $galeri->kategori) == 'Lomba' ? 'selected' : '' }}>Lomba</option>
                            <option value="Prakerin" {{ old('kategori', $galeri->kategori) == 'Prakerin' ? 'selected' : '' }}>Prakerin</option>
                            <option value="Ekstrakurikuler" {{ old('kategori', $galeri->kategori) == 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                            <option value="Lainnya" {{ old('kategori', $galeri->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-office-gray mb-2">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('deskripsi') border-red-500 @enderror"
                                  placeholder="Jelaskan tentang foto ini...">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Current Image -->
            @if($galeri->gambar)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-image mr-2"></i>Gambar Saat Ini
                </h3>
                <div class="flex justify-center">
                    <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" 
                         class="max-h-64 rounded-lg shadow-md">
                </div>
            </div>
            @endif
            
            <!-- Image Upload -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-upload mr-2"></i>{{ $galeri->gambar ? 'Ganti Gambar (Opsional)' : 'Upload Gambar' }}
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
                                    @if($galeri->gambar)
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
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.galeri.index') }}" 
                   class="px-6 py-2 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                    <i class="fas fa-save mr-2"></i>Update Foto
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
</script>
@endsection
