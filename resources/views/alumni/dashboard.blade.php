@extends('layouts.alumni')

@section('title', 'Dashboard Alumni')
@section('page-title', 'Dashboard Alumni')
@section('page-description', 'Selamat datang di Alumni Connect SMK Bina Sriwijaya Palembang')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6 lg:mb-8">
    <!-- Total Alumni Card -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 p-4 lg:p-6">
        <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-600 truncate">Total Alumni</p>
                <p class="text-2xl lg:text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_alumni'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Terdaftar</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 ml-4">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Lowongan Aktif Card -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 p-4 lg:p-6">
        <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-600 truncate">Lowongan Aktif</p>
                <p class="text-2xl lg:text-3xl font-bold text-gray-900 mt-1">{{ $stats['lowongan_aktif'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Tersedia</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 ml-4">
                <i class="fas fa-briefcase text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Forum Topics Card -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 p-4 lg:p-6">
        <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-600 truncate">Forum Aktif</p>
                <p class="text-2xl lg:text-3xl font-bold text-gray-900 mt-1">{{ $stats['forum_topics'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Diskusi</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 ml-4">
                <i class="fas fa-comments text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Galeri Card -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 p-4 lg:p-6">
        <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-600 truncate">Galeri</p>
                <p class="text-2xl lg:text-3xl font-bold text-gray-900 mt-1">{{ $stats['galeri_count'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Foto</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0 ml-4">
                <i class="fas fa-images text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Profile Status Card -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <h2 class="text-2xl font-bold mb-2">{{ $user->name }}</h2>
            <p class="text-blue-100 mb-3">
                @if($profile && $profile->jurusan)
                    {{ $profile->jurusan }} - Angkatan {{ $profile->tahun_lulus ?? 'N/A' }}
                @else
                    Profil belum lengkap - Silakan lengkapi profil Anda
                @endif
            </p>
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
                        <i class="fas fa-briefcase mr-2"></i>{{ ucfirst($profile->status_alumni) }}
                    </span>
                @endif
            </div>
        </div>
        <div class="text-right">
            <a href="{{ route('alumni.profile') }}" class="inline-flex items-center bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors font-medium">
                <i class="fas fa-edit mr-2"></i>Edit Profil
            </a>
        </div>
    </div>
</div>

<!-- Quick Menu -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('alumni.profile') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-all duration-200 cursor-pointer group">
        <div class="text-center">
            <i class="fas fa-user text-3xl text-blue-600 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-gray-900">Profil</h3>
            <p class="text-sm text-gray-600">Kelola profil Anda</p>
        </div>
    </a>
    <a href="{{ route('forum.index') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-all duration-200 cursor-pointer group">
        <div class="text-center">
            <i class="fas fa-comments text-3xl text-green-600 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-gray-900">Forum</h3>
            <p class="text-sm text-gray-600">Diskusi dengan alumni</p>
        </div>
    </a>
    <a href="{{ route('lowongan.index') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-all duration-200 cursor-pointer group">
        <div class="text-center">
            <i class="fas fa-briefcase text-3xl text-purple-600 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-gray-900">Lowongan</h3>
            <p class="text-sm text-gray-600">Cari peluang kerja</p>
        </div>
    </a>
    <a href="{{ route('alumni.network') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-all duration-200 cursor-pointer group">
        <div class="text-center">
            <i class="fas fa-users text-3xl text-orange-600 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-gray-900">Jaringan Alumni</h3>
            <p class="text-sm text-gray-600">Terhubung dengan alumni</p>
        </div>
    </a>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 lg:gap-8">
    <!-- Berita Terbaru -->
    <div class="xl:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg lg:text-xl font-semibold text-gray-900">
                    <i class="fas fa-newspaper mr-2 text-blue-600"></i>Berita Terbaru
                </h3>
                <a href="{{ route('kegiatan.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Lihat Semua
                    <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
            
            <div class="space-y-4">
                @forelse($recent_berita as $berita)
                <div class="p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors duration-200 border border-gray-100">
                    <h4 class="font-semibold text-gray-900 mb-2">{{ $berita->judul }}</h4>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($berita->konten, 150) }}</p>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-user mr-1"></i>{{ $berita->penulis->name ?? 'Admin' }}
                            <span class="mx-2">•</span>
                            <i class="fas fa-calendar mr-1"></i>{{ $berita->created_at->format('d M Y') }}
                        </div>
                        <a href="{{ route('kegiatan.show', $berita->id) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-newspaper text-2xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">Belum ada berita terbaru</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="xl:col-span-1 space-y-6">
        <!-- Lowongan Kerja -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-briefcase mr-2 text-green-600"></i>Lowongan Kerja
                </h3>
                <a href="{{ route('lowongan.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                    Lihat Semua
                    <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
            
            <div class="space-y-3">
                @forelse($recent_lowongan as $lowongan)
                <div class="p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100">
                    <h4 class="font-semibold text-gray-900 text-sm mb-1">{{ $lowongan->judul }}</h4>
                    <p class="text-gray-600 text-xs mb-1">{{ $lowongan->perusahaan }}</p>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>
                            <i class="fas fa-map-marker-alt mr-1"></i>{{ $lowongan->lokasi }}
                        </span>
                        <span>{{ $lowongan->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-briefcase text-xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">Belum ada lowongan</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Forum Diskusi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-comments mr-2 text-purple-600"></i>Forum Diskusi
                </h3>
                <a href="{{ route('forum.index') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                    Lihat Forum
                    <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
            
            <div class="space-y-3">
                @forelse($recent_forum_topics as $topic)
                <div class="p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100">
                    <h4 class="font-semibold text-gray-900 text-sm mb-1">{{ Str::limit($topic->judul, 50) }}</h4>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>
                            <i class="fas fa-user mr-1"></i>{{ $topic->creator->name }}
                        </span>
                        <span>{{ $topic->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-comments text-xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">Belum ada diskusi</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Alumni Network -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-users mr-2 text-blue-600"></i>Alumni Terbaru
                </h3>
            </div>
            
            <div class="space-y-3">
                @forelse($recent_alumni as $alumni)
                <div class="flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $alumni->name }}</p>
                        <p class="text-xs text-gray-600 truncate">
                            {{ $alumni->alumniProfile->jurusan ?? 'Alumni' }}
                            @if($alumni->alumniProfile && $alumni->alumniProfile->tahun_lulus)
                                - {{ $alumni->alumniProfile->tahun_lulus }}
                            @endif
                        </p>
                    </div>
                    @if($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'verified')
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                    @endif
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">Belum ada alumni lain</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
