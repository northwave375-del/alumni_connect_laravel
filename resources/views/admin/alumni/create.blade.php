@extends('layouts.admin')

@section('title', 'Tambah Alumni')
@section('page-title', 'Tambah Alumni')
@section('page-description', 'Tambah data alumni baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.alumni.store') }}">
            @csrf
            
            <!-- User Account Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-user-circle mr-2"></i>Informasi Akun
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-office-gray mb-2">Nama Pengguna</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-office-gray mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="password" class="block text-sm font-medium text-office-gray mb-2">Password</label>
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Account Verification Status -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-shield-check mr-2"></i>Status Verifikasi Akun
                </h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="verification_status" class="block text-sm font-medium text-office-gray mb-2">Status Verifikasi <span class="text-red-500">*</span></label>
                        <select id="verification_status" name="verification_status" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('verification_status') border-red-500 @enderror">
                            <option value="">Pilih Status Verifikasi</option>
                            <option value="pending" {{ old('verification_status', 'pending') == 'pending' ? 'selected' : '' }}>
                                <i class="fas fa-clock"></i> Pending - Menunggu Verifikasi
                            </option>
                            <option value="verified" {{ old('verification_status') == 'verified' ? 'selected' : '' }}>
                                <i class="fas fa-check-circle"></i> Verified - Terverifikasi
                            </option>
                            <option value="rejected" {{ old('verification_status') == 'rejected' ? 'selected' : '' }}>
                                <i class="fas fa-times-circle"></i> Rejected - Ditolak
                            </option>
                        </select>
                        @error('verification_status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <div class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-2"></i>
                                <div class="text-sm text-blue-700">
                                    <p class="font-medium mb-1">Informasi Status Verifikasi:</p>
                                    <ul class="list-disc list-inside space-y-1 text-xs">
                                        <li><strong>Pending:</strong> Alumni belum dapat login, menunggu verifikasi admin</li>
                                        <li><strong>Verified:</strong> Alumni dapat login dan menggunakan sistem</li>
                                        <li><strong>Rejected:</strong> Alumni tidak dapat login, akun ditolak</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="rejection_reason_container" style="display: none;">
                        <label for="rejection_reason" class="block text-sm font-medium text-office-gray mb-2">Alasan Penolakan</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('rejection_reason') border-red-500 @enderror"
                                  placeholder="Masukkan alasan penolakan verifikasi...">{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Alasan ini akan dikirimkan ke email alumni jika status ditolak
                        </p>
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
                        <label for="nama_lengkap" class="block text-sm font-medium text-office-gray mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('nama_lengkap') border-red-500 @enderror"
                               placeholder="Masukkan nama lengkap">
                        @error('nama_lengkap')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="nim" class="block text-sm font-medium text-office-gray mb-2">NIM/NIS <span class="text-red-500">*</span></label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('nim') border-red-500 @enderror"
                               placeholder="Masukkan NIM/NIS">
                        @error('nim')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="jurusan" class="block text-sm font-medium text-office-gray mb-2">Jurusan <span class="text-red-500">*</span></label>
                        <select id="jurusan" name="jurusan" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('jurusan') border-red-500 @enderror">
                            <option value="">Pilih Jurusan</option>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->nama_jurusan }}" {{ old('jurusan') == $jurusan->nama_jurusan ? 'selected' : '' }}>
                                    {{ $jurusan->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('jurusan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-office-gray mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Data jurusan dapat dikelola di menu <a href="{{ route('admin.jurusan.index') }}" class="text-office-blue hover:underline">Manajemen Data > Data Jurusan</a>
                        </p>
                    </div>
                    
                    <div>
                        <label for="tahun_masuk" class="block text-sm font-medium text-office-gray mb-2">Tahun Masuk <span class="text-red-500">*</span></label>
                        <input type="number" id="tahun_masuk" name="tahun_masuk" value="{{ old('tahun_masuk') }}" required
                               min="2000" max="{{ date('Y') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tahun_masuk') border-red-500 @enderror"
                               placeholder="Contoh: 2020">
                        @error('tahun_masuk')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="tahun_lulus" class="block text-sm font-medium text-office-gray mb-2">Tahun Lulus <span class="text-red-500">*</span></label>
                        <input type="number" id="tahun_lulus" name="tahun_lulus" value="{{ old('tahun_lulus') }}" required
                               min="2000" max="{{ date('Y') + 10 }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tahun_lulus') border-red-500 @enderror"
                               placeholder="Contoh: 2023">
                        @error('tahun_lulus')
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
                        <input type="text" id="pekerjaan" name="pekerjaan" value="{{ old('pekerjaan') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('pekerjaan') border-red-500 @enderror"
                               placeholder="Contoh: Software Developer">
                        @error('pekerjaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="perusahaan" class="block text-sm font-medium text-office-gray mb-2">Perusahaan</label>
                        <input type="text" id="perusahaan" name="perusahaan" value="{{ old('perusahaan') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('perusahaan') border-red-500 @enderror"
                               placeholder="Contoh: PT. Teknologi Indonesia">
                        @error('perusahaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status_alumni" class="block text-sm font-medium text-office-gray mb-2">Status Alumni <span class="text-red-500">*</span></label>
                        <select id="status_alumni" name="status_alumni" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('status_alumni') border-red-500 @enderror">
                            <option value="">Pilih Status</option>
                            <option value="bekerja" {{ old('status_alumni') == 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                            <option value="kuliah" {{ old('status_alumni') == 'kuliah' ? 'selected' : '' }}>Kuliah</option>
                            <option value="wirausaha" {{ old('status_alumni') == 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                            <option value="mencari_kerja" {{ old('status_alumni') == 'mencari_kerja' ? 'selected' : '' }}>Mencari Kerja</option>
                        </select>
                        @error('status_alumni')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="gaji" class="block text-sm font-medium text-office-gray mb-2">Gaji (Opsional)</label>
                        <input type="number" id="gaji" name="gaji" value="{{ old('gaji') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('gaji') border-red-500 @enderror"
                               placeholder="Contoh: 5000000">
                        @error('gaji')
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
                        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('no_telepon') border-red-500 @enderror"
                               placeholder="Contoh: 08123456789">
                        @error('no_telepon')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email_alumni" class="block text-sm font-medium text-office-gray mb-2">Email Alumni</label>
                        <input type="email" id="email_alumni" name="email_alumni" value="{{ old('email_alumni') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('email_alumni') border-red-500 @enderror"
                               placeholder="Contoh: alumni@email.com">
                        @error('email_alumni')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-office-gray mb-2">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('alamat') border-red-500 @enderror"
                                  placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Additional Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-office-dark mb-4 border-b border-gray-200 pb-2">
                    <i class="fas fa-info-circle mr-2"></i>Informasi Tambahan
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-office-gray mb-2">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tempat_lahir') border-red-500 @enderror"
                               placeholder="Contoh: Palembang">
                        @error('tempat_lahir')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-office-gray mb-2">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('tanggal_lahir') border-red-500 @enderror">
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-office-gray mb-2">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('jenis_kelamin') border-red-500 @enderror">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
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
                    <i class="fas fa-save mr-2"></i>Simpan Alumni
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const verificationStatusSelect = document.getElementById('verification_status');
    const rejectionReasonContainer = document.getElementById('rejection_reason_container');
    const rejectionReasonTextarea = document.getElementById('rejection_reason');
    
    function toggleRejectionReason() {
        if (verificationStatusSelect.value === 'rejected') {
            rejectionReasonContainer.style.display = 'block';
            rejectionReasonTextarea.required = true;
        } else {
            rejectionReasonContainer.style.display = 'none';
            rejectionReasonTextarea.required = false;
            rejectionReasonTextarea.value = '';
        }
    }
    
    // Initial check
    toggleRejectionReason();
    
    // Listen for changes
    verificationStatusSelect.addEventListener('change', toggleRejectionReason);
    
    // Add visual indicators to select options
    const selectOptions = verificationStatusSelect.querySelectorAll('option');
    selectOptions.forEach(option => {
        if (option.value === 'pending') {
            option.style.color = '#f59e0b';
        } else if (option.value === 'verified') {
            option.style.color = '#10b981';
        } else if (option.value === 'rejected') {
            option.style.color = '#ef4444';
        }
    });
});
</script>
@endpush

@endsection
