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

                <div class="space-y-6">
                    <!-- Jenjang Pendidikan -->
                    <div class="form-group">
                        <label for="jenjangInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Jenjang Pendidikan <span class="text-red-500">*</span>
                        </label>
                        <select name="jenjang"
                                id="jenjangInput"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                                required>
                            <option value="" selected disabled>-- Pilih Jenjang Pendidikan --</option>
                            <option value="SMA/K">SMA/Sederajat</option>
                            <option value="D1">D1 (Diploma 1)</option>
                            <option value="D2">D2 (Diploma 2)</option>
                            <option value="D3">D3 (Diploma 3)</option>
                            <option value="D4">D4 (Diploma 4)</option>
                            <option value="S1">S1 (Sarjana)</option>
                            <option value="S2">S2 (Magister)</option>
                            <option value="S3">S3 (Doktor)</option>
                            <option value="Profesi">Profesi</option>
                            <option value="Sp-1">Sp-1 (Spesialis 1)</option>
                            <option value="Sp-2">Sp-2 (Spesialis 2)</option>
                            <option value="Sertifikasi">Sertifikasi</option>
                        </select>
                    </div>

                    <!-- Jenis Beasiswa -->
                    <div class="form-group">
                        <label for="beasiswaInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Beasiswa <span class="text-red-500">*</span>
                        </label>
                        <select name="beasiswa_id"
                                id="beasiswaInput"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all"
                                required
                                disabled>
                            <option value="" selected disabled>-- Pilih Jenjang Terlebih Dahulu --</option>
                            @foreach ($beasiswas as $option)
                                <option value="{{ $option->id }}"
                                        data-gelar="{{ $option->gelar }}"
                                        data-tersedia="{{ $option->tersedia ? '1' : '0' }}"
                                        data-tipe="{{ $option->tipe }}">
                                    {{ $option->nama }} ({{ $option->gelar }}) - {{ $option->tipe }}
                                </option>
                            @endforeach
                        </select>

                        <!-- IPK Check Warning -->
                        <div class="w-full px-4 py-2 rounded-lg bg-red-100 border border-red-300 mt-2 hidden" id="ipkCheck">
                            <p class="text-red-700 text-sm flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                Anda tidak bisa pilih beasiswa karena IPK tidak cukup (minimal 3.00)
                            </p>
                        </div>

                        <!-- No Beasiswa Available Warning -->
                        <div class="w-full px-4 py-2 rounded-lg bg-yellow-100 border border-yellow-300 mt-2 hidden" id="noBeasiswaCheck">
                            <p class="text-yellow-700 text-sm flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Tidak ada beasiswa tersedia untuk jenjang pendidikan yang dipilih
                            </p>
                        </div>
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
                        class="px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100">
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
        const jenjangInput = document.getElementById("jenjangInput");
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
            jenjangInput.setAttribute("disabled", true);
            submitButton.setAttribute("disabled", true);
            ipkCheck.classList.remove("hidden");
        } else {
            jenjangInput.removeAttribute("disabled");
            ipkCheck.classList.add("hidden");

            // Only enable beasiswa input if jenjang is selected
            const selectedJenjang = jenjangInput.value;
            if (selectedJenjang) {
                filterBeasiswaByJenjang();
            } else {
                beasiswaInput.setAttribute("disabled", true);
            }

            // Check if beasiswa is selected to enable submit
            checkSubmitButton();
        }
    }

    // Filter beasiswa berdasarkan jenjang pendidikan
    function filterBeasiswaByJenjang() {
        const jenjangInput = document.getElementById("jenjangInput");
        const beasiswaInput = document.getElementById("beasiswaInput");
        const noBeasiswaCheck = document.getElementById("noBeasiswaCheck");
        const selectedJenjang = jenjangInput.value;

        // Reset beasiswa selection
        beasiswaInput.value = "";

        // Get all options
        const options = beasiswaInput.querySelectorAll("option");
        let hasAvailableBeasiswa = false;

        // Hide all options first
        options.forEach(option => {
            if (option.value === "") {
                option.style.display = "block";
                return;
            }

            const gelar = option.getAttribute("data-gelar");
            const tersedia = option.getAttribute("data-tersedia");

            // Show only matching jenjang and available beasiswa
            if (gelar === selectedJenjang && tersedia === "1") {
                option.style.display = "block";
                hasAvailableBeasiswa = true;
            } else {
                option.style.display = "none";
            }
        });

        // Enable/disable beasiswa input based on availability
        if (hasAvailableBeasiswa) {
            beasiswaInput.removeAttribute("disabled");
            beasiswaInput.querySelector("option[value='']").textContent = "-- Pilih Beasiswa --";
            noBeasiswaCheck.classList.add("hidden");
        } else {
            beasiswaInput.setAttribute("disabled", true);
            beasiswaInput.querySelector("option[value='']").textContent = "-- Tidak Ada Beasiswa Tersedia --";
            noBeasiswaCheck.classList.remove("hidden");
        }

        checkSubmitButton();
    }

    // Check if submit button should be enabled
    function checkSubmitButton() {
        const ipkInput = document.getElementById("ipkInput");
        const beasiswaInput = document.getElementById("beasiswaInput");
        const submitButton = document.getElementById("submitButton");
        const ipk = parseFloat(ipkInput.value);
        const beasiswaSelected = beasiswaInput.value;

        if (ipk >= 3 && beasiswaSelected) {
            submitButton.removeAttribute("disabled");
        } else {
            submitButton.setAttribute("disabled", true);
        }
    }

    document.addEventListener("DOMContentLoaded", () => {
        rerollIPK();

        // Add event listener for jenjang selection
        const jenjangInput = document.getElementById("jenjangInput");
        jenjangInput.addEventListener("change", filterBeasiswaByJenjang);

        // Add event listener for beasiswa selection
        const beasiswaInput = document.getElementById("beasiswaInput");
        beasiswaInput.addEventListener("change", checkSubmitButton);
    });

    // Format nomor HP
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
