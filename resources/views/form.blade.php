@extends("layouts.app")

@section("content")
<div class="max-w-3xl mx-auto">
    <!-- Header section -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Daftar Beasiswa</h1>
        <p class="text-gray-600">Lengkapi formulir di bawah untuk mendaftar beasiswa</p>
    </div>

    <!-- Form card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Card header with gradient -->
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-8">
            <h2 class="text-2xl font-bold text-white">Formulir Pendaftaran</h2>
            <p class="text-amber-50 mt-1">Pastikan semua data terisi dengan benar</p>
        </div>

        <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-8">
            @csrf

            <!-- Personal Information Section -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <span class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-amber-600">👤</span>
                    </span>
                    Data Pribadi
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama -->
                    <div class="form-group">
                        <label for="namaInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="nama"
                               id="namaInput"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="emailInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="emailInput"
                               placeholder="your.email@example.com"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                               required>
                    </div>

                   <!-- Nomor HP -->
                    <div class="form-group md:col-span-2">
                        <label for="nomorHpInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="tel"
                            name="nomor_hp"
                            id="nomorHpInput"
                            placeholder="+62 81234567891 atau 081234567891"
                            pattern="^(\+62\d+|\d+)$"
                            title="Gunakan format +62xxxxxxxxxx atau hanya angka (tanpa spasi atau simbol)."
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                            required>
                    </div>
                </div>
            </div>

            <!-- Academic Information Section -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <span class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-amber-600">📚</span>
                    </span>
                    Data Akademik
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Semester -->
                    <div class="form-group">
                        <label for="semesterInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Semester Saat Ini <span class="text-red-500">*</span>
                        </label>
                        <select name="semester"
                                id="semesterInput"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                                required>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- IPK -->
                    <div class="form-group">
                        <label for="ipkInput" class="block text-sm font-medium text-gray-700 mb-2">
                            IPK Terakhir <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text"
                                   name="ipk"
                                   id="ipkInput"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 font-semibold"
                                   readonly
                                   aria-disabled="true">
                            <button type="button"
                                    onclick="rerollIPK();"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 px-3 py-1.5 bg-amber-500 text-white text-sm rounded-lg hover:bg-amber-600 transition-all flex items-center space-x-1">
                                <span>🎲</span>
                                <span>Ubah</span>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">IPK akan di-generate secara otomatis</p>
                    </div>
                </div>
            </div>

            <!-- Scholarship Selection Section -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <span class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-amber-600">🎯</span>
                    </span>
                    Pilihan Beasiswa
                </h3>

                <div class="form-group">
                    <label for="beasiswaInput" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Beasiswa <span class="text-red-500">*</span>
                    </label>
                    <select name="beasiswa_id"
                            id="beasiswaInput"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                            required>
                        <option value="" selected disabled>-- Pilih Beasiswa --</option>
                        @foreach ($beasiswas as $option)
                            <option value="{{ $option->id }}">{{ $option->nama }}</option>
                        @endforeach
                    </select>
                    <div class="w-full px-4 py-2 rounded-full bg-red-300" id="ipkCheck">
                        <p class="text-white text-sm">
                            Anda tidak bisa pilih beasiswa karena IPK tidak cukup!
                        </p>
                    </div>
                </div>
            </div>

            <!-- File Upload Section -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                    <span class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-amber-600">📎</span>
                    </span>
                    Dokumen Pendukung
                </h3>

                <div class="form-group">
                    <label for="berkasInput" class="block text-sm font-medium text-gray-700 mb-2">
                        Upload File Berkas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="file"
                               name="berkas"
                               id="berkasInput"
                               class="w-full px-4 py-3 rounded-lg border-2 border-dashed border-gray-300 hover:border-amber-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500 transition-all cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100"
                               required>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Format: PDF, DOC, DOCX (Maks. 5MB)</p>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    <span class="text-red-500">*</span> Wajib diisi
                </p>
                <button type="submit"
                        id="submitButton"
                        class="px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 flex items-center space-x-2">
                    <span>Daftar Sekarang</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Generate IPK acak (1.00–4.00)
    function randomDecimal(min, max) {
        return +(Math.random() * (max - min) + min).toFixed(2);
    }

    function rerollIPK() {
    const ipkInput = document.getElementById("ipkInput");
    const beasiswaInput = document.getElementById("beasiswaInput");
    const submitButton = document.getElementById("submitButton");
    const ipkCheck = document.getElementById("ipkCheck");
    const newIPK = randomDecimal(1, 4);
    ipkInput.value = newIPK;

    // Add a subtle animation
    ipkInput.classList.add('ring-2', 'ring-amber-400');
    setTimeout(() => {
        ipkInput.classList.remove('ring-2', 'ring-amber-400');
    }, 500);

    // Enable or disable inputs based on IPK value
    if (newIPK < 3) {
        beasiswaInput.setAttribute("disabled", true);
        submitButton.setAttribute("disabled", true);
        ipkCheck.classList.remove("hidden");
    } else {
        beasiswaInput.removeAttribute("disabled");
        submitButton.removeAttribute("disabled");
        ipkCheck.classList.add("hidden");
    }
}
    document.addEventListener("DOMContentLoaded", () => {
        rerollIPK();
    });
    document.getElementById('nomorHpInput').addEventListener('input', function (e) {
    let value = e.target.value;

    // Hanya izinkan angka dan + di awal
    value = value.replace(/[^\d+]/g, '');  // hapus semua kecuali angka dan +

    // Hanya izinkan satu + dan harus di awal
    if (value.includes('+')) {
        value = '+' + value.replace(/\+/g, '').trim();
    }

    e.target.value = value;
});
</script>
@endpush
