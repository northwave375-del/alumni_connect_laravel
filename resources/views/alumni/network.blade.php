@extends('layouts.alumni')

@section('title', 'Jaringan Alumni')
@section('page-title', 'Jaringan Alumni')
@section('page-description', 'Temukan dan terhubung dengan sesama alumni SMK Bina Sriwijaya')

@section('content')
<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('alumni.network') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-1"></i>Cari Alumni
                </label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Nama, email, jurusan, atau perusahaan...">
            </div>

            <!-- Graduation Year Filter -->
            <div>
                <label for="tahun_lulus" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar mr-1"></i>Tahun Lulus
                </label>
                <select id="tahun_lulus" 
                        name="tahun_lulus" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Tahun</option>
                    @foreach($graduationYears as $year)
                        <option value="{{ $year }}" {{ request('tahun_lulus') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Major Filter -->
            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-graduation-cap mr-1"></i>Jurusan
                </label>
                <select id="jurusan" 
                        name="jurusan" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Jurusan</option>
                    @foreach($majors as $major)
                        <option value="{{ $major }}" {{ request('jurusan') == $major ? 'selected' : '' }}>
                            {{ $major }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status_alumni" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-briefcase mr-1"></i>Status
                </label>
                <select id="status_alumni" 
                        name="status_alumni" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Status</option>
                    <option value="bekerja" {{ request('status_alumni') == 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                    <option value="kuliah" {{ request('status_alumni') == 'kuliah' ? 'selected' : '' }}>Kuliah</option>
                    <option value="wirausaha" {{ request('status_alumni') == 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                    <option value="mencari_kerja" {{ request('status_alumni') == 'mencari_kerja' ? 'selected' : '' }}>Mencari Kerja</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Cari
                </button>
                
                @if(request()->hasAny(['search', 'tahun_lulus', 'jurusan', 'status_alumni', 'verification']))
                    <a href="{{ route('alumni.network') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="text-sm text-gray-600">
                Menampilkan {{ $alumni->count() }} dari {{ $alumni->total() }} alumni
            </div>
        </div>
    </form>
</div>

<!-- Alumni Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($alumni as $alumnus)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
            <!-- Profile Header -->
            <div class="text-center mb-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-user text-white text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-900 text-lg">{{ $alumnus->name }}</h3>
                <p class="text-gray-600 text-sm">{{ $alumnus->email }}</p>
            </div>

            <!-- Profile Info -->
            <div class="space-y-3 mb-4">
                @if($alumnus->alumniProfile)
                    @if($alumnus->alumniProfile->jurusan)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-graduation-cap mr-2 text-blue-500 w-4"></i>
                            <span>{{ $alumnus->alumniProfile->jurusan }}</span>
                        </div>
                    @endif

                    @if($alumnus->alumniProfile->tahun_lulus)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-calendar mr-2 text-green-500 w-4"></i>
                            <span>Lulus {{ $alumnus->alumniProfile->tahun_lulus }}</span>
                        </div>
                    @endif

                    @if($alumnus->alumniProfile->status_alumni)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-briefcase mr-2 text-purple-500 w-4"></i>
                            <span>{{ ucfirst(str_replace('_', ' ', $alumnus->alumniProfile->status_alumni)) }}</span>
                        </div>
                    @endif

                    @if($alumnus->alumniProfile->perusahaan)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-building mr-2 text-orange-500 w-4"></i>
                            <span>{{ $alumnus->alumniProfile->perusahaan }}</span>
                        </div>
                    @endif

                    @if($alumnus->alumniProfile->pekerjaan_saat_ini)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user-tie mr-2 text-indigo-500 w-4"></i>
                            <span>{{ $alumnus->alumniProfile->pekerjaan_saat_ini }}</span>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Status Badges -->
            <div class="flex items-center justify-between mb-4">
                @if($alumnus->alumniProfile && $alumnus->alumniProfile->status_verifikasi == 'verified')
                    <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                        <i class="fas fa-check-circle mr-1"></i>
                        Verified
                    </span>
                @elseif($alumnus->alumniProfile && $alumnus->alumniProfile->status_verifikasi == 'rejected')
                    <span class="inline-flex items-center px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                        <i class="fas fa-times-circle mr-1"></i>
                        Rejected
                    </span>
                @else
                    <span class="inline-flex items-center px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                        <i class="fas fa-clock mr-1"></i>
                        Pending
                    </span>
                @endif

                <span class="text-xs text-gray-500">
                    {{ $alumnus->created_at->diffForHumans() }}
                </span>
            </div>

            <!-- Social Links -->
            @if($alumnus->alumniProfile && ($alumnus->alumniProfile->linkedin || $alumnus->alumniProfile->instagram))
                <div class="flex items-center justify-center space-x-3 mb-4 pt-3 border-t border-gray-100">
                    @if($alumnus->alumniProfile->linkedin)
                        <a href="{{ $alumnus->alumniProfile->linkedin }}" 
                           target="_blank"
                           class="text-blue-600 hover:text-blue-700 transition-colors">
                            <i class="fab fa-linkedin text-lg"></i>
                        </a>
                    @endif

                    @if($alumnus->alumniProfile->instagram)
                        <a href="https://instagram.com/{{ ltrim($alumnus->alumniProfile->instagram, '@') }}" 
                           target="_blank"
                           class="text-pink-600 hover:text-pink-700 transition-colors">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                    @endif
                </div>
            @endif

            <!-- Action Button -->
            <div class="text-center">
                <a href="{{ route('alumni.network.show', $alumnus->id) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Profil
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada alumni ditemukan</h3>
                <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian atau filter Anda</p>
                <a href="{{ route('alumni.network') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-refresh mr-2"></i>
                    Reset Pencarian
                </a>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($alumni->hasPages())
    <div class="mt-8">
        {{ $alumni->appends(request()->query())->links() }}
    </div>
@endif

<!-- Statistics Summary -->
<div class="mt-8 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-100">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
        <div>
            <div class="text-2xl font-bold text-blue-600">{{ $alumni->total() }}</div>
            <div class="text-sm text-gray-600">Total Alumni</div>
        </div>
        <div>
            <div class="text-2xl font-bold text-purple-600">
                {{ $graduationYears->count() }}
            </div>
            <div class="text-sm text-gray-600">Angkatan</div>
        </div>
        <div>
            <div class="text-2xl font-bold text-orange-600">
                {{ $majors->count() }}
            </div>
            <div class="text-sm text-gray-600">Jurusan</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.querySelectorAll('select[name="tahun_lulus"], select[name="jurusan"], select[name="status_alumni"]').forEach(function(select) {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Search with debounce
    let searchTimeout;
    document.getElementById('search').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            // Auto-submit after 1 second of no typing
            // this.form.submit();
        }, 1000);
    });
</script>
@endpush
