@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-description', 'Sistem Informasi Alumni SMK Bina Sriwijaya Palembang')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <!-- Total Alumni Card -->
        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 p-6 group">
            <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">Total Alumni</p>
                    <p class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_alumni'] }}</p>
                    <p class="text-sm text-gray-500">Terdaftar dalam sistem</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 ml-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Lowongan Aktif Card -->
        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 p-6 group">
            <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">Lowongan Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['lowongan_aktif'] }}</p>
                    <p class="text-sm text-gray-500">Tersedia saat ini</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0 ml-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-briefcase text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Galeri Card -->
        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 p-6 group">
            <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">Galeri</p>
                    <p class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['galeri'] }}</p>
                    <p class="text-sm text-gray-500">Foto tersimpan</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0 ml-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-images text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Diskusi Aktif Card -->
        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 p-6 group">
            <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">Diskusi Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['diskusi_aktif'] }}</p>
                    <p class="text-sm text-gray-500">Forum diskusi</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center flex-shrink-0 ml-4 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-comments text-white text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Statistics Alumni Section -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Statistik Alumni</h3>
                        <p class="text-sm text-gray-500 mt-1">Analisis data alumni berdasarkan status dan verifikasi</p>
                    </div>
                    <div class="flex items-center text-sm text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
                        <i class="fas fa-chart-pie mr-2"></i>
                        Data Terkini
                    </div>
                </div>
            
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Status Alumni Chart -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-gray-800">Status Alumni</h4>
                            <span class="text-sm text-gray-600 bg-blue-50 px-3 py-1 rounded-full font-medium">
                                Total: {{ array_sum($alumni_stats ?? []) }}
                            </span>
                        </div>
                    
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl border border-blue-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-blue-500 rounded-full mr-4"></div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Bekerja</span>
                                        <p class="text-xs text-gray-600">Alumni yang sudah bekerja</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-blue-600">{{ $alumni_stats['bekerja'] ?? 0 }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border border-green-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-green-500 rounded-full mr-4"></div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Kuliah</span>
                                        <p class="text-xs text-gray-600">Alumni yang melanjutkan studi</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-green-600">{{ $alumni_stats['kuliah'] ?? 0 }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl border border-purple-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-purple-500 rounded-full mr-4"></div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Wirausaha</span>
                                        <p class="text-xs text-gray-600">Alumni yang berwirausaha</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-purple-600">{{ $alumni_stats['wirausaha'] ?? 0 }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-red-500 rounded-full mr-4"></div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Mencari Kerja</span>
                                        <p class="text-xs text-gray-600">Alumni yang sedang mencari kerja</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-red-600">{{ $alumni_stats['mencari_kerja'] ?? 0 }}</span>
                            </div>
                        </div>
                    
                        <!-- Alumni Status Chart -->
                        <div class="mt-8 bg-white rounded-xl border border-blue-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h5 class="text-md font-semibold text-gray-800">Diagram Status Alumni</h5>
                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="fas fa-chart-pie mr-1"></i>
                                    <span>Interactive Chart</span>
                                </div>
                            </div>
                            <div class="relative h-64">
                                <canvas id="alumniStatusChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Status Verifikasi -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-gray-800">Status Verifikasi</h4>
                            <span class="text-sm text-gray-600 bg-green-50 px-3 py-1 rounded-full font-medium">
                                Total: {{ array_sum($verification_stats ?? []) }}
                            </span>
                        </div>
                    
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border border-green-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-500 mr-4 text-lg"></i>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Verified</span>
                                        <p class="text-xs text-gray-600">Alumni terverifikasi</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-green-600">{{ $verification_stats['verified'] ?? 0 }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl border border-yellow-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-yellow-500 mr-4 text-lg"></i>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Pending</span>
                                        <p class="text-xs text-gray-600">Menunggu verifikasi</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-yellow-600">{{ $verification_stats['pending'] ?? 0 }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200 hover:shadow-md transition-all duration-200">
                                <div class="flex items-center">
                                    <i class="fas fa-times-circle text-red-500 mr-4 text-lg"></i>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-800">Rejected</span>
                                        <p class="text-xs text-gray-600">Verifikasi ditolak</p>
                                    </div>
                                </div>
                                <span class="text-lg font-bold text-red-600">{{ $verification_stats['rejected'] ?? 0 }}</span>
                            </div>
                        </div>
                    
                        <!-- Verification Status Chart -->
                        <div class="mt-8 bg-white rounded-xl border border-green-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h5 class="text-md font-semibold text-gray-800">Diagram Verifikasi</h5>
                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="fas fa-chart-bar mr-1"></i>
                                    <span>Interactive Chart</span>
                                </div>
                            </div>
                            <div class="relative h-64">
                                <canvas id="verificationStatusChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alumni Terbaru -->
        <div class="xl:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Alumni Terbaru</h3>
                        <p class="text-sm text-gray-500 mt-1">Alumni yang baru mendaftar</p>
                    </div>
                    <a href="{{ route('admin.alumni.index') }}" class="flex items-center text-sm text-blue-600 hover:text-blue-700 font-medium bg-blue-50 px-3 py-2 rounded-lg hover:bg-blue-100 transition-colors">
                        Lihat Semua
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            
                <div class="space-y-4">
                    @forelse($recent_alumni as $alumni)
                    <div class="flex items-start space-x-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-blue-50 hover:to-blue-100 rounded-xl transition-all duration-200 border border-gray-200 hover:border-blue-200 hover:shadow-md">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-white text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate mb-1">{{ $alumni->name }}</p>
                            <p class="text-xs text-gray-600 truncate mb-3">{{ $alumni->alumniProfile->jurusan ?? 'Alumni' }}</p>
                            <div class="flex items-center justify-between">
                                @if($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'verified')
                                    <span class="inline-flex items-center text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full font-medium">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Verified
                                    </span>
                                @elseif($alumni->alumniProfile && $alumni->alumniProfile->status_verifikasi == 'rejected')
                                    <span class="inline-flex items-center text-xs px-2 py-1 bg-red-100 text-red-800 rounded-full font-medium">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Rejected
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full font-medium">
                                        <i class="fas fa-clock mr-1"></i>
                                        Pending
                                    </span>
                                @endif
                                <span class="text-xs text-gray-500 font-medium">{{ $alumni->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-16">
                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Alumni Terbaru</h4>
                        <p class="text-gray-500 text-sm mb-6">Tidak ada alumni yang mendaftar baru-baru ini</p>
                        <a href="{{ route('admin.alumni.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Alumni
                        </a>
                    </div>
                    @endforelse
                </div>
                
                @if(isset($recent_alumni) && $recent_alumni->count() > 0)
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">
                            Menampilkan {{ $recent_alumni->count() }} dari total alumni terbaru
                        </span>
                        <a href="{{ route('admin.alumni.index') }}" class="flex items-center text-sm text-blue-600 hover:text-blue-700 font-medium">
                            Kelola Alumni
                            <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Alumni Status Chart (Pie Chart)
    const alumniStatusCtx = document.getElementById('alumniStatusChart').getContext('2d');
    const alumniStatusChart = new Chart(alumniStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Bekerja', 'Kuliah', 'Wirausaha', 'Mencari Kerja'],
            datasets: [{
                data: [
                    {{ $alumni_stats['bekerja'] ?? 0 }},
                    {{ $alumni_stats['kuliah'] ?? 0 }},
                    {{ $alumni_stats['wirausaha'] ?? 0 }},
                    {{ $alumni_stats['mencari_kerja'] ?? 0 }}
                ],
                backgroundColor: [
                    '#3B82F6', // Blue for Bekerja
                    '#10B981', // Green for Kuliah
                    '#8B5CF6', // Purple for Wirausaha
                    '#EF4444'  // Red for Mencari Kerja
                ],
                borderColor: [
                    '#2563EB',
                    '#059669',
                    '#7C3AED',
                    '#DC2626'
                ],
                borderWidth: 2,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12,
                            family: 'Inter, sans-serif'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed * 100) / total).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '60%',
            animation: {
                animateRotate: true,
                duration: 1000
            }
        }
    });

    // Verification Status Chart (Bar Chart)
    const verificationStatusCtx = document.getElementById('verificationStatusChart').getContext('2d');
    const verificationStatusChart = new Chart(verificationStatusCtx, {
        type: 'bar',
        data: {
            labels: ['Verified', 'Pending', 'Rejected'],
            datasets: [{
                label: 'Jumlah Alumni',
                data: [
                    {{ $verification_stats['verified'] ?? 0 }},
                    {{ $verification_stats['pending'] ?? 0 }},
                    {{ $verification_stats['rejected'] ?? 0 }}
                ],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)', // Green for Verified
                    'rgba(245, 158, 11, 0.8)',  // Yellow for Pending
                    'rgba(239, 68, 68, 0.8)'    // Red for Rejected
                ],
                borderColor: [
                    '#10B981',
                    '#F59E0B',
                    '#EF4444'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' alumni';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: {
                            family: 'Inter, sans-serif'
                        }
                    },
                    grid: {
                        color: 'rgba(156, 163, 175, 0.2)'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Inter, sans-serif'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    });

    // Add hover effects
    alumniStatusChart.canvas.addEventListener('mousemove', function(e) {
        const points = alumniStatusChart.getElementsAtEventForMode(e, 'nearest', { intersect: true }, true);
        if (points.length) {
            e.target.style.cursor = 'pointer';
        } else {
            e.target.style.cursor = 'default';
        }
    });

    verificationStatusChart.canvas.addEventListener('mousemove', function(e) {
        const points = verificationStatusChart.getElementsAtEventForMode(e, 'nearest', { intersect: true }, true);
        if (points.length) {
            e.target.style.cursor = 'pointer';
        } else {
            e.target.style.cursor = 'default';
        }
    });
});
</script>
@endpush

@endsection
