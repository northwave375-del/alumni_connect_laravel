@extends('layouts.admin')

@section('title', 'Data Alumni')
@section('page-title', 'Data Alumni')
@section('page-description', 'Kelola data alumni SMK Bina Sriwijaya')

@section('header-actions')
<a href="{{ route('admin.alumni.create') }}" class="px-4 py-2 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
    <i class="fas fa-plus mr-2"></i>Tambah Alumni
</a>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Total Alumni</p>
                <p class="text-3xl font-bold text-office-dark">{{ $alumni->total() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Lowongan Aktif</p>
                <p class="text-3xl font-bold text-office-dark">0</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-briefcase text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Galeri</p>
                <p class="text-3xl font-bold text-office-dark">0</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-images text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-office-gray">Diskusi aktif</p>
                <p class="text-3xl font-bold text-office-dark">0</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-comments text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-8">
    <form method="GET" action="{{ route('admin.alumni.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search Input -->
        <div>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari berdasarkan nama..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
        </div>

        <!-- Status Filter -->
        <div>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
                <option value="">Semua Status</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <!-- Jurusan Filter -->
        <div>
            <select name="jurusan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all">
                <option value="">Semua Jurusan</option>
                @foreach($jurusan_list as $jurusan)
                <option value="{{ $jurusan }}" {{ request('jurusan') == $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                @endforeach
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

<!-- Alumni Table -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-office-dark">Tabel Data Alumni ({{ $alumni->total() }})</h3>
    </div>
    
    @if($alumni->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Angkatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Alumni</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Verifikasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">tanggal Daftar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-80">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($alumni as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-dark">
                            {{ $item->alumniProfile->nim ?? '00000' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-office-dark">{{ $item->alumniProfile->nama_lengkap ?? $item->name }}</div>
                                <div class="text-sm text-office-gray">{{ $item->email }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-gray">
                            {{ $item->alumniProfile->jurusan ?? 'xxxxx' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-gray">
                            {{ $item->alumniProfile->tahun_lulus ?? 'xxxx' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-gray">
                            {{ $item->alumniProfile->status_alumni ?? 'xxxxxxxx' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->verification_status == 'verified')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Verified
                                </span>
                            @elseif($item->verification_status == 'pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>
                                    Pending
                                </span>
                            @elseif($item->verification_status == 'rejected')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Rejected
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-office-gray">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <!-- Desktop View -->
                            <div class="hidden lg:flex items-center space-x-2">
                                <!-- View Button -->
                                <a href="{{ route('admin.alumni.show', $item->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-100 text-blue-700 text-xs font-medium rounded-md hover:bg-blue-200 transition-all duration-200"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye mr-1"></i>
                                    View
                                </a>
                                
                                <!-- Edit Button -->
                                <a href="{{ route('admin.alumni.edit', $item->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 text-xs font-medium rounded-md hover:bg-green-200 transition-all duration-200"
                                   title="Edit Data">
                                    <i class="fas fa-edit mr-1"></i>
                                    Edit
                                </a>
                                
                                <!-- Quick Verification Actions -->
                                @if($item->verification_status == 'verified')
                                    <button type="button" 
                                            class="inline-flex items-center px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-md hover:bg-yellow-200 transition-all duration-200"
                                            title="Set to Pending"
                                            onclick="updateVerificationStatus('{{ $item->id }}', 'pending')">
                                        <i class="fas fa-clock mr-1"></i>
                                        Set Pending
                                    </button>
                                @elseif($item->verification_status == 'pending')
                                    <button type="button" 
                                            class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 text-xs font-medium rounded-md hover:bg-green-200 transition-all duration-200"
                                            title="Verify Alumni"
                                            onclick="updateVerificationStatus('{{ $item->id }}', 'verified')">
                                        <i class="fas fa-check mr-1"></i>
                                        Verify
                                    </button>
                                @else
                                    <button type="button" 
                                            class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 text-xs font-medium rounded-md hover:bg-green-200 transition-all duration-200"
                                            title="Verify Alumni"
                                            onclick="updateVerificationStatus('{{ $item->id }}', 'verified')">
                                        <i class="fas fa-redo mr-1"></i>
                                        Re-verify
                                    </button>
                                @endif
                                
                                <!-- Delete Button -->
                                <form method="POST" action="{{ route('admin.alumni.destroy', $item->id) }}" class="inline" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus alumni ini? Data yang dihapus tidak dapat dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded-md hover:bg-red-200 transition-all duration-200"
                                            title="Hapus Alumni">
                                        <i class="fas fa-trash mr-1"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                            
                            <!-- Mobile View - Dropdown -->
                            <div class="lg:hidden relative">
                                <button type="button" 
                                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-office-blue"
                                        onclick="toggleDropdown('dropdown-{{ $item->id }}')">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                
                                <div id="dropdown-{{ $item->id }}" class="hidden absolute right-0 z-10 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                                    <div class="py-1">
                                        <a href="{{ route('admin.alumni.show', $item->id) }}" 
                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-eye mr-2 text-blue-500"></i>
                                            Lihat Detail
                                        </a>
                                        <a href="{{ route('admin.alumni.edit', $item->id) }}" 
                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-edit mr-2 text-green-500"></i>
                                            Edit Data
                                        </a>
                                        @if($item->alumniProfile && $item->alumniProfile->status_verifikasi == 'verified')
                                            <form method="POST" action="{{ route('admin.alumni.quick-verification', $item->id) }}" class="block">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="verification_status" value="pending">
                                                <button type="submit" 
                                                        class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                        onclick="return confirm('Ubah status verifikasi ke Pending?')">
                                                    <i class="fas fa-clock mr-2 text-yellow-500"></i>
                                                    Set Pending
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.alumni.quick-verification', $item->id) }}" class="block">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="verification_status" value="verified">
                                                <button type="submit" 
                                                        class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                        onclick="return confirm('Verifikasi alumni ini?')">
                                                    <i class="fas fa-check mr-2 text-green-500"></i>
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.alumni.destroy', $item->id) }}" class="block" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus alumni ini? Data yang dihapus tidak dapat dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-trash mr-2 text-red-500"></i>
                                                Hapus Alumni
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-200">
            {{ $alumni->links() }}
        </div>
    @else
        <div class="p-12 text-center">
            <i class="fas fa-users text-6xl text-office-gray mb-4"></i>
            <h3 class="text-xl font-semibold text-office-dark mb-2">Belum ada data alumni</h3>
            <p class="text-office-gray mb-4">Data alumni akan ditampilkan di sini setelah ada yang mendaftar.</p>
            <a href="{{ route('admin.alumni.create') }}" class="inline-flex items-center px-6 py-3 bg-office-blue text-white font-medium rounded-lg hover:bg-blue-700 transition-all">
                <i class="fas fa-plus mr-2"></i>Tambah Alumni
            </a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function toggleDropdown(dropdownId) {
    // Close all other dropdowns first
    document.querySelectorAll('[id^="dropdown-"]').forEach(function(dropdown) {
        if (dropdown.id !== dropdownId) {
            dropdown.classList.add('hidden');
        }
    });
    
    // Toggle the clicked dropdown
    const dropdown = document.getElementById(dropdownId);
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const isDropdownButton = event.target.closest('button[onclick^="toggleDropdown"]');
    const isDropdownContent = event.target.closest('[id^="dropdown-"]');
    
    if (!isDropdownButton && !isDropdownContent) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(function(dropdown) {
            dropdown.classList.add('hidden');
        });
    }
});

// Quick verification status update
function updateVerificationStatus(alumniId, status) {
    const confirmMessage = status === 'verified' 
        ? 'Verifikasi alumni ini?' 
        : 'Ubah status ke pending?';
    
    if (!confirm(confirmMessage)) {
        return;
    }
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/alumni/${alumniId}/quick-verification`;
    
    // CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    form.appendChild(csrfInput);
    
    // Method override for PATCH
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'PATCH';
    form.appendChild(methodInput);
    
    // Status input
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'verification_status';
    statusInput.value = status;
    form.appendChild(statusInput);
    
    // Submit form
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection
