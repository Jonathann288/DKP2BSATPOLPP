@extends('layouts.admin')
@section('title', 'Edit Sambutan')
@section('page-title', 'Edit Sambutan')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Sambutan</h2>

        {{-- Form Edit Sambutan --}}
        <form action="{{ route('sambutan.update', $sambutan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul Sambutan --}}
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-semibold mb-2">Judul Sambutan</label>
                <input type="text" name="name" id="name" value="{{ old('name', $sambutan->name) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Isi Sambutan --}}
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Isi Sambutan</label>
                <textarea name="description" id="description" rows="6"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $sambutan->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto Sambutan --}}
            <div class="mb-4">
                <label for="image" class="block text-gray-700 font-semibold mb-2">Foto</label>
                @if ($sambutan->image)
                    <img src="{{ asset($sambutan->image) }}" alt="Foto Sambutan" class="w-32 h-32 object-cover rounded mb-2">
                @endif
                <input type="file" name="image" id="image"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.sambutanAdmin') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">Kembali</a>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Simpan
                    Perubahan</button>
            </div>
        </form>
    </div>

    {{-- CKEditor --}}
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        CKEDITOR.replace('description', {
            height: 250,
            removeButtons: 'PasteFromWord',
        });
    </script>
@endsection