@extends('layouts.admin')

@section('title', 'Tambah Sambutan')
@section('page-title', 'Tambah Sambutan')

@section('content')
    <div>
        <a href="{{ route('admin.sambutanAdmin') }}"
            class="inline-flex items-center text-gray-600 hover:text-gray-800 mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-semibold">Form Tambah Sambutan</h2>

        <form id="formSambutan" action="{{ route('sambutan.store') }}" method="POST" enctype="multipart/form-data"
            novalidate>
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
                <p id="errorName" class="text-red-500 text-sm mt-1 hidden">Field nama wajib diisi.</p>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">{{ old('description') }}</textarea>
                <p id="errorDescription" class="text-red-500 text-sm mt-1 hidden">Field deskripsi wajib diisi.</p>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1 font-medium">Gambar</label>
                <input type="file" id="image" name="image" accept="image/*"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
                <p id="errorImage" class="text-red-500 text-sm mt-1 hidden">Field gambar wajib diisi.</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Simpan Sambutan
            </button>
        </form>
    </div>

    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        CKEDITOR.replace('description', { height: 200 });

        document.getElementById('formSambutan').addEventListener('submit', function (e) {
            let valid = true;

            // Ambil nilai CKEditor dan input lain
            const name = document.getElementById('name').value.trim();
            const image = document.getElementById('image').value.trim();
            const editorData = CKEDITOR.instances.description.getData().replace(/<[^>]*>/gi, '').trim();

            // Validasi nama
            if (name === '') {
                document.getElementById('errorName').classList.remove('hidden');
                valid = false;
            } else {
                document.getElementById('errorName').classList.add('hidden');
            }

            // Validasi deskripsi
            if (editorData === '') {
                document.getElementById('errorDescription').classList.remove('hidden');
                valid = false;
                CKEDITOR.instances.description.focus();
            } else {
                document.getElementById('errorDescription').classList.add('hidden');
            }

            // Validasi gambar
            if (image === '') {
                document.getElementById('errorImage').classList.remove('hidden');
                valid = false;
            } else {
                document.getElementById('errorImage').classList.add('hidden');
            }

            // Jika ada yang tidak valid, cegah submit
            if (!valid) {
                e.preventDefault();
            }
        });
    </script>
@endsection