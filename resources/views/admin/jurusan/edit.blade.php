@extends('layouts.admin')

@section('title', 'Edit Jurusan')
@section('page-title', 'Edit Jurusan')
@section('page-description', 'Edit data jurusan - ' . $jurusan->nama_jurusan)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.jurusan.update', $jurusan->id) }}">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="nama_jurusan" class="block text-sm font-medium text-office-gray mb-2">
                        Nama Jurusan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_jurusan" name="nama_jurusan" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('nama_jurusan') border-red-500 @enderror"
                           placeholder="Contoh: Teknik Komputer dan Jaringan">
                    @error('nama_jurusan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kode_jurusan" class="block text-sm font-medium text-office-gray mb-2">
                        Kode Jurusan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="kode_jurusan" name="kode_jurusan" value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('kode_jurusan') border-red-500 @enderror"
                           placeholder="Contoh: TKJ" maxlength="10">
                    @error('kode_jurusan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-office-gray mt-1">Kode akan otomatis diubah menjadi huruf kapital</p>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-office-gray mb-2">
                        Deskripsi
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-office-blue focus:border-office-blue transition-all @error('deskripsi') border-red-500 @enderror"
                              placeholder="Deskripsi singkat tentang jurusan ini...">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                           {{ old('is_active', $jurusan->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 text-office-blue bg-gray-100 border-gray-300 rounded focus:ring-office-blue focus:ring-2">
                    <label for="is_active" class="ml-2 text-sm font-medium text-office-gray">
                        Aktifkan jurusan ini
                    </label>
                </div>

                <!-- Alumni Count Info -->
                @if($jurusan->alumniProfiles()->count() > 0)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <span class="text-sm text-blue-800">
                            Jurusan ini digunakan oleh <strong>{{ $jurusan->alumniProfiles()->count() }} alumni</strong>
                        </span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('admin.jurusan.index') }}" 
                   class="px-6 py-3 border border-gray-300 text-office-gray rounded-lg hover:bg-gray-50 font-medium transition-all">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-office-blue text-white rounded-lg hover:bg-blue-700 font-medium transition-all shadow-md hover:shadow-lg">
                    <i class="fas fa-save mr-2"></i>Update Jurusan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
