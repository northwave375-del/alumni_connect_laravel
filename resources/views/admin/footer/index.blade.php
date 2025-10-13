@extends('layouts.admin')

@section('title', 'Pengaturan Footer')
@section('page-title', 'Pengaturan Footer')
@section('page-description', 'Kelola informasi footer pada halaman beranda website')

@section('content')
<div class="space-y-6">
    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Footer Settings Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Pengaturan Footer Homepage</h3>
                    <p class="text-sm text-gray-500 mt-1">Kelola informasi yang ditampilkan di footer halaman beranda</p>
                </div>
                <div class="flex items-center text-sm text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
                    <i class="fas fa-globe mr-2"></i>
                    Website Settings
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.footer.update') }}" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column - Basic Information -->
                <div class="space-y-6">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h4>
                        
                        <!-- School Name -->
                        <div class="mb-6">
                            <label for="school_name" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-school mr-2 text-blue-600"></i>Nama Sekolah
                            </label>
                            <input type="text" 
                                   id="school_name" 
                                   name="school_name" 
                                   value="{{ old('school_name', $footerSettings->school_name) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   required>
                            @error('school_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-align-left mr-2 text-blue-600"></i>Deskripsi
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                      placeholder="Deskripsi singkat tentang sistem informasi alumni...">{{ old('description', $footerSettings->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h4>
                        
                        <!-- Address -->
                        <div class="mb-6">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt mr-2 text-red-600"></i>Alamat
                            </label>
                            <input type="text" 
                                   id="address" 
                                   name="address" 
                                   value="{{ old('address', $footerSettings->address) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Jl. Pendidikan No. 123, Palembang">
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-6">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-phone mr-2 text-green-600"></i>Nomor Telepon
                            </label>
                            <input type="text" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $footerSettings->phone) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="(0711) 123-4567">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope mr-2 text-blue-600"></i>Email
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $footerSettings->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="info@smkbinasriwijaya.sch.id">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Right Column - Social Media -->
                <div class="space-y-6">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Media Sosial</h4>
                        <p class="text-sm text-gray-600 mb-6">Masukkan URL lengkap untuk setiap platform media sosial (opsional)</p>
                        
                        <!-- Facebook -->
                        <div class="mb-6">
                            <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fab fa-facebook mr-2 text-blue-600"></i>Facebook
                            </label>
                            <input type="url" 
                                   id="facebook_url" 
                                   name="facebook_url" 
                                   value="{{ old('facebook_url', $footerSettings->facebook_url) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="https://facebook.com/smkbinasriwijaya">
                            @error('facebook_url')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Instagram -->
                        <div class="mb-6">
                            <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fab fa-instagram mr-2 text-pink-600"></i>Instagram
                            </label>
                            <input type="url" 
                                   id="instagram_url" 
                                   name="instagram_url" 
                                   value="{{ old('instagram_url', $footerSettings->instagram_url) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="https://instagram.com/smkbinasriwijaya">
                            @error('instagram_url')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- YouTube -->
                        <div class="mb-6">
                            <label for="youtube_url" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fab fa-youtube mr-2 text-red-600"></i>YouTube
                            </label>
                            <input type="url" 
                                   id="youtube_url" 
                                   name="youtube_url" 
                                   value="{{ old('youtube_url', $footerSettings->youtube_url) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="https://youtube.com/@smkbinasriwijaya">
                            @error('youtube_url')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Twitter -->
                        <div class="mb-6">
                            <label for="twitter_url" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fab fa-twitter mr-2 text-blue-400"></i>Twitter
                            </label>
                            <input type="url" 
                                   id="twitter_url" 
                                   name="twitter_url" 
                                   value="{{ old('twitter_url', $footerSettings->twitter_url) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="https://twitter.com/smkbinasriwijaya">
                            @error('twitter_url')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- LinkedIn -->
                        <div class="mb-6">
                            <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fab fa-linkedin mr-2 text-blue-700"></i>LinkedIn
                            </label>
                            <input type="url" 
                                   id="linkedin_url" 
                                   name="linkedin_url" 
                                   value="{{ old('linkedin_url', $footerSettings->linkedin_url) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="https://linkedin.com/company/smkbinasriwijaya">
                            @error('linkedin_url')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200 mt-8">
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>
                    Perubahan akan langsung terlihat di halaman beranda
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Preview Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-900">Preview Footer</h3>
            <p class="text-sm text-gray-500 mt-1">Pratinjau bagaimana footer akan terlihat di halaman beranda</p>
        </div>
        
        <div class="p-6">
            <div class="bg-gray-900 text-white p-8 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-graduation-cap text-white text-sm"></i>
                            </div>
                            <span class="text-xl font-bold">{{ $footerSettings->school_name ?: 'SMK Bina Sriwijaya' }}</span>
                        </div>
                        <p class="text-gray-300 mb-4 max-w-md">
                            {{ $footerSettings->description ?: 'Sistem Informasi Alumni SMK Bina Sriwijaya - Menghubungkan alumni, membangun masa depan bersama.' }}
                        </p>
                        <div class="flex space-x-4">
                            @if($footerSettings->facebook_url)
                                <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-facebook text-xl"></i>
                                </a>
                            @endif
                            @if($footerSettings->instagram_url)
                                <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-instagram text-xl"></i>
                                </a>
                            @endif
                            @if($footerSettings->youtube_url)
                                <a href="#" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-youtube text-xl"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Menu Utama</h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Masuk</a></li>
                            <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Daftar</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                        <ul class="space-y-2 text-gray-300">
                            @if($footerSettings->address)
                                <li class="flex items-center">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span class="text-sm">{{ $footerSettings->address }}</span>
                                </li>
                            @endif
                            @if($footerSettings->phone)
                                <li class="flex items-center">
                                    <i class="fas fa-phone mr-2"></i>
                                    <span class="text-sm">{{ $footerSettings->phone }}</span>
                                </li>
                            @endif
                            @if($footerSettings->email)
                                <li class="flex items-center">
                                    <i class="fas fa-envelope mr-2"></i>
                                    <span class="text-sm">{{ $footerSettings->email }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                    <p class="text-gray-400 text-sm">
                        © {{ date('Y') }} {{ $footerSettings->school_name ?: 'SMK Bina Sriwijaya' }}. Semua hak cipta dilindungi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
