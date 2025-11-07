@extends('layouts.app')
@section('title', 'Dokumen Publik')

@section('content')
    <div class="relative min-h-screen w-full overflow-hidden">

        <!-- Background -->
        <div class="absolute inset-0 -z-10">
            <img src="{{ asset('assets/background2.jpg') }}" alt="Background Dokumen Publik"
                class="w-full h-full object-cover brightness-95">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-100 via-white/80 to-gray-100 opacity-80"></div>
        </div>

        <!-- Konten -->
        <div class="relative z-10 w-full h-full px-4 sm:px-6 md:px-10 lg:px-16 py-16 md:py-20">
            <!-- Filter & Search -->
            <div
                class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-4 md:gap-6 mb-10 bg-white/90 backdrop-blur-md p-6 rounded-lg shadow-lg w-full">

                <!-- Search rata kiri -->
                <div class="w-full lg:w-1/3 flex flex-col sm:flex-row sm:items-center gap-2">
                    <label for="search" class="text-gray-700 text-sm font-medium sm:hidden">Cari Dokumen</label>
                    <input type="text" id="search" placeholder="Cari dokumen berdasarkan nama file..."
                        class="border rounded px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-[#7e805d]"
                        autocomplete="off">
                </div>

                <!-- Filter & Urutkan di kanan -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-end gap-4 w-full lg:w-2/3">

                    <!-- Filter Kategori -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                        <label for="kategori" class="text-gray-700 text-sm font-medium sm:hidden">Kategori</label>
                        <select id="kategori"
                            class="border rounded px-4 py-2 w-full sm:w-60 focus:outline-none focus:ring-2 focus:ring-[#7e805d]">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoriList as $kategori)
                                <option value="{{ $kategori }}">{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Urutkan -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                        <label for="sort" class="text-gray-700 text-sm font-medium sm:hidden">Urutkan</label>
                        <select id="sort"
                            class="border rounded px-4 py-2 w-full sm:w-60 focus:outline-none focus:ring-2 focus:ring-[#7e805d]">
                            <option value="tanggal_desc">Terbaru</option>
                            <option value="tanggal_asc">Terlama</option>
                            <option value="nama_asc">Nama A-Z</option>
                            <option value="nama_desc">Nama Z-A</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tabel Dokumen Publik -->
            <div class="overflow-x-auto bg-white/95 backdrop-blur-sm shadow-lg rounded-lg w-full" id="table-container">
                <table class="min-w-full border-collapse border border-gray-300 text-sm md:text-base">
                    <thead class="bg-[#7e805d] text-white">
                        <tr>
                            <th class="py-3 px-4 border font-semibold">Nama File</th>
                            <th class="py-3 px-4 border font-semibold">Tahun</th>
                            <th class="py-3 px-4 border font-semibold">Kategori</th>
                            <th class="py-3 px-4 border font-semibold">Tanggal Publikasi</th>
                            <th class="py-3 px-4 border font-semibold">File</th>
                        </tr>
                    </thead>
                    <tbody id="dokumen-body">
                        @forelse ($dokumenpublik as $doc)
                            <tr class="border-b hover:bg-[#a2a483]/40 transition">
                                <td class="py-3 px-4 border break-words">{{ $doc->nama_file }}</td>
                                <td class="py-3 px-4 border text-center">{{ $doc->tahun }}</td>
                                <td class="py-3 px-4 border text-center">{{ $doc->kategori }}</td>
                                <td class="py-3 px-4 border text-center whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($doc->tanggal)->locale('id')->translatedFormat('d F Y') }}
                                </td>
                                <td class="py-3 px-4 border text-center">
                                    <a href="{{ Storage::url($doc->file_path) }}" download="{{ $doc->nama_file }}.pdf"
                                        class="text-green-700 font-semibold hover:underline">Download</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-600">Tidak ada dokumen ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-10 flex justify-center" id="pagination-container">
                {{ $dokumenpublik->withQueryString()->links() }}
            </div>
        </div>
    </div>

    <!-- AJAX Script -->
    <script>
        const kategori = document.getElementById('kategori');
        const sort = document.getElementById('sort');
        const search = document.getElementById('search');
        const tableBody = document.getElementById('dokumen-body');
        const pagination = document.getElementById('pagination-container');

        function fetchFilteredData() {
            const kategoriValue = kategori.value;
            const sortValue = sort.value;
            const searchValue = search.value;

            const params = new URLSearchParams({
                kategori: kategoriValue,
                sort: sortValue,
                search: searchValue
            });

            fetch(`{{ route('dokumenPublik') }}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newBody = doc.querySelector('#dokumen-body').innerHTML;
                    const newPagination = doc.querySelector('#pagination-container').innerHTML;

                    tableBody.innerHTML = newBody;
                    pagination.innerHTML = newPagination;
                });
        }

        kategori.addEventListener('change', fetchFilteredData);
        sort.addEventListener('change', fetchFilteredData);
        search.addEventListener('keyup', () => {
            clearTimeout(window._searchTimer);
            window._searchTimer = setTimeout(fetchFilteredData, 400);
        });
    </script>
@endsection