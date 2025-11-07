@extends('layouts.admin')
@section('title', 'Manajemen SATPOLPP')
@section('page-title', 'Manajemen SATPOLPP')

@section('content')
    <div class="p-6 bg-gray-50 rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-700">Dokumentasi satpolpp</h2>
            <a href="{{ route('admin.createsatpolppAdmin') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Tambah Data satpolpp
            </a>
        </div>

        <table class="table-auto w-full border-collapse border border-gray-300 rounded-lg">
            <thead class="bg-gray-200">
                <tr class="text-gray-700 text-sm">
                    <th class="border border-gray-300 px-4 py-2 text-center w-16">No</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Judul</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Gambar</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Tanggal Kegiatan</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/4">Deskripsi Gambar</th>
                    <th class="border border-gray-300 px-4 py-2 text-center w-1/6">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($satpolpp as $index => $item)
                    <tr class="hover:bg-gray-100">
                        <td class="border border-gray-300 px-4 py-2 text-center">{{ $index + 1 }}</td>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $item->title }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Gambar satpolpp"
                                    class="w-40 h-24 object-cover mx-auto">
                            @else
                                <span class="text-gray-400">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d M Y') : '-' }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            {!! $item->description_image ?? '-' !!}
                        </td>
                        <td class="px-4 py-2 border text-center">
                            <a href="{{ route('satpolppAdmin.edit', $item->id) }}"
                                class="inline-flex items-center px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded hover:bg-yellow-600 transition">
                                Update
                            </a>

                            <form action="{{ route('satpolppAdmin.destroy', $item->id) }}" method="POST"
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
                        <td colspan="5" class="text-center text-gray-500 py-4">Belum ada data satpolpp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (session('success'))
        <div id="snackbar"
            class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow-lg opacity-0 transition-opacity duration-300">
            {{ session('success') }}
        </div>

        <script>
            window.addEventListener('DOMContentLoaded', (event) => {
                const snackbar = document.getElementById('snackbar');
                snackbar.classList.add('opacity-100');
                setTimeout(() => {
                    snackbar.classList.remove('opacity-100');
                }, 3000);
            });
        </script>
    @endif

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
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    })
                });
            });
        });
    </script>
@endsection