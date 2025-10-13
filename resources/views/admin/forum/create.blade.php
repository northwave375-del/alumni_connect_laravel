@extends('layouts.admin')

@section('title', 'Buat Topik Forum')
@section('page-title', 'Buat Topik Forum')
@section('page-description', 'Buat topik diskusi baru untuk forum alumni')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.forum.store') }}">
            @csrf
            
            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-info-circle mr-2"></i>Informasi Topik
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="judul" class="block text-sm font-medium text-office-gray mb-2">Judul Topik <span class="text-red-500">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('judul') border-red-500 @enderror"
                               placeholder="Contoh: Diskusi Lowongan Kerja Terbaru">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kategori" class="block text-sm font-medium text-office-gray mb-2">Kategori <span class="text-red-500">*</span></label>
                            <select id="kategori" name="kategori" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('kategori') border-red-500 @enderror">
                                <option value="">Pilih Kategori</option>
                                <option value="Lowongan Kerja" {{ old('kategori') == 'Lowongan Kerja' ? 'selected' : '' }}>Lowongan Kerja</option>
                                <option value="Alumni Gathering" {{ old('kategori') == 'Alumni Gathering' ? 'selected' : '' }}>Alumni Gathering</option>
                                <option value="Sharing Pengalaman" {{ old('kategori') == 'Sharing Pengalaman' ? 'selected' : '' }}>Sharing Pengalaman</option>
                                <option value="Tips Karir" {{ old('kategori') == 'Tips Karir' ? 'selected' : '' }}>Tips Karir</option>
                                <option value="Networking" {{ old('kategori') == 'Networking' ? 'selected' : '' }}>Networking</option>
                                <option value="Umum" {{ old('kategori') == 'Umum' ? 'selected' : '' }}>Umum</option>
                                <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('kategori')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="status" class="block text-sm font-medium text-office-gray mb-2">Status <span class="text-red-500">*</span></label>
                            <select id="status" name="status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('status') border-red-500 @enderror">
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-office-gray mb-2">Deskripsi Topik <span class="text-red-500">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="6" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('deskripsi') border-red-500 @enderror"
                                  placeholder="Jelaskan topik diskusi yang ingin Anda buat...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Guidelines -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-lightbulb mr-2"></i>Panduan Membuat Topik
                </h3>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <ul class="text-sm text-blue-800 space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                            <span>Gunakan judul yang jelas dan deskriptif</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                            <span>Pilih kategori yang sesuai dengan topik diskusi</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                            <span>Berikan deskripsi yang lengkap dan mudah dipahami</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mr-2 mt-0.5 text-blue-600"></i>
                            <span>Pastikan topik bermanfaat untuk komunitas alumni</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.forum.index') }}" 
                   class="px-6 py-2 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                    <i class="fas fa-plus mr-2"></i>Buat Topik
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
