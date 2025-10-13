@extends('layouts.admin')

@section('title', 'Edit Lowongan Kerja')
@section('page-title', 'Edit Lowongan Kerja')
@section('page-description', 'Edit lowongan kerja - ' . $lowongan->judul)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.lowongan.update', $lowongan->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-briefcase mr-2"></i>Informasi Dasar
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="judul" class="block text-sm font-medium text-office-gray mb-2">Judul Lowongan <span class="text-red-500">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $lowongan->judul) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('judul') border-red-500 @enderror"
                               placeholder="Contoh: Software Developer">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="perusahaan" class="block text-sm font-medium text-office-gray mb-2">Nama Perusahaan <span class="text-red-500">*</span></label>
                        <input type="text" id="perusahaan" name="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('perusahaan') border-red-500 @enderror"
                               placeholder="PT. Contoh Perusahaan">
                        @error('perusahaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="lokasi" class="block text-sm font-medium text-office-gray mb-2">Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $lowongan->lokasi) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('lokasi') border-red-500 @enderror"
                               placeholder="Jakarta, Indonesia">
                        @error('lokasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="tipe_pekerjaan" class="block text-sm font-medium text-office-gray mb-2">Tipe Pekerjaan <span class="text-red-500">*</span></label>
                        <select id="tipe_pekerjaan" name="tipe_pekerjaan" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tipe_pekerjaan') border-red-500 @enderror">
                            <option value="">Pilih Tipe Pekerjaan</option>
                            <option value="full-time" {{ old('tipe_pekerjaan', $lowongan->tipe_pekerjaan) == 'full-time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part-time" {{ old('tipe_pekerjaan', $lowongan->tipe_pekerjaan) == 'part-time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ old('tipe_pekerjaan', $lowongan->tipe_pekerjaan) == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="internship" {{ old('tipe_pekerjaan', $lowongan->tipe_pekerjaan) == 'internship' ? 'selected' : '' }}>Internship</option>
                        </select>
                        @error('tipe_pekerjaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-office-gray mb-2">Status <span class="text-red-500">*</span></label>
                        <select id="status" name="status" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('status') border-red-500 @enderror">
                            <option value="active" {{ old('status', $lowongan->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="closed" {{ old('status', $lowongan->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Salary Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-money-bill-wave mr-2"></i>Informasi Gaji (Opsional)
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="gaji_min" class="block text-sm font-medium text-office-gray mb-2">Gaji Minimum (Rp)</label>
                        <input type="number" id="gaji_min" name="gaji_min" value="{{ old('gaji_min', $lowongan->gaji_min) }}" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('gaji_min') border-red-500 @enderror"
                               placeholder="3000000">
                        @error('gaji_min')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="gaji_max" class="block text-sm font-medium text-office-gray mb-2">Gaji Maximum (Rp)</label>
                        <input type="number" id="gaji_max" name="gaji_max" value="{{ old('gaji_max', $lowongan->gaji_max) }}" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('gaji_max') border-red-500 @enderror"
                               placeholder="5000000">
                        @error('gaji_max')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Job Description -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-file-alt mr-2"></i>Deskripsi Pekerjaan
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-office-gray mb-2">Deskripsi Pekerjaan <span class="text-red-500">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('deskripsi') border-red-500 @enderror"
                                  placeholder="Jelaskan tugas dan tanggung jawab pekerjaan...">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="requirements" class="block text-sm font-medium text-office-gray mb-2">Persyaratan <span class="text-red-500">*</span></label>
                        <textarea id="requirements" name="requirements" rows="5" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('requirements') border-red-500 @enderror"
                                  placeholder="Jelaskan persyaratan yang dibutuhkan...">{{ old('requirements', $lowongan->requirements) }}</textarea>
                        @error('requirements')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-address-book mr-2"></i>Informasi Kontak
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-office-gray mb-2">Email Kontak <span class="text-red-500">*</span></label>
                        <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $lowongan->contact_email) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('contact_email') border-red-500 @enderror"
                               placeholder="hr@perusahaan.com">
                        @error('contact_email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-office-gray mb-2">No. Telepon</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $lowongan->contact_phone) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('contact_phone') border-red-500 @enderror"
                               placeholder="08123456789">
                        @error('contact_phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="deadline" class="block text-sm font-medium text-office-gray mb-2">Deadline Lamaran <span class="text-red-500">*</span></label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $lowongan->deadline ? $lowongan->deadline->format('Y-m-d') : '') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('deadline') border-red-500 @enderror">
                        @error('deadline')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Current Image -->
            @if($lowongan->gambar)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-image mr-2"></i>Gambar Saat Ini
                </h3>
                <div class="flex justify-center">
                    <img src="{{ asset('storage/' . $lowongan->gambar) }}" alt="{{ $lowongan->judul }}" 
                         class="max-h-64 rounded-lg shadow-md">
                </div>
            </div>
            @endif
            
            <!-- Image Upload -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-upload mr-2"></i>{{ $lowongan->gambar ? 'Ganti Gambar (Opsional)' : 'Upload Gambar' }}
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-office-gray mb-2">Pilih Gambar</label>
                        <div class="relative">
                            <input type="file" id="gambar" name="gambar" accept="image/*"
                                   class="hidden" onchange="previewImage(this)">
                            <div id="upload-area" class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-office-blue transition-colors cursor-pointer"
                                 onclick="document.getElementById('gambar').click()">
                                <div id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-office-gray mb-4"></i>
                                    <p class="text-office-gray mb-2">Klik untuk memilih gambar</p>
                                    <p class="text-sm text-office-gray">Atau drag & drop gambar di sini</p>
                                    <p class="text-xs text-office-gray mt-2">Format: JPG, PNG, GIF (Max: 2MB)</p>
                                    @if($lowongan->gambar)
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
                <a href="{{ route('admin.lowongan.index') }}" 
                   class="px-6 py-2 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                    <i class="fas fa-save mr-2"></i>Update Lowongan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    const file = input.files[0];
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            uploadPlaceholder.classList.add('hidden');
            imagePreview.classList.remove('hidden');
        };
        
        reader.readAsDataURL(file);
    } else {
        uploadPlaceholder.classList.remove('hidden');
        imagePreview.classList.add('hidden');
        previewImg.src = '';
    }
}

// Drag and drop functionality
const uploadArea = document.getElementById('upload-area');
const fileInput = document.getElementById('gambar');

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
        fileInput.files = files;
        previewImage(fileInput);
    }
});
</script>
@endsection
