@extends('layouts.admin')
@section('title', 'Manajemen Dokumen Publik')
@section('page-title', 'Manajemen Dokumen Publik')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow-md">

        <!-- Snackbar -->
        @if (session('success'))
            <div id="snackbar"
                class="fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg opacity-0 transition-opacity duration-500 z-50">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div id="snackbar"
                class="fixed top-5 right-5 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg opacity-0 transition-opacity duration-500 z-50">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-700">Dokumentasi Damkar</h2>
            <a href="{{ route('admin.createdokumenPublikAdmin') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Tambah Data Dokumen Publik
            </a>
        </div>

        <!-- Tabel Daftar Dokumen -->
        <h2 class="text-xl font-semibold mb-4">Daftar Dokumen Publik</h2>
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-gray-300 rounded-lg">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4 border">Nama File</th>
                        <th class="py-2 px-4 border">Tahun</th>
                        <th class="py-2 px-4 border">Kategori</th>
                        <th class="py-2 px-4 border">Tanggal</th>
                        <th class="py-2 px-4 border">File</th>
                        <th class="py-2 px-4 border w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dokumenpublik as $doc)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-4 border">{{ $doc->nama_file }}</td>
                            <td class="py-2 px-4 border">{{ $doc->tahun }}</td>
                            <td class="py-2 px-4 border">{{ $doc->kategori }}</td>
                            <td class="py-2 px-4 border">{{ $doc->tanggal }}</td>
                            <td class="py-2 px-4 border">
                                <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                    class="text-blue-600 hover:underline">Lihat PDF</a>
                            </td>
                            <td class="py-2 px-4 border text-center space-x-2">
                                <a href="{{ route('dokumenPublikAdmin.edit', $doc->id) }}"
                                    class="inline-flex items-center px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded hover:bg-yellow-600 transition">
                                    Edit
                                </a>

                                <!-- Form Hapus -->
                                <form id="deleteForm-{{ $doc->id }}"
                                    action="{{ route('dokumenPublikAdmin.destroy', $doc->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $doc->id }})"
                                        class="delete-button inline-flex items-center px-3 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- SweetAlert2 & Snackbar Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Snackbar otomatis
        document.addEventListener('DOMContentLoaded', function () {
            const snackbar = document.getElementById('snackbar');
            if (snackbar) {
                setTimeout(() => snackbar.style.opacity = '1', 100);
                setTimeout(() => {
                    snackbar.style.opacity = '0';
                    setTimeout(() => snackbar.remove(), 500);
                }, 3000);
            }
        });

        // Modal Edit
        function openEditModal(id, nama_file, tahun, kategori, tanggal) {
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.getElementById('editNamaFile').value = nama_file;
            document.getElementById('editTahun').value = tahun;
            document.getElementById('editKategori').value = kategori;
            document.getElementById('editTanggal').value = tanggal;
            document.getElementById('editForm').action = `/dokumen-publik/update/${id}`;
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
        }

        // Konfirmasi Hapus
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Dokumen akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`deleteForm-${id}`).submit();
                }
            });
        }
    </script>
@endsection