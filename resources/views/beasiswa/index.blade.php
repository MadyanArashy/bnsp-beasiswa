@extends("layouts.app")

@section("title", "Daftar Beasiswa")

@section("content")
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-sm border border-amber-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Daftar Beasiswa Tersedia</h2>
                <p class="text-gray-600">Informasi lengkap beasiswa yang tersedia untuk berbagai jenjang pendidikan</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative">
                    <input type="text"
                           id="searchInput"
                           placeholder="Cari beasiswa..."
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 w-full sm:w-64">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <select id="filterTipe" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    <option value="">Semua Tipe</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Non-Akademik">Non-Akademik</option>
                </select>
                <select id="filterGelar" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    <option value="">Semua Gelar</option>
                    <option value="SMA/K">SMA/K</option>
                    <option value="D1">D1</option>
                    <option value="D2">D2</option>
                    <option value="D3">D3</option>
                    <option value="D4">D4</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                    <option value="Profesi">Profesi</option>
                    <option value="Sp-1">Sp-1</option>
                    <option value="Sp-2">Sp-2</option>
                    <option value="Sertifikasi">Sertifikasi</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-amber-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Beasiswa</p>
                    <p class="text-2xl font-bold text-gray-800" id="totalCount">0</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                    <span class="text-2xl">🎓</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-green-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tersedia</p>
                    <p class="text-2xl font-bold text-gray-800" id="tersediaCount">0</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="text-2xl">✅</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-blue-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Akademik</p>
                    <p class="text-2xl font-bold text-gray-800" id="akademikCount">0</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="text-2xl">📚</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-purple-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Non-Akademik</p>
                    <p class="text-2xl font-bold text-gray-800" id="nonAkademikCount">0</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="text-2xl">🏆</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-sm border border-amber-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="beasiswaTable">
                <thead class="bg-gradient-to-r from-amber-50 to-orange-50 border-b border-amber-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama Beasiswa</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Jenjang</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="tableBody">
                    @forelse($beasiswas as $index => $beasiswa)
                    <tr class="hover:bg-amber-50 transition-colors duration-150 table-row"
                        data-tipe="{{ $beasiswa->tipe }}"
                        data-gelar="{{ $beasiswa->gelar }}">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center mr-3">
                                    <span class="text-white font-bold text-lg">🎓</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $beasiswa->nama }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                {{ $beasiswa->gelar }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $beasiswa->tipe == 'Akademik' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $beasiswa->tipe }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($beasiswa->tersedia)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 flex items-center gap-1 w-fit">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Tersedia
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 flex items-center gap-1 w-fit">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                Tidak Tersedia
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $beasiswa->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('beasiswa.edit', $beasiswa->id) }}"
                                   class="text-amber-600 hover:text-amber-800 p-1 hover:bg-amber-50 rounded transition-colors"
                                   title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('beasiswa.destroy', $beasiswa->id) }}"
                                      method="POST"
                                      class="inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 p-1 hover:bg-red-50 rounded transition-colors"
                                            title="Hapus"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus beasiswa ini?')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyState">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <p class="text-lg font-medium">Belum ada beasiswa tersedia</p>
                                <p class="text-sm mt-1">Beasiswa akan ditampilkan di sini setelah ditambahkan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($beasiswas) && $beasiswas->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 ">
            {{ $beasiswas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push("scripts")
<script>
    // Search and filter functionality
    function applyFilters() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const filterTipe = document.getElementById('filterTipe').value;
        const filterGelar = document.getElementById('filterGelar').value;
        const tableRows = document.querySelectorAll('#tableBody tr.table-row');

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const tipe = row.getAttribute('data-tipe');
            const gelar = row.getAttribute('data-gelar');

            const matchSearch = text.includes(searchTerm);
            const matchTipe = !filterTipe || tipe === filterTipe;
            const matchGelar = !filterGelar || gelar === filterGelar;

            row.style.display = (matchSearch && matchTipe && matchGelar) ? '' : 'none';
        });

        updateStats();
        checkEmptyState();
    }

    // Check if table is empty after filtering
    function checkEmptyState() {
        const visibleRows = document.querySelectorAll('#tableBody tr.table-row:not([style*="display: none"])');
        const emptyState = document.getElementById('emptyState');

        if (emptyState) {
            if (visibleRows.length === 0 && document.querySelectorAll('#tableBody tr.table-row').length > 0) {
                emptyState.style.display = '';
                emptyState.querySelector('p.text-lg').textContent = 'Tidak ada hasil yang cocok';
                emptyState.querySelector('p.text-sm').textContent = 'Coba ubah filter atau kata kunci pencarian';
            } else {
                emptyState.style.display = 'none';
            }
        }
    }

    // Event listeners for filters
    document.getElementById('searchInput')?.addEventListener('input', applyFilters);
    document.getElementById('filterTipe')?.addEventListener('change', applyFilters);
    document.getElementById('filterGelar')?.addEventListener('change', applyFilters);

    // Update statistics
    function updateStats() {
        const visibleRows = document.querySelectorAll('#tableBody tr.table-row:not([style*="display: none"])');
        let tersediaCount = 0;
        let akademikCount = 0;
        let nonAkademikCount = 0;

        visibleRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 1) {
                // Count status
                const statusText = cells[4]?.textContent.trim();
                if (statusText.includes('Tersedia')) {
                    tersediaCount++;
                }

                // Count tipe
                const tipe = row.getAttribute('data-tipe');
                if (tipe === 'Akademik') {
                    akademikCount++;
                } else if (tipe === 'Non-Akademik') {
                    nonAkademikCount++;
                }
            }
        });

        document.getElementById('totalCount').textContent = visibleRows.length;
        document.getElementById('tersediaCount').textContent = tersediaCount;
        document.getElementById('akademikCount').textContent = akademikCount;
        document.getElementById('nonAkademikCount').textContent = nonAkademikCount;
    }

    // Initialize stats on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateStats();
    });
</script>
@endpush
