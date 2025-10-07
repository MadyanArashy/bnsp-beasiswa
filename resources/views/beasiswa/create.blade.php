@extends("layouts.app")

@section("title", "Tambah Beasiswa Baru")

@section("content")
<div class="max-w-3xl mx-auto">
    <!-- Header section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Beasiswa Baru</h1>
                <p class="text-gray-600">Lengkapi formulir untuk menambahkan beasiswa baru</p>
            </div>
            <a href="{{ route('beasiswa.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <!-- Form card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Card header with gradient -->
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-6">
            <h2 class="text-2xl font-bold text-white">Form Beasiswa</h2>
            <p class="text-amber-50 mt-1">Isi semua informasi beasiswa dengan lengkap</p>
        </div>

        <form action="{{ route('beasiswa.store') }}" method="POST" class="px-6 py-8">
            @csrf

            <div class="space-y-6">
                <!-- Nama Beasiswa -->
                <div class="form-group">
                    <label for="namaInput" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Beasiswa <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nama"
                           id="namaInput"
                           value="{{ old('nama') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('nama') border-red-500 @enderror"
                           placeholder="Contoh: Beasiswa Prestasi Akademik 2025"
                           required>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('nama') }}</p>
                    @enderror
                </div>

                <!-- Gelar -->
                <div class="form-group">
                    <label for="gelarInput" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenjang Pendidikan <span class="text-red-500">*</span>
                    </label>
                    <select name="gelar"
                            id="gelarInput"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('gelar') border-red-500 @enderror"
                            required>
                        <option value="" selected disabled>-- Pilih Jenjang --</option>
                        <option value="SMA/K" {{ old('gelar') == 'SMA/K' ? 'selected' : '' }}>SMA/Sederajat</option>
                        <option value="D1" {{ old('gelar') == 'D1' ? 'selected' : '' }}>D1 (Diploma 1)</option>
                        <option value="D2" {{ old('gelar') == 'D2' ? 'selected' : '' }}>D2 (Diploma 2)</option>
                        <option value="D3" {{ old('gelar') == 'D3' ? 'selected' : '' }}>D3 (Diploma 3)</option>
                        <option value="D4" {{ old('gelar') == 'D4' ? 'selected' : '' }}>D4 (Diploma 4)</option>
                        <option value="S1" {{ old('gelar') == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                        <option value="S2" {{ old('gelar') == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                        <option value="S3" {{ old('gelar') == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                        <option value="Profesi" {{ old('gelar') == 'Profesi' ? 'selected' : '' }}>Profesi</option>
                        <option value="Sp-1" {{ old('gelar') == 'Sp-1' ? 'selected' : '' }}>Sp-1 (Spesialis 1)</option>
                        <option value="Sp-2" {{ old('gelar') == 'Sp-2' ? 'selected' : '' }}>Sp-2 (Spesialis 2)</option>
                        <option value="Sertifikasi" {{ old('gelar') == 'Sertifikasi' ? 'selected' : '' }}>Sertifikasi</option>
                    </select>
                    @error('gelar')
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('gelar') }}</p>
                    @enderror
                </div>

                <!-- Tipe Beasiswa -->
                <div class="form-group">
                    <label for="tipeInput" class="block text-sm font-medium text-gray-700 mb-2">
                        Tipe Beasiswa <span class="text-red-500">*</span>
                    </label>
                    <select name="tipe"
                            id="tipeInput"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('tipe') border-red-500 @enderror"
                            required>
                        <option value="" selected disabled>-- Pilih Tipe --</option>
                        <option value="Akademik" {{ old('tipe') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                        <option value="Non-Akademik" {{ old('tipe') == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
                    </select>
                    @error('tipe')
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('tipe') }}</p>
                    @enderror
                </div>

                <!-- Status Ketersediaan -->
                <div class="form-group">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Ketersediaan <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio"
                                   name="tersedia"
                                   value="1"
                                   class="w-4 h-4 text-amber-600 focus:ring-amber-500"
                                   {{ old('tersedia', '1') == '1' ? 'checked' : '' }}
                                   required>
                            <span class="ml-2 text-gray-700">Tersedia</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio"
                                   name="tersedia"
                                   value="0"
                                   class="w-4 h-4 text-amber-600 focus:ring-amber-500"
                                   {{ old('tersedia') == '0' ? 'checked' : '' }}>
                            <span class="ml-2 text-gray-700">Tidak Tersedia</span>
                        </label>
                    </div>
                    @error('tersedia')
                        <p class="mt-1 text-sm text-red-600">{{ $errors->first('tersedia') }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between pt-6 mt-8 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    <span class="text-red-500">*</span> Wajib diisi
                </p>
                <div class="flex gap-3">
                    <a href="{{ route('beasiswa.index') }}"
                       class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Simpan Beasiswa</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
