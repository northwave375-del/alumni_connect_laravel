<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Sistem Informasi Alumni - SMK Bina Sriwijaya</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            .hero-gradient {
                background: linear-gradient(135deg, #1e40af 0%, #7c3aed 50%, #db2777 100%);
                position: relative;
                overflow: hidden;
            }
            .hero-gradient::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="%23fff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23fff" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="400" cy="700" r="120" fill="url(%23a)"/></svg>');
                opacity: 0.3;
            }
            .card-hover {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
            }
            .card-hover::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: left 0.5s;
            }
            .card-hover:hover::before {
                left: 100%;
            }
            .card-hover:hover {
                transform: translateY(-8px) scale(1.02);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            }
            .stats-card {
                background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
                border: 1px solid rgba(59, 130, 246, 0.1);
                position: relative;
                overflow: hidden;
            }
            .stats-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899, #f59e0b);
            }
            .floating-animation {
                animation: float 6s ease-in-out infinite;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            .pulse-animation {
                animation: pulse 2s infinite;
            }
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }
            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .aspect-square {
                aspect-ratio: 1 / 1;
            }
            .aspect-video {
                aspect-ratio: 16 / 9;
            }
            .feature-icon {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                position: relative;
            }
            .feature-icon::after {
                content: '';
                position: absolute;
                inset: 2px;
                border-radius: inherit;
                background: white;
                z-index: 1;
            }
            .feature-icon i {
                position: relative;
                z-index: 2;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
        </style>
    </head>
    <body class="bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-graduation-cap text-white text-sm"></i>
                            </div>
                            <span class="text-xl font-bold text-gray-900">SMK Bina Sriwijaya</span>
                        </div>
                    </div>
                    
                    <!-- Navigation Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->is('/') ? 'text-blue-600 font-semibold' : '' }}">
                            <i class="fas fa-home mr-2"></i>Beranda
                        </a>
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            <i class="fas fa-users mr-2"></i>Alumni
                        </a>
                        <a href="{{ route('kegiatan.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            <i class="fas fa-calendar mr-2"></i>Kegiatan
                        </a>
                        <a href="{{ route('lowongan.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            <i class="fas fa-briefcase mr-2"></i>Lowongan
                        </a>
                        <a href="{{ route('forum.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            <i class="fas fa-comments mr-2"></i>Forum
                        </a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Mobile menu button -->
                        <button type="button" class="md:hidden text-gray-700 hover:text-blue-600 focus:outline-none focus:text-blue-600" id="mobile-menu-button">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        @if (Route::has('login'))
                            @auth
                                <div class="flex items-center space-x-3">
                                    <span class="text-gray-700 text-sm">Selamat datang, {{ Auth::user()->name }}</span>
                                    <a href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                       class="text-red-600 hover:text-red-700 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                        @csrf
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" 
                                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-user-plus mr-2"></i>Daftar
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
                
                <!-- Mobile menu -->
                <div class="md:hidden hidden" id="mobile-menu">
                    <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t border-gray-200">
                        <a href="{{ url('/') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors {{ request()->is('/') ? 'text-blue-600 bg-blue-50' : '' }}">
                            <i class="fas fa-home mr-2"></i>Beranda
                        </a>
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-users mr-2"></i>Alumni
                        </a>
                        <a href="{{ route('kegiatan.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-calendar mr-2"></i>Kegiatan
                        </a>
                        <a href="{{ route('lowongan.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-briefcase mr-2"></i>Lowongan
                        </a>
                        <a href="{{ route('forum.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-comments mr-2"></i>Forum
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-gradient pt-20 pb-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                            <span class="w-2 h-2 bg-green-400 rounded-full mr-2 pulse-animation"></span>
                            <span class="text-white text-sm font-medium">Platform Alumni Terdepan</span>
                        </div>
                        
                        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                            Sistem Informasi
                            <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
                                Alumni
                            </span>
                        </h1>
                        
                        <h2 class="text-2xl md:text-3xl font-semibold text-blue-100 mb-6">
                            SMK Bina Sriwijaya
                        </h2>
                        
                        <p class="text-lg md:text-xl text-blue-100 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                            Menghubungkan alumni, membangun jaringan profesional, dan menciptakan peluang karir bersama. 
                            Bergabunglah dengan komunitas alumni yang terus berkembang.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            @guest
                                <a href="{{ route('register') }}" 
                                   class="group bg-gradient-to-r from-orange-500 to-pink-500 text-white px-8 py-4 rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                    <i class="fas fa-user-plus mr-2 group-hover:animate-bounce"></i>Daftar Sebagai Alumni
                                </a>
                                <a href="{{ route('login') }}" 
                                   class="group border-2 border-white/30 backdrop-blur-sm text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all duration-300 transform hover:scale-105">
                                    <i class="fas fa-sign-in-alt mr-2 group-hover:translate-x-1 transition-transform"></i>Masuk
                                </a>
                            @endguest
                        </div>
                    </div>
                    
                    <div class="relative lg:block hidden">
                        <div class="floating-animation">
                            <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 border border-white/20">
                                <div class="flex items-center mb-6">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-users text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-white font-semibold text-lg">Alumni Network</h3>
                                        <p class="text-blue-200 text-sm">Terhubung dengan <span data-stat="total_alumni">{{ \App\Models\AlumniProfile::count() }}</span>+ Alumni</p>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div class="bg-white/5 rounded-xl p-4 text-center">
                                        <div class="text-2xl font-bold text-white" data-stat="lowongan_aktif">{{ \App\Models\LowonganKerja::count() }}+</div>
                                        <div class="text-blue-200 text-sm">Lowongan</div>
                                    </div>
                                    <div class="bg-white/5 rounded-xl p-4 text-center">
                                        <div class="text-2xl font-bold text-white" data-stat="forum_aktif">{{ \App\Models\ForumTopic::count() }}+</div>
                                        <div class="text-blue-200 text-sm">Diskusi</div>
                                    </div>
                                </div>
                                
                                <div class="space-y-3">
                                    <div class="flex items-center text-blue-200 text-sm">
                                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                                        <span>Jaringan Alumni Profesional</span>
                                    </div>
                                    <div class="flex items-center text-blue-200 text-sm">
                                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                                        <span>Peluang Karir Terbaru</span>
                                    </div>
                                    <div class="flex items-center text-blue-200 text-sm">
                                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                                        <span>Forum Diskusi Aktif</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Floating Elements -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full opacity-20 animate-pulse"></div>
                        <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full opacity-10 floating-animation"></div>
                    </div>
                </div>
            </div>
            
            <!-- Decorative Elements -->
            <div class="absolute top-1/4 left-10 w-2 h-2 bg-white rounded-full opacity-60 animate-ping"></div>
            <div class="absolute top-1/3 right-20 w-1 h-1 bg-yellow-300 rounded-full opacity-80 animate-pulse"></div>
            <div class="absolute bottom-1/4 left-1/4 w-3 h-3 bg-pink-300 rounded-full opacity-40 floating-animation"></div>
        </section>

        <!-- Statistics Section -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Statistik Alumni</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        Data terkini mengenai alumni SMK Bina Sriwijaya yang tersebar di berbagai bidang profesi
                    </p>
                    <div class="mt-4 flex items-center justify-center">
                        <div id="stats-indicator" class="flex items-center text-sm text-gray-500">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></div>
                            <span>Data diperbarui secara real-time</span>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="stats-card text-center p-8 rounded-2xl card-hover">
                        <div class="feature-icon w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users text-3xl"></i>
                        </div>
                        <h3 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2" data-stat="total_alumni">{{ \App\Models\AlumniProfile::count() }}+</h3>
                        <p class="text-gray-600 font-medium">Total Alumni</p>
                        <div class="mt-4 text-sm text-gray-500">Terdaftar di platform</div>
                    </div>
                    
                    <div class="stats-card text-center p-8 rounded-2xl card-hover">
                        <div class="feature-icon w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-briefcase text-3xl"></i>
                        </div>
                        <h3 class="text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent mb-2" data-stat="lowongan_aktif">{{ \App\Models\LowonganKerja::count() }}+</h3>
                        <p class="text-gray-600 font-medium">Lowongan Kerja</p>
                        <div class="mt-4 text-sm text-gray-500">Peluang karir tersedia</div>
                    </div>
                    
                    <div class="stats-card text-center p-8 rounded-2xl card-hover">
                        <div class="feature-icon w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-images text-3xl"></i>
                        </div>
                        <h3 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2" data-stat="galeri">{{ \App\Models\Galeri::count() }}+</h3>
                        <p class="text-gray-600 font-medium">Galeri</p>
                        <div class="mt-4 text-sm text-gray-500">Foto & dokumentasi</div>
                    </div>
                    
                    <div class="stats-card text-center p-8 rounded-2xl card-hover">
                        <div class="feature-icon w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-comments text-3xl"></i>
                        </div>
                        <h3 class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent mb-2" data-stat="forum_aktif">{{ \App\Models\ForumTopic::count() }}+</h3>
                        <p class="text-gray-600 font-medium">Topik Forum</p>
                        <div class="mt-4 text-sm text-gray-500">Diskusi aktif</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest Activities Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Kegiatan Terbaru</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        Ikuti perkembangan terbaru kegiatan dan acara yang diselenggarakan untuk alumni
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @forelse(\App\Models\Kegiatan::active()->latest()->limit(3)->get() as $kegiatan)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                            @if($kegiatan->gambar && file_exists(public_path('storage/' . $kegiatan->gambar)))
                                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                                    <img src="{{ asset('storage/' . $kegiatan->gambar) }}" 
                                         alt="{{ $kegiatan->judul }}"
                                         class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                    
                                    <!-- Status Badge -->
                                    @if($kegiatan->is_upcoming)
                                        <div class="absolute top-3 right-3">
                                            <span class="inline-flex items-center px-2 py-1 bg-green-500 text-white text-xs font-medium rounded-full">
                                                <i class="fas fa-clock mr-1"></i>Akan Datang
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="aspect-video bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center relative">
                                    <i class="fas fa-calendar-alt text-white text-3xl"></i>
                                    
                                    <!-- Status Badge -->
                                    @if($kegiatan->is_upcoming)
                                        <div class="absolute top-3 right-3">
                                            <span class="inline-flex items-center px-2 py-1 bg-green-500 text-white text-xs font-medium rounded-full">
                                                <i class="fas fa-clock mr-1"></i>Akan Datang
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        @if($kegiatan->kategori)
                                            <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full mr-2">
                                                <i class="fas fa-tag mr-1"></i>{{ ucfirst($kegiatan->kategori) }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-sm text-gray-500 font-medium">
                                        {{ $kegiatan->formatted_date }}
                                    </span>
                                </div>
                                
                                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $kegiatan->judul }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $kegiatan->deskripsi }}</p>
                                
                                <div class="space-y-2">
                                    @if($kegiatan->lokasi)
                                        <div class="flex items-center text-xs text-gray-500">
                                            <i class="fas fa-map-marker-alt mr-2 text-red-500 w-3"></i>
                                            <span>{{ $kegiatan->lokasi }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($kegiatan->formatted_time)
                                        <div class="flex items-center text-xs text-gray-500">
                                            <i class="fas fa-clock mr-2 text-blue-500 w-3"></i>
                                            <span>{{ $kegiatan->formatted_time }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($kegiatan->kapasitas)
                                        <div class="flex items-center text-xs text-gray-500">
                                            <i class="fas fa-users mr-2 text-green-500 w-3"></i>
                                            <span>Kapasitas: {{ $kegiatan->kapasitas }} orang</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Action Button -->
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    @guest
                                        <a href="{{ route('register') }}" 
                                           class="inline-flex items-center text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors">
                                            <i class="fas fa-user-plus mr-2"></i>Daftar untuk Ikut
                                        </a>
                                    @else
                                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                                           class="inline-flex items-center text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors">
                                            <i class="fas fa-info-circle mr-2"></i>Lihat Detail
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-calendar-alt text-2xl text-gray-400"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Kegiatan</h3>
                                <p class="text-gray-600">Kegiatan terbaru akan ditampilkan di sini.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                
                <div class="text-center mt-8">
                    @guest
                        <p class="text-gray-600 mb-4">Daftar sebagai alumni untuk melihat semua kegiatan</p>
                        <a href="{{ route('register') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                        </a>
                    @else
                        <a href="{{ route('alumni.kegiatan') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-calendar mr-2"></i>Lihat Semua Kegiatan
                        </a>
                    @endguest
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        Berbagai fitur yang memudahkan alumni dalam berinteraksi dan mengembangkan karir
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center card-hover">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Jaringan Alumni</h3>
                        <p class="text-gray-600 mb-6">Terhubung dengan ribuan alumni SMK Bina Sriwijaya di seluruh Indonesia dan dunia.</p>
                        @guest
                            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                                Bergabung Sekarang <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endguest
                    </div>
                    
                    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center card-hover">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-briefcase text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Peluang Karir</h3>
                        <p class="text-gray-600 mb-6">Akses lowongan kerja eksklusif dan peluang karir dari sesama alumni dan mitra perusahaan.</p>
                        @guest
                            <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">
                                Lihat Lowongan <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @else
                            <a href="{{ route('alumni.lowongan') }}" class="text-green-600 hover:text-green-700 font-medium">
                                Lihat Lowongan <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endguest
                    </div>
                    
                    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center card-hover">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-comments text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Forum Diskusi</h3>
                        <p class="text-gray-600 mb-6">Berbagi pengalaman, tips karir, dan diskusi menarik dengan komunitas alumni.</p>
                        @guest
                            <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700 font-medium">
                                Ikut Diskusi <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @else
                            <a href="{{ route('alumni.forum') }}" class="text-purple-600 hover:text-purple-700 font-medium">
                                Ikut Diskusi <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Kegiatan</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">
                        Dokumentasi berbagai kegiatan dan momen berkesan alumni SMK Bina Sriwijaya
                    </p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach(\App\Models\Galeri::latest()->limit(8)->get() as $galeri)
                        <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden card-hover">
                            @if($galeri->gambar)
                                <img src="{{ asset('storage/' . $galeri->gambar) }}" 
                                     alt="{{ $galeri->judul }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                                    <i class="fas fa-image text-white text-2xl"></i>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                <div class="text-center mt-8">
                    @guest
                        <p class="text-gray-600 mb-4">Daftar sebagai alumni untuk melihat galeri lengkap</p>
                        <a href="{{ route('register') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                        </a>
                    @else
                        <a href="{{ route('alumni.galeri') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-images mr-2"></i>Lihat Galeri Lengkap
                        </a>
                    @endguest
                </div>
            </div>
        </section>

        <!-- Footer -->
        @php
            $footerSettings = \App\Models\FooterSetting::getSettings();
            // Debug: uncomment line below to check data
            // dd($footerSettings->toArray());
        @endphp
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-graduation-cap text-white text-sm"></i>
                            </div>
                            <span class="text-xl font-bold">{{ $footerSettings->school_name }}</span>
                        </div>
                        <p class="text-gray-300 mb-4 max-w-md">
                            {{ $footerSettings->description }}
                        </p>
                        <div class="flex space-x-4">
                            @if($footerSettings->facebook_url)
                                <a href="{{ $footerSettings->facebook_url }}" target="_blank" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-facebook text-xl"></i>
                                </a>
                            @endif
                            @if($footerSettings->instagram_url)
                                <a href="{{ $footerSettings->instagram_url }}" target="_blank" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-instagram text-xl"></i>
                                </a>
                            @endif
                            @if($footerSettings->youtube_url)
                                <a href="{{ $footerSettings->youtube_url }}" target="_blank" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-youtube text-xl"></i>
                                </a>
                            @endif
                            @if($footerSettings->twitter_url)
                                <a href="{{ $footerSettings->twitter_url }}" target="_blank" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-twitter text-xl"></i>
                                </a>
                            @endif
                            @if($footerSettings->linkedin_url)
                                <a href="{{ $footerSettings->linkedin_url }}" target="_blank" class="text-gray-400 hover:text-white transition-colors">
                                    <i class="fab fa-linkedin text-xl"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Menu Utama</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="text-gray-300 hover:text-white transition-colors">Daftar</a></li>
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
                        © {{ date('Y') }} {{ $footerSettings->school_name }}. Semua hak cipta dilindungi.
                    </p>
                </div>
            </div>
        </footer>
        
        <!-- Mobile Menu JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const mobileMenuButton = document.getElementById('mobile-menu-button');
                const mobileMenu = document.getElementById('mobile-menu');
                
                if (mobileMenuButton && mobileMenu) {
                    mobileMenuButton.addEventListener('click', function() {
                        mobileMenu.classList.toggle('hidden');
                        
                        // Toggle icon
                        const icon = mobileMenuButton.querySelector('i');
                        if (mobileMenu.classList.contains('hidden')) {
                            icon.className = 'fas fa-bars text-xl';
                        } else {
                            icon.className = 'fas fa-times text-xl';
                        }
                    });
                    
                    // Close mobile menu when clicking outside
                    document.addEventListener('click', function(event) {
                        if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                            mobileMenu.classList.add('hidden');
                            mobileMenuButton.querySelector('i').className = 'fas fa-bars text-xl';
                        }
                    });
                }
            });

            // Real-time Statistics Update
            function updateStatistics() {
                fetch('{{ route("api.statistics") }}')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const stats = data.data;
                            
                            // Update each statistic with smooth animation
                            Object.keys(stats).forEach(key => {
                                if (key !== 'timestamp') {
                                    const elements = document.querySelectorAll(`[data-stat="${key}"]`);
                                    elements.forEach(element => {
                                        const currentValue = parseInt(element.textContent.replace(/\D/g, ''));
                                        const newValue = stats[key];
                                        
                                        if (currentValue !== newValue) {
                                            // Add pulse animation
                                            element.style.animation = 'pulse 0.5s ease-in-out';
                                            
                                            // Check if element is in hero section (span) or main stats (h3)
                                            if (element.tagName.toLowerCase() === 'span') {
                                                // Hero section - no + suffix
                                                element.textContent = newValue;
                                            } else {
                                                // Main statistics section - with + suffix
                                                element.textContent = newValue + '+';
                                            }
                                            
                                            // Remove animation after completion
                                            setTimeout(() => {
                                                element.style.animation = '';
                                            }, 500);
                                        }
                                    });
                                }
                            });
                            
                            // Update indicator
                            const indicator = document.getElementById('stats-indicator');
                            if (indicator) {
                                const dot = indicator.querySelector('div');
                                const text = indicator.querySelector('span');
                                
                                // Flash the indicator
                                dot.classList.remove('bg-green-500');
                                dot.classList.add('bg-blue-500');
                                text.textContent = 'Data diperbarui...';
                                
                                setTimeout(() => {
                                    dot.classList.remove('bg-blue-500');
                                    dot.classList.add('bg-green-500');
                                    text.textContent = 'Data diperbarui secara real-time';
                                }, 1000);
                            }
                            
                            console.log('Statistics updated:', stats.timestamp);
                        }
                    })
                    .catch(error => {
                        console.error('Error updating statistics:', error);
                    });
            }

            // Update statistics every 30 seconds
            setInterval(updateStatistics, 30000);
            
            // Initial update after 5 seconds
            setTimeout(updateStatistics, 5000);
        </script>
    </body>
</html>
