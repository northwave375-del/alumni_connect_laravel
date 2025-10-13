@extends('layouts.admin')

@section('title', 'Edit Alumni')
@section('page-title', 'Edit Alumni')
@section('page-description', 'Edit data alumni - {{ $alumni->alumniProfile->nama_lengkap ?? $alumni->name }}')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.alumni.update', $alumni->id) }}">
            @csrf
            @method('PUT')
            
            <!-- User Account Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-user-circle mr-2"></i>Informasi Akun
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-office-gray mb-2">Nama Pengguna</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $alumni->name) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-office-gray mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $alumni->email) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="password" class="block text-sm font-medium text-office-gray mb-2">Password (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" id="password" name="password"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Alumni Profile Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-graduation-cap mr-2"></i>Informasi Alumni
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-office-gray mb-2">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $alumni->alumniProfile->nama_lengkap ?? '') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('nama_lengkap') border-red-500 @enderror">
                        @error('nama_lengkap')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="nim" class="block text-sm font-medium text-office-gray mb-2">NIM/NIS</label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim', $alumni->alumniProfile->nim ?? '') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('nim') border-red-500 @enderror">
                        @error('nim')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="jurusan" class="block text-sm font-medium text-office-gray mb-2">Jurusan</label>
                        <select id="jurusan" name="jurusan" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('jurusan') border-red-500 @enderror">
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Komputer dan Jaringan" {{ old('jurusan', $alumni->alumniProfile->jurusan ?? '') == 'Teknik Komputer dan Jaringan' ? 'selected' : '' }}>Teknik Komputer dan Jaringan</option>
                            <option value="Rekayasa Perangkat Lunak" {{ old('jurusan', $alumni->alumniProfile->jurusan ?? '') == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                            <option value="Multimedia" {{ old('jurusan', $alumni->alumniProfile->jurusan ?? '') == 'Multimedia' ? 'selected' : '' }}>Multimedia</option>
                            <option value="Akuntansi" {{ old('jurusan', $alumni->alumniProfile->jurusan ?? '') == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                            <option value="Administrasi Perkantoran" {{ old('jurusan', $alumni->alumniProfile->jurusan ?? '') == 'Administrasi Perkantoran' ? 'selected' : '' }}>Administrasi Perkantoran</option>
                        </select>
                        @error('jurusan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status_alumni" class="block text-sm font-medium text-office-gray mb-2">Status Alumni</label>
                        <select id="status_alumni" name="status_alumni" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('status_alumni') border-red-500 @enderror">
                            <option value="">Pilih Status</option>
                            <option value="bekerja" {{ old('status_alumni', $alumni->alumniProfile->status_alumni ?? '') == 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                            <option value="kuliah" {{ old('status_alumni', $alumni->alumniProfile->status_alumni ?? '') == 'kuliah' ? 'selected' : '' }}>Kuliah</option>
                            <option value="wirausaha" {{ old('status_alumni', $alumni->alumniProfile->status_alumni ?? '') == 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                            <option value="mencari_kerja" {{ old('status_alumni', $alumni->alumniProfile->status_alumni ?? '') == 'mencari_kerja' ? 'selected' : '' }}>Mencari Kerja</option>
                        </select>
                        @error('status_alumni')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status_verifikasi" class="block text-sm font-medium text-office-gray mb-2">Status Verifikasi</label>
                        <select id="status_verifikasi" name="status_verifikasi" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('status_verifikasi') border-red-500 @enderror">
                            <option value="verified" {{ old('status_verifikasi', $alumni->alumniProfile->status_verifikasi ?? '') == 'verified' ? 'selected' : '' }}>Verified</option>
                            <option value="pending" {{ old('status_verifikasi', $alumni->alumniProfile->status_verifikasi ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="rejected" {{ old('status_verifikasi', $alumni->alumniProfile->status_verifikasi ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status_verifikasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="tahun_masuk" class="block text-sm font-medium text-office-gray mb-2">Tahun Masuk</label>
                        <input type="number" id="tahun_masuk" name="tahun_masuk" value="{{ old('tahun_masuk', $alumni->alumniProfile->tahun_masuk ?? '') }}" required
                               min="2000" max="{{ date('Y') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tahun_masuk') border-red-500 @enderror">
                        @error('tahun_masuk')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="tahun_lulus" class="block text-sm font-medium text-office-gray mb-2">Tahun Lulus</label>
                        <input type="number" id="tahun_lulus" name="tahun_lulus" value="{{ old('tahun_lulus', $alumni->alumniProfile->tahun_lulus ?? '') }}" required
                               min="2000" max="{{ date('Y') + 10 }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tahun_lulus') border-red-500 @enderror">
                        @error('tahun_lulus')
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
                        <label for="no_telepon" class="block text-sm font-medium text-office-gray mb-2">No. Telepon</label>
                        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $alumni->alumniProfile->no_telepon ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('no_telepon') border-red-500 @enderror">
                        @error('no_telepon')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-office-gray mb-2">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('alamat') border-red-500 @enderror">{{ old('alamat', $alumni->alumniProfile->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Work Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-briefcase mr-2"></i>Informasi Pekerjaan
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="pekerjaan" class="block text-sm font-medium text-office-gray mb-2">Pekerjaan</label>
                        <input type="text" id="pekerjaan" name="pekerjaan" value="{{ old('pekerjaan', $alumni->alumniProfile->pekerjaan ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('pekerjaan') border-red-500 @enderror">
                        @error('pekerjaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="perusahaan" class="block text-sm font-medium text-office-gray mb-2">Perusahaan</label>
                        <input type="text" id="perusahaan" name="perusahaan" value="{{ old('perusahaan', $alumni->alumniProfile->perusahaan ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('perusahaan') border-red-500 @enderror">
                        @error('perusahaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.alumni.index') }}" 
                   class="px-6 py-2 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                    <i class="fas fa-save mr-2"></i>Update Alumni
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
