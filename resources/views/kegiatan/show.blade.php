<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - SMK Bina Sriwijaya</title>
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
                <a href="{{ route('homepage') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Beranda</a>
                <a href="#" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Alumni</a>
                <a href="{{ route('kegiatan.index') }}" class="px-6 py-3 bg-office-blue text-white font-medium rounded-t-lg">Kegiatan</a>
                <a href="{{ route('lowongan.index') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Lowongan</a>
                <a href="{{ route('forum.index') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Forum</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-6 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('homepage') }}" class="text-office-blue hover:text-blue-700">Beranda</a></li>
                <li><i class="fas fa-chevron-right text-office-gray text-xs"></i></li>
                <li><a href="{{ route('kegiatan.index') }}" class="text-office-blue hover:text-blue-700">Kegiatan</a></li>
                <li><i class="fas fa-chevron-right text-office-gray text-xs"></i></li>
                <li class="text-office-gray">{{ Str::limit($berita->judul, 50) }}</li>
            </ol>
        </nav>

        <!-- Article Content -->
        <article class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Featured Image -->
            @if($berita->gambar)
            <div class="h-64 md:h-80 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
            </div>
            @endif

            <!-- Article Header -->
            <div class="p-8">
                <div class="mb-4">
                    <span class="inline-block px-3 py-1 bg-office-blue text-white text-sm font-medium rounded-full">
                        Artikel
                    </span>
                </div>
                
                <h1 class="text-3xl font-bold text-office-dark mb-4 leading-tight">{{ $berita->judul }}</h1>
                
                <!-- Meta Information -->
                <div class="flex items-center space-x-6 text-sm text-office-gray mb-6 pb-6 border-b border-gray-200">
                    <div class="flex items-center">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $berita->penulis->name }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2"></i>
                        <span>{{ $berita->created_at->format('d F Y') }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        <span>{{ $berita->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none">
                    <div class="text-office-dark leading-relaxed">
                        {!! nl2br(e($berita->konten)) !!}
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Kegiatan
                    </a>
                </div>
            </div>
        </article>
    </main>

    <!-- Community Section -->
    <section class="bg-gradient-to-r from-office-blue to-blue-700 py-12 mt-12">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-white mb-3">Tetap Update dengan berita baru</h2>
            <p class="text-blue-100 mb-6">Bergabunglah dengan komunitas alumni untuk mendapatkan update terkini</p>
            <a href="{{ route('register') }}" class="px-6 py-3 bg-accent-orange text-white font-semibold rounded-lg hover:bg-yellow-600 transition-all shadow-lg hover:shadow-xl">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-office-dark py-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 bg-office-blue rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">SMK Bina Sriwijaya</h3>
                            <p class="text-gray-400 text-xs">Alumni Information System</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3 text-sm">Menu</h4>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('homepage') }}" class="text-gray-400 hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Alumni</a></li>
                        <li><a href="{{ route('kegiatan.index') }}" class="text-gray-400 hover:text-white transition-colors">Kegiatan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3 text-sm">Kontak</h4>
                    <p class="text-gray-400 text-sm">info@smkbinasriwijaya.sch.id</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-6 pt-6 text-center">
                <p class="text-gray-400 text-sm">&copy; 2024 SMK Bina Sriwijaya. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
