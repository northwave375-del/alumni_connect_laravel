<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Bina Sriwijaya - Sistem Informasi Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'office-blue': '#2563eb',
                        'office-gray': '#64748b',
                        'office-light': '#f8fafc',
                        'office-dark': '#1e293b',
                        'accent-orange': '#f59e0b'
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-office-light font-inter">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-office-blue rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-semibold text-office-dark">SMK Bina Sriwijaya</h1>
                        <p class="text-sm text-office-gray">Alumni Information System</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('register') }}" class="px-4 py-2 text-office-blue hover:text-office-dark font-medium transition-colors">
                        Daftar
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-center space-x-1 py-1">
                <a href="{{ route('homepage') }}" class="px-6 py-3 bg-office-blue text-white font-medium rounded-t-lg">Beranda</a>
                <a href="#" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Alumni</a>
                <a href="{{ route('kegiatan.index') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Kegiatan</a>
                <a href="{{ route('lowongan.index') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Lowongan</a>
                <a href="{{ route('forum.index') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Forum</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-office-blue to-blue-700 py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="mb-6">
                        <span class="inline-block px-4 py-2 bg-accent-orange text-white text-sm font-medium rounded-full mb-4">
                            <i class="fas fa-star mr-2"></i>Sistem Informasi Terpadu
                        </span>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
                        Menghubungkan Alumni
                        <span class="text-accent-orange">SMK Bina Sriwijaya</span>
                    </h1>
                    <p class="text-xl text-blue-100 mb-8 leading-relaxed">
                        Platform digital yang memfasilitasi komunikasi, kolaborasi, dan pengembangan karir untuk seluruh alumni SMK Bina Sriwijaya.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-accent-orange text-white font-semibold rounded-lg hover:bg-yellow-600 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-user-plus mr-2"></i>Bergabung Sekarang
                        </a>
                        <a href="#features" class="px-8 py-4 bg-white bg-opacity-10 text-white font-semibold rounded-lg hover:bg-opacity-20 transition-all border border-white border-opacity-30">
                            <i class="fas fa-search mr-2"></i>Jelajahi Fitur
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <div class="bg-white rounded-2xl shadow-2xl p-8 transform rotate-3 hover:rotate-0 transition-transform duration-500">
                        <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg h-64 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-users text-6xl text-office-blue mb-4"></i>
                                <h3 class="text-xl font-semibold text-office-dark">Alumni Network</h3>
                                <p class="text-office-gray">Terhubung dengan {{ $stats['total_alumni'] ?? 0 }}+ Alumni</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="bg-white py-16 -mt-10 relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
                <div class="bg-white rounded-xl shadow-lg p-6 text-center border border-gray-100 hover:shadow-xl transition-all transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-office-dark mb-2">{{ $stats['total_alumni'] ?? 0 }}</div>
                    <div class="text-office-gray font-medium">Total Alumni</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center border border-gray-100 hover:shadow-xl transition-all transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-office-dark mb-2">{{ $stats['lowongan_aktif'] ?? 0 }}</div>
                    <div class="text-office-gray font-medium">Lowongan Aktif</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center border border-gray-100 hover:shadow-xl transition-all transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                        <i class="fas fa-images text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-office-dark mb-2">{{ $stats['galeri'] ?? 0 }}</div>
                    <div class="text-office-gray font-medium">Galeri</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center border border-gray-100 hover:shadow-xl transition-all transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                        <i class="fas fa-comments text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-office-dark mb-2">{{ $stats['forum_aktif'] ?? 0 }}</div>
                    <div class="text-office-gray font-medium">Diskusi Aktif</div>
                </div>
            </div>
            
            <!-- Features Section -->
            <div class="text-center mb-12" id="features">
                <h2 class="text-3xl font-bold text-office-dark mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-office-gray max-w-3xl mx-auto">Platform lengkap untuk mendukung ekosistem alumni SMK Bina Sriwijaya</p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-8 mb-16">
                <!-- Feature 1 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-all border border-gray-100 group">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl mx-auto mb-6 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-address-book text-white text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-office-dark mb-3 text-center">Direktori Alumni</h4>
                    <p class="text-office-gray text-center leading-relaxed">Temukan dan terhubung dengan alumni lainnya melalui direktori lengkap dengan informasi profil dan kontak.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-all border border-gray-100 group">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-xl mx-auto mb-6 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-office-dark mb-3 text-center">Lowongan Kerja</h4>
                    <p class="text-office-gray text-center leading-relaxed">Akses peluang karir eksklusif yang dibagikan oleh alumni dan mitra perusahaan terpercaya.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-all border border-gray-100 group">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl mx-auto mb-6 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-comments text-white text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-office-dark mb-3 text-center">Forum Diskusi</h4>
                    <p class="text-office-gray text-center leading-relaxed">Berbagi pengalaman, tips karir, dan diskusi menarik dengan komunitas alumni yang solid.</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-all border border-gray-100 group">
                    <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl mx-auto mb-6 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-newspaper text-white text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-office-dark mb-3 text-center">Berita & Kegiatan</h4>
                    <p class="text-office-gray text-center leading-relaxed">Dapatkan update terkini tentang kegiatan sekolah, prestasi alumni, dan berita penting lainnya.</p>
                </div>
                
                
                <!-- Feature 6 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-all border border-gray-100 group">
                    <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl mx-auto mb-6 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-office-dark mb-3 text-center">Mobile Friendly</h4>
                    <p class="text-office-gray text-center leading-relaxed">Akses platform kapan saja dan dimana saja melalui perangkat mobile dengan tampilan responsif.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Section -->
    <section class="bg-gradient-to-r from-office-blue to-blue-700 py-16">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Bergabunglah dengan Komunitas Alumni</h2>
            <p class="text-xl text-blue-100 mb-8 leading-relaxed">Jadilah bagian dari jaringan alumni SMK Bina Sriwijaya dan kembangkan karir Anda bersama komunitas yang solid.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-8 py-4 bg-accent-orange text-white font-semibold rounded-lg hover:bg-yellow-600 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="px-8 py-4 bg-white bg-opacity-10 text-white font-semibold rounded-lg hover:bg-opacity-20 transition-all border border-white border-opacity-30">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sudah Punya Akun?
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-office-dark py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-office-blue rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">SMK Bina Sriwijaya</h3>
                            <p class="text-gray-400 text-sm">Alumni Information System</p>
                        </div>
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-4">
                        Platform digital yang menghubungkan alumni SMK Bina Sriwijaya untuk membangun jaringan profesional dan mendukung pengembangan karir.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-lg flex items-center justify-center text-gray-400 hover:bg-office-blue hover:text-white transition-all">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-lg flex items-center justify-center text-gray-400 hover:bg-office-blue hover:text-white transition-all">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-lg flex items-center justify-center text-gray-400 hover:bg-office-blue hover:text-white transition-all">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Menu Utama</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Alumni</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Kegiatan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Lowongan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Forum</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2">
                        <li class="text-gray-400 flex items-center">
                            <i class="fas fa-envelope mr-2"></i>
                            info@smkbinasriwijaya.sch.id
                        </li>
                        <li class="text-gray-400 flex items-center">
                            <i class="fas fa-phone mr-2"></i>
                            (021) 123-4567
                        </li>
                        <li class="text-gray-400 flex items-start">
                            <i class="fas fa-map-marker-alt mr-2 mt-1"></i>
                            <span>Jl. Pendidikan No. 123<br>Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">&copy; 2024 SMK Bina Sriwijaya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Debug Panel -->
    @include('components.debug-panel')
</body>
</html>
