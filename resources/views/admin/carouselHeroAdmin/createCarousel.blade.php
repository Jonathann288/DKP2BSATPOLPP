@extends('layouts.admin')

@section('title', 'Tambah Carousel Hero')
@section('page-title', 'Tambah Carousel Hero')

@section('content')
    <div>
        <a href="{{ route('admin.carouselHeroAdmin') }}"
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
            <h2 class="text-lg font-semibold">Form Input Carousel Hero</h2>
        </div>

        <!-- Perhatikan: Tambah enctype untuk upload gambar -->
        <form action="{{ route('carouselHero.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-medium">Title</label>
                <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Description</label>
                <textarea name="description" class="w-full border px-3 py-2 rounded" required></textarea>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Gambar (Hero Image)</label>
                <input type="file" name="image" accept="image/*" class="w-full border px-3 py-2 rounded" required>
                <p class="text-gray-500 text-sm mt-1">*Format yang diperbolehkan: JPG, JPEG, PNG</p>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Simpan
            </button>
        </form>
    </div>
@endsection