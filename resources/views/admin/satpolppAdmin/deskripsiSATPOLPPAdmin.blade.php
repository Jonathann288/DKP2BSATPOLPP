@extends('layouts.admin')
@section('title', 'Manajemen Deskripsi SATPOLPP')
@section('page-title', 'Manajemen Deskripsi SATPOLPP')

@section('content')
    <div class="p-6 bg-gray-50 rounded-lg shadow">
        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-700">Data Deskripsi SATPOLPP</h2>
            <a href="{{ route('admin.createdeskripsiSATPOLPPAdmin') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Tambah Data Deskripsi SATPOLPP
            </a>
        </div>

        {{-- TABEL DESKRIPSI --}}
        <table class="table-auto w-full border-collapse border border-gray-300 rounded-lg mb-10">
            <thead class="bg-gray-200">
                <tr class="text-gray-700 text-sm">
                    <th class="border border-gray-300 px-4 py-2 text-center w-16">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Judul</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Gambar</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/3">Deskripsi</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($deskripsisatpolpp as $index => $item)
                    <tr class="hover:bg-gray-100">
                        <td class="border border-gray-300 px-4 py-2 text-center">{{ $loop->iteration }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $item->title ?? '-' }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if ($item->image_carousel)
                                <img src="{{ asset('storage/' . $item->image_carousel) }}" alt="Gambar SATPOLPP"
                                    class="w-40 h-24 object-cover mx-auto rounded">
                            @else
                                <span class="text-gray-400">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2">{!! $item->description ?? '-' !!}</td>
                        <td class="px-4 py-2 border text-center">
                            <a href="{{ route('deskripsiSATPOLPPAdmin.edit', $item->id) }}"
                                class="inline-flex items-center px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded hover:bg-yellow-600 transition">
                                Update
                            </a>

                            <form action="{{ route('deskripsiSATPOLPPAdmin.destroy', $item->id) }}" method="POST"
                                class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="delete-button inline-flex items-center px-3 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-4">Belum ada data Deskripsi SATPOLPP.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Snackbar --}}
    @if (session('success'))
        <div id="snackbar"
            class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow-lg opacity-0 transition-opacity duration-300">
            {{ session('success') }}
        </div>

        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const snackbar = document.getElementById('snackbar');
                snackbar.classList.add('opacity-100');
                setTimeout(() => snackbar.classList.remove('opacity-100'), 3000);
            });
        </script>
    @endif

    {{-- SweetAlert Hapus --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-button');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const form = this.closest('.delete-form');
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    })
                });
            });
        });
    </script>
@endsection