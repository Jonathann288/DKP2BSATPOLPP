@extends('layouts.admin')
@section('title', 'Manajemen Deskripsi Damkar')
@section('page-title', 'Manajemen Deskripsi Damkar')

@section('content')
    <div>
        <a href="{{ route('admin.deskripsiDamkarAdmin') }}"
            class="inline-flex items-center text-gray-600 hover:text-gray-800 mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    {{-- ALERT MESSAGE --}}
    @if (session('success'))
        <div class="p-3 bg-green-100 text-green-800 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="p-3 bg-yellow-100 text-yellow-800 rounded mb-4">{{ session('warning') }}</div>
    @endif

    {{-- FORM DESKRIPSI --}}
    <div class="bg-white p-6 rounded-lg shadow mb-10">
        <h2 class="text-lg font-semibold mb-3">Form Tambah Deskripsi Damkar</h2>
        <form action="{{ route('deskripsiDamkarAdmin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Judul</label>
                <input type="text" name="title" value="{{ old('title') }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">{{ old('description') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block mb-1 font-medium">Gambar</label>
                <input type="file" name="image_carousel" accept="image/*"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300" required>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Simpan Deskripsi
            </button>
        </form>
    </div>

    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        if (document.querySelector('textarea[name="description"]')) {
            CKEDITOR.replace('description', { height: 200 });
        }
    </script>
@endsection