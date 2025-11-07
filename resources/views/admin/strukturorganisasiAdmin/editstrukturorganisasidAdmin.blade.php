@extends('layouts.admin')
@section('title', 'Manajemen Struktur Organisasi')
@section('page-title', 'Manajemen Struktur Organisasi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.strukturorganisasiAdmin') }}"
            class="inline-flex items-center text-gray-600 hover:text-gray-800 mr-2">
            <!-- Icon back -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4">Form Edit Deskripsi SATPOLPP</h2>

        <form action="{{ route('strukturorganisasiAdmin.update', $strukturorganisasi->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- Image -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Gambar</label>
                <input type="file" name="image_SO" accept="image_SO/*"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
                @if ($strukturorganisasi->image_SO)
                    <h1 class="font-semibold">Gambar saat ini:</h1>
                    <img src="{{ asset('storage/' . $strukturorganisasi->image_SO) }}" alt="Gambar"
                        class="mt-2 w-100 h-32 object-cover rounded">
                @endif
                @error('image_SO')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                Update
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