@extends('layouts.admin')
@section('title', 'Manajemen Tugas Pokok& Fungsi')
@section('page-title', 'Manajemen Tugas Pokok& Fungsi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.tupoksiDamkarAdmin') }}"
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
        <h2 class="text-lg font-semibold mb-4">Form Edit Tugas Pokok & Fungsi Damkar</h2>

        <form action="{{ route('tupoksiDamkarAdmin.update', $tupoksidamkar->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2"></label>
                <textarea name="description" id="description" rows="6"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $tupoksidamkar->description) }}</textarea>
                @error('description')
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