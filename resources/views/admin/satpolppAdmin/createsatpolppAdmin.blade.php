@extends('layouts.admin')
@section('title', 'Tambah Data SATPOLPP')
@section('page-title', 'Tambah Data SATPOLPP')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Form Tambah Data SATPOLPP</h2>

        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-600 text-white p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('satpolppAdmin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium mb-1">Judul Gambar</label>
                <textarea name="title" id="title" rows="6"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300"
                    placeholder="Masukkan judul gambar">{{ old('title') }}</textarea>
            </div>

            <!-- Deskripsi Gambar -->
            <div>
                <label for="description_image" class="block text-sm font-medium mb-1">Deskripsi Gambar</label>
                <textarea name="description_image" id="description_image" rows="6"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg p-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-[#7e805d]"
                    placeholder="Masukkan deskripsi gambar">{{ old('description_image') }}</textarea>
            </div>


            <!-- Gambar Kegiatan -->
            <div>
                <label for="image" class="block text-sm font-medium mb-1">Gambar Kegiatan</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <!-- Tanggal Kegiatan -->
            <div>
                <label for="date" class="block text-sm font-medium mb-1">Tanggal Kegiatan</label>
                <input type="date" name="date" id="date" value="{{ old('date') }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <!-- Tombol Simpan -->
            <div class="flex justify-end mt-6">
                <button type="submit"
                    class="bg-[#7e805d] hover:bg-[#9a9c77] text-white font-semibold py-2 px-6 rounded-lg transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <!-- CKEditor -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        if (document.querySelector('textarea[name="description_image"]')) {
            CKEDITOR.replace('description_image', { height: 200 });
        }
    </script>
@endsection