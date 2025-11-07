@extends('layouts.admin')
@section('title', 'Manajemen Kelola Sambutan')
@section('page-title', 'Manajemen Kelola Sambutan')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4">Data Sambutan</h2>

        <a href="{{ route('admin.createSambutan') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">
            Tambah Sambutan
        </a>

        <table class="min-w-full border text-sm">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Deskripsi</th>
                    <th class="px-4 py-2 border">Gambar</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sambutan as $index)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border text-center">{{ $loop->iteration }}</td>

                        <!-- Kolom Nama -->
                        <td class="px-4 py-2 border">{{ $index->name }}</td>

                        <!-- Kolom Deskripsi -->
                        <td class="px-4 py-2 border">{!! $index->description !!}</td>

                        <!-- Kolom Gambar -->
                        <td class="px-4 py-2 border text-center">
                            @if ($index->image)
                                <img src="{{ asset($index->image) }}" alt="Gambar Sambutan"
                                    class="w-32 h-20 object-cover rounded shadow">
                            @else
                                <span class="text-gray-400 italic">Tidak ada gambar</span>
                            @endif
                        </td>

                        <!-- Kolom Aksi -->
                        <td class="px-4 py-2 border text-center">
                            <a href="{{ route('sambutan.edit', $index->id) }}"
                                class="inline-flex items-center px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-400 transition">
                                Update
                            </a>

                            <form action="{{ route('sambutan.destroy', $index->id) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="delete-button inline-flex items-center px-3 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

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

{{-- SweetAlert2 --}}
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