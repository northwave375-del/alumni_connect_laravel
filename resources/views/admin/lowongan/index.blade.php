@extends('layouts.admin')

@section('title', 'Lowongan Kerja')
@section('page-title', 'Lowongan Kerja')
@section('page-description', 'Kelola lowongan kerja untuk alumni')

@section('header-actions')
<a href="{{ route('admin.lowongan.create') }}" class="px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
    <i class="fas fa-plus mr-2"></i>Tambah Lowongan
</a>
@endsection

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('admin.lowongan.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari lowongan..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
        </div>

        <!-- Status Filter -->
        <div>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </div>

        <!-- Search Button -->
        <div>
            <button type="submit" class="w-full px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

<!-- Lowongan Cards -->
<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($lowongan as $item)
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all">
        <!-- Company Logo/Image -->
        <div class="h-32 bg-gradient-to-br from-gray-100 to-gray-200 relative overflow-hidden">
            @if($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" 
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-building text-3xl text-office-gray mb-2"></i>
                        <p class="text-office-gray text-xs">{{ $item->perusahaan }}</p>
                    </div>
                </div>
            @endif
            
            <!-- Status Badge -->
            <div class="absolute top-3 right-3">
                @if($item->status == 'active')
                    <span class="px-2 py-1 bg-green-500 text-white text-xs font-medium rounded-full shadow-md">
                        Active
                    </span>
                @else
                    <span class="px-2 py-1 bg-red-500 text-white text-xs font-medium rounded-full shadow-md">
                        Closed
                    </span>
                @endif
            </div>
        </div>
        
        <!-- Job Content -->
        <div class="p-6">
            <h3 class="text-lg font-semibold text-office-dark mb-2">
                {{ $item->judul }}
            </h3>
            <p class="text-office-blue font-medium mb-1">{{ $item->perusahaan }}</p>
            <p class="text-office-gray text-sm mb-3">{{ $item->lokasi }}</p>
            
            <div class="mb-4">
                <p class="text-office-gray text-sm line-clamp-3">
                    {{ Str::limit($item->deskripsi, 100) }}
                </p>
            </div>
            
            <!-- Job Details -->
            <div class="space-y-2 mb-4 text-sm">
                @if($item->gaji_min && $item->gaji_max)
                <div class="flex items-center text-office-gray">
                    <i class="fas fa-money-bill-wave mr-2 w-4"></i>
                    <span>Rp {{ number_format($item->gaji_min) }} - {{ number_format($item->gaji_max) }}</span>
                </div>
                @endif
                
                @if($item->deadline)
                <div class="flex items-center text-office-gray">
                    <i class="fas fa-calendar mr-2 w-4"></i>
                    <span>Deadline: {{ $item->deadline->format('d M Y') }}</span>
                </div>
                @endif
                
                <div class="flex items-center text-office-gray">
                    <i class="fas fa-user mr-2 w-4"></i>
                    <span>{{ $item->creator->name }}</span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex space-x-2">
                <a href="{{ route('admin.lowongan.show', $item->id) }}" class="flex-1 px-3 py-2 text-green-600 border border-green-600 rounded-lg hover:bg-green-50 text-sm font-medium transition-all text-center">
                    View
                </a>
                <a href="{{ route('admin.lowongan.edit', $item->id) }}" class="flex-1 px-3 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 text-sm font-medium transition-all text-center">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.lowongan.destroy', $item->id) }}" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-3 py-2 text-red-600 border border-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-all">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-12 text-center">
            <i class="fas fa-briefcase text-6xl text-office-gray mb-4"></i>
            <h3 class="text-xl font-semibold text-office-dark mb-2">Belum ada lowongan</h3>
            <p class="text-office-gray mb-4">Mulai tambahkan lowongan kerja untuk alumni.</p>
            <a href="{{ route('admin.lowongan.create') }}" class="inline-flex items-center px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all">
                <i class="fas fa-plus mr-2"></i>Tambah Lowongan
            </a>
        </div>
    </div>
    @endforelse
</div>

@if($lowongan->count() > 0)
<!-- Pagination -->
<div class="mt-8">
    {{ $lowongan->links() }}
</div>
@endif
@endsection
