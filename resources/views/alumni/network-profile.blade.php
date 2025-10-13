@extends('layouts.alumni')

@section('title', 'Profil ' . $alumni->name)
@section('page-title', 'Profil Alumni')
@section('page-description', 'Detail profil alumni ' . $alumni->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('alumni.network') }}" 
           class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Jaringan Alumni
        </a>
    </div>

    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-8 mb-8 text-white">
        <div class="flex items-center space-x-6">
            <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-user text-4xl text-white"></i>
            </div>
            <div class="flex-1">
                <h1 class="text-3xl font-bold mb-2">{{ $alumni->name }}</h1>
                <p class="text-blue-100 text-lg mb-3">{{ $alumni->email }}</p>
                
                <div class="flex items-center space-x-4">
                    @if($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'verified')
                        <span class="inline-flex items-center bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-2"></i>Terverifikasi
                        </span>
                    @elseif($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'rejected')
                        <span class="inline-flex items-center bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-times-circle mr-2"></i>Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-clock mr-2"></i>Menunggu Verifikasi
                        </span>
                    @endif
                    
                    @if($alumni->alumniProfile && $alumni->alumniProfile->status_alumni)
                        <span class="inline-flex items-center bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-briefcase mr-2"></i>{{ ucfirst(str_replace('_', ' ', $alumni->alumniProfile->status_alumni)) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($alumni->alumniProfile)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Profile Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Academic Information -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">
                        <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>Informasi Akademik
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($alumni->alumniProfile->jurusan)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-book text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Jurusan</p>
                                    <p class="text-gray-900 font-semibold">{{ $alumni->alumniProfile->jurusan }}</p>
                                </div>
                            </div>
                        @endif

                        @if($alumni->alumniProfile->tahun_lulus)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-calendar text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Tahun Lulus</p>
                                    <p class="text-gray-900 font-semibold">{{ $alumni->alumniProfile->tahun_lulus }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Professional Information -->
                @if($alumni->alumniProfile->pekerjaan_saat_ini || $alumni->alumniProfile->perusahaan)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">
                            <i class="fas fa-briefcase mr-2 text-green-600"></i>Informasi Pekerjaan
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($alumni->alumniProfile->pekerjaan_saat_ini)
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-user-tie text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Pekerjaan</p>
                                        <p class="text-gray-900 font-semibold">{{ $alumni->alumniProfile->pekerjaan_saat_ini }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($alumni->alumniProfile->perusahaan)
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-building text-orange-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Perusahaan</p>
                                        <p class="text-gray-900 font-semibold">{{ $alumni->alumniProfile->perusahaan }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Contact Information -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">
                        <i class="fas fa-address-card mr-2 text-indigo-600"></i>Informasi Kontak
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Email</p>
                                <a href="mailto:{{ $alumni->email }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                                    {{ $alumni->email }}
                                </a>
                            </div>
                        </div>

                        @if($alumni->alumniProfile->phone)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Telepon</p>
                                    <a href="tel:{{ $alumni->alumniProfile->phone }}" class="text-green-600 hover:text-green-700 font-semibold">
                                        {{ $alumni->alumniProfile->phone }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($alumni->alumniProfile->alamat)
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-red-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Alamat</p>
                                    <p class="text-gray-900">{{ $alumni->alumniProfile->alamat }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>Informasi Singkat
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">
                                {{ $alumni->alumniProfile->tahun_lulus ? (date('Y') - $alumni->alumniProfile->tahun_lulus) : 'N/A' }}
                            </div>
                            <div class="text-sm text-gray-600">Tahun Sejak Lulus</div>
                        </div>
                        
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-lg font-bold text-green-600">
                                {{ $alumni->created_at->format('M Y') }}
                            </div>
                            <div class="text-sm text-gray-600">Bergabung di Platform</div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                @if($alumni->alumniProfile->linkedin || $alumni->alumniProfile->instagram)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-share-alt mr-2 text-purple-600"></i>Media Sosial
                        </h3>
                        
                        <div class="space-y-3">
                            @if($alumni->alumniProfile->linkedin)
                                <a href="{{ $alumni->alumniProfile->linkedin }}" 
                                   target="_blank"
                                   class="flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                        <i class="fab fa-linkedin text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">LinkedIn</p>
                                        <p class="text-sm text-gray-600">Lihat profil profesional</p>
                                    </div>
                                    <i class="fas fa-external-link-alt text-blue-600"></i>
                                </a>
                            @endif

                            @if($alumni->alumniProfile->instagram)
                                <a href="https://instagram.com/{{ ltrim($alumni->alumniProfile->instagram, '@') }}" 
                                   target="_blank"
                                   class="flex items-center space-x-3 p-3 bg-pink-50 hover:bg-pink-100 rounded-lg transition-colors">
                                    <div class="w-10 h-10 bg-pink-600 rounded-lg flex items-center justify-center">
                                        <i class="fab fa-instagram text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Instagram</p>
                                        <p class="text-sm text-gray-600">{{ $alumni->alumniProfile->instagram }}</p>
                                    </div>
                                    <i class="fas fa-external-link-alt text-pink-600"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Connection Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-handshake mr-2 text-green-600"></i>Terhubung
                    </h3>
                    
                    <div class="space-y-3">
                        <a href="mailto:{{ $alumni->email }}" 
                           class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-envelope mr-2"></i>
                            Kirim Email
                        </a>
                        
                        @if($alumni->alumniProfile->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $alumni->alumniProfile->phone) }}" 
                               target="_blank"
                               class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fab fa-whatsapp mr-2"></i>
                                WhatsApp
                            </a>
                        @endif
                        
                        @if($alumni->alumniProfile->linkedin)
                            <a href="{{ $alumni->alumniProfile->linkedin }}" 
                               target="_blank"
                               class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                <i class="fab fa-linkedin mr-2"></i>
                                Connect LinkedIn
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Report Profile -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-flag mr-2 text-red-600"></i>Laporkan
                    </h3>
                    
                    <p class="text-sm text-gray-600 mb-4">
                        Jika Anda menemukan informasi yang tidak sesuai atau mencurigakan, silakan laporkan kepada admin.
                    </p>
                    
                    <button onclick="reportProfile()" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Laporkan Profil
                    </button>
                </div>
            </div>
        </div>
    @else
        <!-- No Profile Data -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-slash text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Profil Belum Lengkap</h3>
            <p class="text-gray-600 mb-4">Alumni ini belum melengkapi profil mereka.</p>
            <a href="{{ route('alumni.network') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Jaringan
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function reportProfile() {
        if (confirm('Apakah Anda yakin ingin melaporkan profil ini? Laporan akan dikirim ke admin untuk ditinjau.')) {
            // Here you would typically send an AJAX request to report the profile
            alert('Terima kasih! Laporan Anda telah dikirim ke admin dan akan ditinjau segera.');
        }
    }

    // Copy contact info to clipboard
    function copyToClipboard(text, type) {
        navigator.clipboard.writeText(text).then(function() {
            // Show temporary success message
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            toast.textContent = `${type} berhasil disalin!`;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 3000);
        });
    }

    // Add click handlers for copying contact info
    document.querySelectorAll('a[href^="mailto:"]').forEach(link => {
        link.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            copyToClipboard(this.textContent, 'Email');
        });
    });

    document.querySelectorAll('a[href^="tel:"]').forEach(link => {
        link.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            copyToClipboard(this.textContent, 'Nomor telepon');
        });
    });
</script>
@endpush
