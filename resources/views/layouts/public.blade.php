<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Sistem Informasi Alumni') - SMK Bina Sriwijaya</title>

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
        </style>
        
        @stack('styles')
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
                        <a href="{{ route('kegiatan.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('kegiatan.*') ? 'text-blue-600 font-semibold' : '' }}">
                            <i class="fas fa-calendar mr-2"></i>Kegiatan
                        </a>
                        <a href="{{ route('lowongan.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('lowongan.*') ? 'text-blue-600 font-semibold' : '' }}">
                            <i class="fas fa-briefcase mr-2"></i>Lowongan
                        </a>
                        <a href="{{ route('forum.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('forum.*') ? 'text-blue-600 font-semibold' : '' }}">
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
                        <a href="{{ route('kegiatan.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors {{ request()->routeIs('kegiatan.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                            <i class="fas fa-calendar mr-2"></i>Kegiatan
                        </a>
                        <a href="{{ route('lowongan.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors {{ request()->routeIs('lowongan.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                            <i class="fas fa-briefcase mr-2"></i>Lowongan
                        </a>
                        <a href="{{ route('forum.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50 transition-colors {{ request()->routeIs('forum.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                            <i class="fas fa-comments mr-2"></i>Forum
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Header -->
        <section class="hero-gradient pt-20 pb-16 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center">
                    <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                        <span class="text-white text-sm font-medium">@yield('page-badge', 'SMK Bina Sriwijaya')</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                        @yield('page-title', 'Halaman')
                    </h1>
                    
                    <p class="text-lg md:text-xl text-blue-100 mb-8 max-w-3xl mx-auto leading-relaxed">
                        @yield('page-description', 'Deskripsi halaman')
                    </p>
                    
                    @yield('page-actions')
                </div>
            </div>
            
            <!-- Decorative Elements -->
            <div class="absolute top-1/4 left-10 w-2 h-2 bg-white rounded-full opacity-60 animate-ping"></div>
            <div class="absolute top-1/3 right-20 w-1 h-1 bg-yellow-300 rounded-full opacity-80 animate-pulse"></div>
            <div class="absolute bottom-1/4 left-1/4 w-3 h-3 bg-pink-300 rounded-full opacity-40"></div>
        </section>

        <!-- Main Content -->
        <main class="py-16">
            @yield('content')
        </main>

        <!-- Footer -->
        @php
            $footerSettings = \App\Models\FooterSetting::getSettings();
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
        </script>
        
        @stack('scripts')
    </body>
</html>
