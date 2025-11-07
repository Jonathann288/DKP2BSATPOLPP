@extends('layouts.admin')

@section('title', 'Update profil badan')
@section('page-title', 'Update Carousel Hero')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.carouselHeroAdmin') }}"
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
        <div class="flex items-center mb-4">
            <h2 class="text-lg font-semibold">Form Edit Carousel Hero</h2>
        </div>
        <form action="{{ route('profilbadanAdmin.update', $profilbadan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Isi Sambutan</label>
                <textarea name="description" id="description" rows="6"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $profilbadan->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Title -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Visi</label>
                <input type="text" name="visi" value="{{ old('visi', $profilbadan->visi) }}"
                    class="w-full border px-3 py-2 rounded">
                @error('visi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Misi</label>
                <input type="text" name="misi" value="{{ old('misi', $profilbadan->misi) }}"
                    class="w-full border px-3 py-2 rounded">
                @error('misi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <!-- Tombol submit -->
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