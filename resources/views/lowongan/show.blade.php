<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lowongan->judul }} - SMK Bina Sriwijaya</title>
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
                <a href="{{ route('kegiatan.index') }}" class="px-6 py-3 text-office-gray hover:text-office-dark hover:bg-gray-50 font-medium transition-all">Kegiatan</a>
                <a href="{{ route('lowongan.index') }}" class="px-6 py-3 bg-office-blue text-white font-medium rounded-t-lg">Lowongan</a>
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
                <li><a href="{{ route('lowongan.index') }}" class="text-office-blue hover:text-blue-700">Lowongan</a></li>
                <li><i class="fas fa-chevron-right text-office-gray text-xs"></i></li>
                <li class="text-office-gray">{{ Str::limit($lowongan->judul, 50) }}</li>
            </ol>
        </nav>

        <!-- Job Detail -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Job Header -->
            <div class="bg-gradient-to-r from-office-blue to-blue-700 p-8 text-white">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold mb-2">{{ $lowongan->judul }}</h1>
                        <p class="text-xl text-blue-100 mb-4">{{ $lowongan->perusahaan }}</p>
                        <div class="flex flex-wrap gap-4 text-sm">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <span>{{ $lowongan->lokasi }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-briefcase mr-2"></i>
                                <span>{{ ucfirst($lowongan->tipe_pekerjaan) }}</span>
                            </div>
                            @if($lowongan->deadline)
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i>
                                <span>Deadline: {{ $lowongan->deadline->format('d M Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 bg-green-500 text-white text-sm font-medium rounded-full">
                            {{ ucfirst($lowongan->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Job Content -->
            <div class="p-8">
                <!-- Salary Information -->
                @if($lowongan->gaji_min && $lowongan->gaji_max)
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <h3 class="font-semibold text-office-dark mb-2">Rentang Gaji</h3>
                    <p class="text-green-700 font-medium text-lg">
                        Rp {{ number_format($lowongan->gaji_min) }} - Rp {{ number_format($lowongan->gaji_max) }}
                    </p>
                </div>
                @endif

                <!-- Job Description -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-office-dark mb-4">Deskripsi Pekerjaan</h3>
                    <div class="prose max-w-none text-office-gray leading-relaxed">
                        {!! nl2br(e($lowongan->deskripsi)) !!}
                    </div>
                </div>

                <!-- Requirements -->
                @if($lowongan->requirements)
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-office-dark mb-4">Keterangan:</h3>
                    <div class="prose max-w-none text-office-gray leading-relaxed">
                        {!! nl2br(e($lowongan->requirements)) !!}
                    </div>
                </div>
                @endif

                <!-- Contact Information -->
                <div class="mb-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="text-xl font-semibold text-office-dark mb-4">Informasi Kontak</h3>
                    <div class="space-y-2">
                        @if($lowongan->contact_email)
                        <div class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-office-blue"></i>
                            <a href="mailto:{{ $lowongan->contact_email }}" class="text-office-blue hover:text-blue-700">
                                {{ $lowongan->contact_email }}
                            </a>
                        </div>
                        @endif
                        
                        @if($lowongan->contact_phone)
                        <div class="flex items-center">
                            <i class="fas fa-phone mr-3 text-office-blue"></i>
                            <a href="tel:{{ $lowongan->contact_phone }}" class="text-office-blue hover:text-blue-700">
                                {{ $lowongan->contact_phone }}
                            </a>
                        </div>
                        @endif
                        
                        <div class="flex items-center">
                            <i class="fas fa-user mr-3 text-office-blue"></i>
                            <span class="text-office-gray">Diposting oleh: {{ $lowongan->creator->name }}</span>
                        </div>
                        
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-3 text-office-blue"></i>
                            <span class="text-office-gray">{{ $lowongan->created_at->format('d F Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    @if($lowongan->contact_email)
                    <a href="mailto:{{ $lowongan->contact_email }}?subject=Lamaran untuk {{ $lowongan->judul }}" 
                       class="flex-1 px-6 py-3 bg-accent-orange text-white font-semibold rounded-lg hover:bg-yellow-600 transition-all shadow-md hover:shadow-lg text-center">
                        <i class="fas fa-paper-plane mr-2"></i>Lamar Sekarang
                    </a>
                    @endif
                    
                    <a href="{{ route('lowongan.index') }}" 
                       class="flex-1 px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-md hover:shadow-lg text-center">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Lowongan
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Community Section -->
    <section class="bg-gradient-to-r from-office-blue to-blue-700 py-12 mt-12">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-white mb-3">Cari lowongan lainnya</h2>
            <p class="text-blue-100 mb-6">Bergabunglah dengan komunitas alumni untuk mendapatkan akses ke lebih banyak peluang karir</p>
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
                        <li><a href="{{ route('lowongan.index') }}" class="text-gray-400 hover:text-white transition-colors">Lowongan</a></li>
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
