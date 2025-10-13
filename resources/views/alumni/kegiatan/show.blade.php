@extends('layouts.alumni')

@section('title', $kegiatan->judul)
@section('page-title', 'Detail Kegiatan')
@section('page-description', 'Informasi lengkap tentang kegiatan alumni')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('alumni.kegiatan') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Image -->
        @if($kegiatan->gambar)
            <div class="aspect-video bg-gray-200 relative overflow-hidden">
                <img src="{{ asset('storage/' . $kegiatan->gambar) }}" 
                     alt="{{ $kegiatan->judul }}"
                     class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Content -->
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center space-x-3 mb-4">
                    @if($kegiatan->kategori)
                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            <i class="fas fa-tag mr-1"></i>
                            {{ ucfirst($kegiatan->kategori) }}
                        </span>
                    @endif
                    <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d F Y') }}
                    </span>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $kegiatan->judul }}</h1>
                
                <!-- Event Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    @if($kegiatan->lokasi)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-map-marker-alt mr-3 text-red-500"></i>
                            <span>{{ $kegiatan->lokasi }}</span>
                        </div>
                    @endif

                    @if($kegiatan->waktu_mulai)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-clock mr-3 text-green-500"></i>
                            <span>{{ \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') }} WIB</span>
                        </div>
                    @endif

                    @if($kegiatan->waktu_selesai)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-clock mr-3 text-blue-500"></i>
                            <span>Selesai: {{ \Carbon\Carbon::parse($kegiatan->waktu_selesai)->format('H:i') }} WIB</span>
                        </div>
                    @endif

                    @if($kegiatan->kapasitas)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-users mr-3 text-purple-500"></i>
                            <span>Kapasitas: {{ $kegiatan->kapasitas }} orang</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Deskripsi Kegiatan</h2>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($kegiatan->deskripsi)) !!}
                </div>
            </div>

            <!-- Additional Info -->
            @if($kegiatan->persyaratan || $kegiatan->contact_person)
                <div class="border-t border-gray-200 pt-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($kegiatan->persyaratan)
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Persyaratan</h3>
                                <div class="text-gray-700">
                                    {!! nl2br(e($kegiatan->persyaratan)) !!}
                                </div>
                            </div>
                        @endif

                        @if($kegiatan->contact_person)
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Contact Person</h3>
                                <div class="text-gray-700">
                                    {!! nl2br(e($kegiatan->contact_person)) !!}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Related Kegiatan -->
    @if($relatedKegiatan->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Kegiatan Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedKegiatan as $item)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                        @if($item->gambar)
                            <div class="aspect-video bg-gray-200 relative overflow-hidden">
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="aspect-video bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-white text-2xl"></i>
                            </div>
                        @endif

                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $item->judul }}</h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $item->deskripsi }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}
                                </span>
                                <a href="{{ route('alumni.kegiatan.show', $item->id) }}" 
                                   class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    Lihat Detail
                                </a>
                            </div>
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
