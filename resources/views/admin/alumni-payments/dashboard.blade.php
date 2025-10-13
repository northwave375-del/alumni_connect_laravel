@extends('layouts.admin')

@section('title', 'Dashboard Pembayaran Alumni')
@section('page-title', 'Dashboard Pembayaran Alumni')
@section('page-description', 'Analisis dan statistik pembayaran alumni')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                <i class="fas fa-home mr-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <div class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                <span class="ml-1 text-sm font-medium text-gray-500">Dashboard Pembayaran Alumni</span>
            </div>
        </li>
    </ol>
</nav>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Pembayaran -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg text-white p-6 hover:shadow-xl transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Pembayaran</p>
                <p class="text-3xl font-bold">{{ number_format($totalPayments) }}</p>
            </div>
            <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                <i class="fas fa-credit-card text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-blue-400 border-opacity-30">
            <a href="{{ route('admin.alumni-payments.index') }}" class="text-blue-100 hover:text-white text-sm flex items-center">
                Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Pembayaran Lunas -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg text-white p-6 hover:shadow-xl transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Pembayaran Lunas</p>
                <p class="text-3xl font-bold">{{ number_format($totalPaid) }}</p>
            </div>
            <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-green-400 border-opacity-30">
            <a href="{{ route('admin.alumni-payments.index', ['status' => 'Paid']) }}" class="text-green-100 hover:text-white text-sm flex items-center">
                Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Pending -->
    <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl shadow-lg text-white p-6 hover:shadow-xl transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm font-medium">Pending</p>
                <p class="text-3xl font-bold">{{ number_format($totalPending) }}</p>
            </div>
            <div class="bg-yellow-400 bg-opacity-30 rounded-full p-3">
                <i class="fas fa-clock text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-yellow-400 border-opacity-30">
            <a href="{{ route('admin.alumni-payments.index', ['status' => 'Pending']) }}" class="text-yellow-100 hover:text-white text-sm flex items-center">
                Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Terlambat -->
    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl shadow-lg text-white p-6 hover:shadow-xl transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-100 text-sm font-medium">Terlambat</p>
                <p class="text-3xl font-bold">{{ number_format($totalOverdue) }}</p>
            </div>
            <div class="bg-red-400 bg-opacity-30 rounded-full p-3">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-red-400 border-opacity-30">
            <a href="{{ route('admin.alumni-payments.index') }}" class="text-red-100 hover:text-white text-sm flex items-center">
                Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>

<!-- Total Amount Card -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg text-white p-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-indigo-100 text-sm font-medium mb-2">Total Jumlah Pembayaran (Lunas)</p>
                <p class="text-4xl font-bold">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
            </div>
            <div class="bg-indigo-400 bg-opacity-30 rounded-full p-4">
                <i class="fas fa-money-bill-wave text-4xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">
    <!-- Recent Payments -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list mr-2 text-blue-500"></i>
                Pembayaran Terbaru
            </h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alumni</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentPayments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $payment->alumni->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $payment->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ Str::limit($payment->payment_type, 20) }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $payment->formatted_amount }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $payment->status_badge }}">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                    <p>Belum ada pembayaran</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6 text-center">
                <a href="{{ route('admin.alumni-payments.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Semua Pembayaran
                </a>
            </div>
        </div>
    </div>

    <!-- Monthly Statistics Chart -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar mr-2 text-green-500"></i>
                Statistik Bulanan {{ date('Y') }}
            </h3>
        </div>
        <div class="p-6">
            <canvas id="monthlyChart" width="100%" height="300"></canvas>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>
            Aksi Cepat
        </h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.alumni-payments.create') }}" class="group bg-blue-50 hover:bg-blue-100 border-2 border-blue-200 hover:border-blue-300 rounded-xl p-6 text-center transition-all">
                <div class="bg-blue-500 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-blue-900 mb-1">Tambah Pembayaran</h4>
                <p class="text-sm text-blue-600">Buat pembayaran baru</p>
            </a>
            
            <a href="{{ route('admin.alumni-payments.index', ['status' => 'Pending']) }}" class="group bg-yellow-50 hover:bg-yellow-100 border-2 border-yellow-200 hover:border-yellow-300 rounded-xl p-6 text-center transition-all">
                <div class="bg-yellow-500 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-clock text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-yellow-900 mb-1">Pembayaran Pending</h4>
                <p class="text-sm text-yellow-600">Lihat yang menunggu</p>
            </a>
            
            <a href="{{ route('admin.alumni-payments.index', ['status' => 'Paid']) }}" class="group bg-green-50 hover:bg-green-100 border-2 border-green-200 hover:border-green-300 rounded-xl p-6 text-center transition-all">
                <div class="bg-green-500 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-green-900 mb-1">Pembayaran Lunas</h4>
                <p class="text-sm text-green-600">Lihat yang sudah lunas</p>
            </a>
            
            <a href="{{ route('admin.alumni.index') }}" class="group bg-purple-50 hover:bg-purple-100 border-2 border-purple-200 hover:border-purple-300 rounded-xl p-6 text-center transition-all">
                <div class="bg-purple-500 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <h4 class="font-semibold text-purple-900 mb-1">Kelola Alumni</h4>
                <p class="text-sm text-purple-600">Manajemen data alumni</p>
            </a>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Statistics Chart
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    const monthlyData = @json($monthlyStats);
    
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const counts = new Array(12).fill(0);
    const amounts = new Array(12).fill(0);
    
    monthlyData.forEach(item => {
        counts[item.month - 1] = item.count;
        amounts[item.month - 1] = item.total;
    });
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Jumlah Pembayaran',
                data: counts,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                yAxisID: 'y'
            }, {
                label: 'Total Amount (Juta)',
                data: amounts.map(amount => amount / 1000000),
                type: 'line',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Jumlah Pembayaran'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Total Amount (Juta)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
</script>
@endpush
@endsection
