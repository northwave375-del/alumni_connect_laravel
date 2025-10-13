@extends('layouts.alumni')

@section('title', 'Profil Alumni')
@section('page-title', 'Profil Saya')
@section('page-description', 'Kelola informasi profil dan data pribadi Anda')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 mb-8 text-white">
        <div class="flex items-center space-x-6">
            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-3xl text-white"></i>
            </div>
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-2">{{ $user->name }}</h2>
                <p class="text-blue-100 mb-2">{{ $user->email }}</p>
                <div class="flex items-center space-x-4">
                    @if($profile && $profile->status_verifikasi == 'verified')
                        <span class="inline-flex items-center bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-2"></i>Terverifikasi
                        </span>
                    @elseif($profile && $profile->status_verifikasi == 'rejected')
                        <span class="inline-flex items-center bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-times-circle mr-2"></i>Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-clock mr-2"></i>Menunggu Verifikasi
                        </span>
                    @endif
                    
                    @if($profile && $profile->status_alumni)
                        <span class="inline-flex items-center bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-briefcase mr-2"></i>{{ ucfirst(str_replace('_', ' ', $profile->status_alumni)) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-user-edit mr-2 text-blue-600"></i>Informasi Profil
                    </h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                        * Wajib diisi
                    </span>
                </div>

                <form action="{{ route('alumni.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-500 @enderror"
                                   required>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-500 @enderror"
                                   required>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Telepon
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $profile->phone ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('phone') border-red-500 @enderror"
                                   placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">
                                Jurusan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="jurusan" 
                                   name="jurusan" 
                                   value="{{ old('jurusan', $profile->jurusan ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('jurusan') border-red-500 @enderror"
                                   placeholder="Contoh: Teknik Komputer dan Jaringan"
                                   required>
                            @error('jurusan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-2">
                                Tahun Lulus <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   id="tahun_lulus" 
                                   name="tahun_lulus" 
                                   value="{{ old('tahun_lulus', $profile->tahun_lulus ?? '') }}"
                                   min="1990" 
                                   max="{{ date('Y') + 1 }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('tahun_lulus') border-red-500 @enderror"
                                   required>
                            @error('tahun_lulus')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status_alumni" class="block text-sm font-medium text-gray-700 mb-2">
                                Status Saat Ini <span class="text-red-500">*</span>
                            </label>
                            <select id="status_alumni" 
                                    name="status_alumni" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('status_alumni') border-red-500 @enderror"
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="bekerja" {{ old('status_alumni', $profile->status_alumni ?? '') == 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                                <option value="kuliah" {{ old('status_alumni', $profile->status_alumni ?? '') == 'kuliah' ? 'selected' : '' }}>Kuliah</option>
                                <option value="wirausaha" {{ old('status_alumni', $profile->status_alumni ?? '') == 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                                <option value="mencari_kerja" {{ old('status_alumni', $profile->status_alumni ?? '') == 'mencari_kerja' ? 'selected' : '' }}>Mencari Kerja</option>
                            </select>
                            @error('status_alumni')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>
                        <textarea id="alamat" 
                                  name="alamat" 
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('alamat') border-red-500 @enderror"
                                  placeholder="Masukkan alamat lengkap Anda">{{ old('alamat', $profile->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Work Information -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">
                            <i class="fas fa-briefcase mr-2 text-green-600"></i>Informasi Pekerjaan
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="pekerjaan_saat_ini" class="block text-sm font-medium text-gray-700 mb-2">
                                    Pekerjaan Saat Ini
                                </label>
                                <input type="text" 
                                       id="pekerjaan_saat_ini" 
                                       name="pekerjaan_saat_ini" 
                                       value="{{ old('pekerjaan_saat_ini', $profile->pekerjaan_saat_ini ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('pekerjaan_saat_ini') border-red-500 @enderror"
                                       placeholder="Contoh: Software Developer">
                                @error('pekerjaan_saat_ini')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="perusahaan" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Perusahaan
                                </label>
                                <input type="text" 
                                       id="perusahaan" 
                                       name="perusahaan" 
                                       value="{{ old('perusahaan', $profile->perusahaan ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('perusahaan') border-red-500 @enderror"
                                       placeholder="Contoh: PT. Teknologi Indonesia">
                                @error('perusahaan')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">
                            <i class="fas fa-share-alt mr-2 text-purple-600"></i>Media Sosial
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="linkedin" class="block text-sm font-medium text-gray-700 mb-2">
                                    LinkedIn URL
                                </label>
                                <input type="url" 
                                       id="linkedin" 
                                       name="linkedin" 
                                       value="{{ old('linkedin', $profile->linkedin ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('linkedin') border-red-500 @enderror"
                                       placeholder="https://linkedin.com/in/username">
                                @error('linkedin')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">
                                    Instagram Username
                                </label>
                                <input type="text" 
                                       id="instagram" 
                                       name="instagram" 
                                       value="{{ old('instagram', $profile->instagram ?? '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('instagram') border-red-500 @enderror"
                                       placeholder="@username">
                                @error('instagram')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-1"></i>
                            Profil akan direview oleh admin setelah disimpan
                        </div>
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Completion -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-chart-pie mr-2 text-blue-600"></i>Kelengkapan Profil
                </h3>
                
                @php
                    $completionFields = [
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $profile->phone ?? null,
                        'jurusan' => $profile->jurusan ?? null,
                        'tahun_lulus' => $profile->tahun_lulus ?? null,
                        'status_alumni' => $profile->status_alumni ?? null,
                        'alamat' => $profile->alamat ?? null,
                        'pekerjaan_saat_ini' => $profile->pekerjaan_saat_ini ?? null,
                    ];
                    $filledFields = count(array_filter($completionFields));
                    $totalFields = count($completionFields);
                    $completionPercentage = round(($filledFields / $totalFields) * 100);
                @endphp
                
                <div class="mb-4">
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                        <span>Progress</span>
                        <span class="font-medium">{{ $completionPercentage }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                             style="width: {{ $completionPercentage }}%"></div>
                    </div>
                </div>
                
                <div class="space-y-2 text-sm">
                    @if($completionPercentage == 100)
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            Profil lengkap!
                        </div>
                    @else
                        <div class="flex items-center text-yellow-600">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ $totalFields - $filledFields }} field belum diisi
                        </div>
                    @endif
                </div>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-lock mr-2 text-red-600"></i>Ubah Password
                </h3>
                
                <form action="{{ route('alumni.change-password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Saat Ini
                        </label>
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('current_password') border-red-500 @enderror"
                               required>
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Baru
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('password') border-red-500 @enderror"
                               required>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors"
                               required>
                    </div>
                    
                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-key mr-2"></i>
                        Ubah Password
                    </button>
                </form>
            </div>

            <!-- Verification Status -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-shield-alt mr-2 text-green-600"></i>Status Verifikasi
                </h3>
                
                @if($profile && $profile->status_verifikasi == 'verified')
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <div>
                                <p class="text-green-800 font-medium">Terverifikasi</p>
                                <p class="text-green-700 text-sm">Profil Anda telah diverifikasi oleh admin</p>
                            </div>
                        </div>
                    </div>
                @elseif($profile && $profile->status_verifikasi == 'rejected')
                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-times-circle text-red-600 mr-3"></i>
                            <div>
                                <p class="text-red-800 font-medium">Ditolak</p>
                                <p class="text-red-700 text-sm">Profil Anda ditolak. Silakan perbaiki data dan submit ulang</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-600 mr-3"></i>
                            <div>
                                <p class="text-yellow-800 font-medium">Menunggu Verifikasi</p>
                                <p class="text-yellow-700 text-sm">Profil Anda sedang direview oleh admin</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-format phone number
    document.getElementById('phone').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.startsWith('0')) {
            e.target.value = value;
        } else if (value.startsWith('62')) {
            e.target.value = '0' + value.substring(2);
        }
    });

    // Instagram username formatting
    document.getElementById('instagram').addEventListener('input', function(e) {
        let value = e.target.value;
        if (value && !value.startsWith('@')) {
            e.target.value = '@' + value;
        }
    });

    // Form validation feedback
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = ['name', 'email', 'jurusan', 'tahun_lulus', 'status_alumni'];
        let isValid = true;
        
        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            if (!input.value.trim()) {
                input.classList.add('border-red-500');
                isValid = false;
            } else {
                input.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi');
        }
    });
</script>
@endpush
