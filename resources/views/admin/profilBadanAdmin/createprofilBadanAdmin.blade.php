@extends('layouts.admin')

@section('title', 'Manajemen Profil Badan')
@section('page-title', 'Manajemen Profil Badan')

@section('content')
    <div>
        <a href="{{ route('admin.profilBadanAdmin') }}"
            class="inline-flex items-center text-gray-600 hover:text-gray-800 mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center mb-4">
            <h2 class="text-lg font-semibold">Form Input Profil Badan</h2>
        </div>

        <form action="{{ route('profilbadanAdmin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Tentang Profil Badan</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300"
                    required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <div class="mb-4">
                <label class="block mb-1 font-medium">Visi</label>
                <textarea name="visi" class="w-full border px-3 py-2 rounded" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Misi</label>
                <textarea name="misi" class="w-full border px-3 py-2 rounded" required></textarea>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Simpan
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