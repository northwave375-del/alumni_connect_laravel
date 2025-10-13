@extends('layouts.admin')

@section('title', 'Berita')
@section('page-title', 'Berita')
@section('page-description', 'Kelola berita dan artikel SMK Bina Sriwijaya')

@section('header-actions')
<a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
    <i class="fas fa-plus mr-2"></i>Tambah Berita
</a>
@endsection

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('admin.berita.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari berita..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
        </div>

        <!-- Status Filter -->
        <div>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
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

<!-- Berita Table -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-office-dark">Daftar Berita ({{ $berita->total() }})</h3>
    </div>
    
    @if($berita->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($berita as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-office-dark">{{ Str::limit($item->judul, 50) }}</div>
                                <div class="text-sm text-office-gray">{{ Str::limit(strip_tags($item->konten), 80) }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-gray">
                            {{ $item->penulis->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->status == 'published')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Published
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-gray">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.berita.show', $item->id) }}" class="text-blue-600 hover:text-blue-900 font-medium">View</a>
                                <a href="{{ route('admin.berita.edit', $item->id) }}" class="text-green-600 hover:text-green-900 font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.berita.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-200">
            {{ $berita->links() }}
        </div>
    @else
        <div class="p-12 text-center">
            <i class="fas fa-newspaper text-6xl text-office-gray mb-4"></i>
            <h3 class="text-xl font-semibold text-office-dark mb-2">Belum ada berita</h3>
            <p class="text-office-gray mb-4">Mulai buat berita pertama untuk website alumni.</p>
            <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all">
                <i class="fas fa-plus mr-2"></i>Tambah Berita
            </a>
        </div>
    @endif
</div>
@endsection
