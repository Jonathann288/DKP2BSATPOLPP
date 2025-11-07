@extends('layouts.admin')

@section('title', 'Update Carousel Hero')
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
        <form action="{{ route('carouselHero.update', $carouselHero->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Title</label>
                <input type="text" name="title" value="{{ old('title', $carouselHero->title) }}"
                    class="w-full border px-3 py-2 rounded" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Description</label>
                <textarea name="description" class="w-full border px-3 py-2 rounded"
                    required>{{ old('description', $carouselHero->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gambar -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Gambar</label>

                <!-- Preview gambar lama -->
                @if ($carouselHero->image)
                    <div class="mb-2">
                        <img src="{{ asset($carouselHero->image) }}" alt="Current Image" class="w-64 rounded border shadow-sm">
                    </div>
                @endif

                <!-- Upload gambar baru -->
                <input type="file" name="image" accept="image/*" class="w-full border px-3 py-2 rounded bg-gray-50">
                <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>

                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol submit -->
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                Update
            </button>
        </form>
    </div>
@endsection