@extends('layouts.admin')
@section('title', 'Edit Dokumentasi SATPOLPP')
@section('page-title', 'Edit Dokumentasi SATPOLPP')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.deskripsiSATPOLPPAdmin') }}"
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
        <h2 class="text-lg font-semibold mb-4">Form Edit Dokumentasi SATPOLPP</h2>

        <form action="{{ route('satpolppAdmin.update', $satpolpp->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Judul</label>
                <input type="text" name="title" value="{{ old('title', $satpolpp->title) }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description Image -->
            <div class="mb-4">
                <label for="description_image" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="description_image" id="description_image" rows="6"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description_image', $satpolpp->description_image) }}</textarea>
                @error('description_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Gambar</label>
                <input type="file" name="image" accept="image/*"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
                @if ($satpolpp->image)
                    <img src="{{ asset('storage/' . $satpolpp->image) }}" alt="Gambar"
                        class="mt-2 w-32 h-32 object-cover rounded">
                @endif
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Tanggal</label>
                <input type="date" name="date"
                    value="{{ old('date', $satpolpp->date ? \Carbon\Carbon::parse($satpolpp->date)->format('Y-m-d') : '') }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">

                @error('date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                Update
            </button>
        </form>
    </div>

    <!-- CKEditor -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        if (document.querySelector('textarea[name="description_image"]')) {
            CKEDITOR.replace('description_image', {
                height: 200
            });
        }
    </script>
@endsection