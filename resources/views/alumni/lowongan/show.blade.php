@extends('layouts.alumni')

@section('title', $lowongan->judul . ' - ' . $lowongan->perusahaan)
@section('page-title', 'Detail Lowongan')
@section('page-description', 'Informasi lengkap tentang lowongan kerja')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('alumni.lowongan') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Lowongan
        </a>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $lowongan->judul }}</h1>
                    <p class="text-xl text-blue-600 font-semibold mb-2">{{ $lowongan->perusahaan }}</p>
                    <div class="flex items-center text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                        <span>{{ $lowongan->lokasi }}</span>
                    </div>
                </div>
                <div class="text-right">
                    @if($lowongan->tipe_pekerjaan)
                        <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full mb-2">
                            {{ ucfirst(str_replace('-', ' ', $lowongan->tipe_pekerjaan)) }}
                        </span>
                    @endif
                    @if($lowongan->deadline)
                        <div class="text-sm text-red-600">
                            <i class="fas fa-calendar-times mr-1"></i>
                            Deadline: {{ \Carbon\Carbon::parse($lowongan->deadline)->format('d F Y') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 p-4 bg-gray-50 rounded-lg">
                @if($lowongan->gaji_min && $lowongan->gaji_max)
                    <div class="text-center">
                        <i class="fas fa-money-bill-wave text-green-500 text-xl mb-2"></i>
                        <p class="text-sm text-gray-600">Gaji</p>
                        <p class="font-semibold">Rp {{ number_format($lowongan->gaji_min) }} - {{ number_format($lowongan->gaji_max) }}</p>
                    </div>
                @elseif($lowongan->gaji_min)
                    <div class="text-center">
                        <i class="fas fa-money-bill-wave text-green-500 text-xl mb-2"></i>
                        <p class="text-sm text-gray-600">Gaji</p>
                        <p class="font-semibold">Mulai Rp {{ number_format($lowongan->gaji_min) }}</p>
                    </div>
                @endif

                @if($lowongan->pengalaman_min)
                    <div class="text-center">
                        <i class="fas fa-user-tie text-blue-500 text-xl mb-2"></i>
                        <p class="text-sm text-gray-600">Pengalaman</p>
                        <p class="font-semibold">Min. {{ $lowongan->pengalaman_min }} tahun</p>
                    </div>
                @endif

                @if($lowongan->pendidikan_min)
                    <div class="text-center">
                        <i class="fas fa-graduation-cap text-purple-500 text-xl mb-2"></i>
                        <p class="text-sm text-gray-600">Pendidikan</p>
                        <p class="font-semibold">{{ $lowongan->pendidikan_min }}</p>
                    </div>
                @endif

                <div class="text-center">
                    <i class="fas fa-clock text-orange-500 text-xl mb-2"></i>
                    <p class="text-sm text-gray-600">Diposting</p>
                    <p class="font-semibold">{{ $lowongan->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <!-- Job Description -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Deskripsi Pekerjaan</h2>
            <div class="prose max-w-none text-gray-700">
                {!! nl2br(e($lowongan->deskripsi)) !!}
            </div>
        </div>

        <!-- Requirements -->
        @if($lowongan->persyaratan)
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Persyaratan</h2>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($lowongan->persyaratan)) !!}
                </div>
            </div>
        @endif

        <!-- Benefits -->
        @if($lowongan->benefit)
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Benefit & Fasilitas</h2>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($lowongan->benefit)) !!}
                </div>
            </div>
        @endif

        <!-- Contact Info -->
        @if($lowongan->contact_person || $lowongan->email_contact)
            <div class="border-t border-gray-200 pt-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Kontak</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($lowongan->contact_person)
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Contact Person</p>
                            <p class="font-medium">{{ $lowongan->contact_person }}</p>
                        </div>
                    @endif
                    @if($lowongan->email_contact)
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Email</p>
                            <p class="font-medium">{{ $lowongan->email_contact }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Apply Button -->
        <div class="text-center">
            @if($lowongan->link_apply)
                <a href="{{ $lowongan->link_apply }}" 
                   target="_blank"
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Lamar Sekarang
                </a>
            @else
                <p class="text-gray-600">Silakan hubungi contact person untuk melamar posisi ini.</p>
            @endif
        </div>
    </div>

    <!-- Related Lowongan -->
    @if($relatedLowongan->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Lowongan Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedLowongan as $item)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-200">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $item->judul }}</h3>
                        <p class="text-blue-600 font-medium text-sm mb-2">{{ $item->perusahaan }}</p>
                        <div class="flex items-center text-sm text-gray-600 mb-3">
                            <i class="fas fa-map-marker-alt mr-1 text-red-500"></i>
                            <span>{{ $item->lokasi }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                {{ $item->created_at->diffForHumans() }}
                            </span>
                            <a href="{{ route('alumni.lowongan.show', $item->id) }}" 
                               class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
