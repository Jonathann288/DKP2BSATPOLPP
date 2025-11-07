@extends('layouts.admin')
@section('title', 'Edit Dokumen Publik')
@section('page-title', 'Edit Dokumen Publik')

@section('content')
    <div>
        <a href="{{ route('admin.dokumenPublikAdmin') }}"
            class="inline-flex items-center text-gray-600 hover:text-gray-800 mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>
    <div class="p-6 bg-white rounded-lg shadow-md max-w-10xl mx-auto">

        <!-- Pesan Sukses -->
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Edit Dokumen -->
        <h2 class="text-xl font-semibold mb-4">Edit Dokumen Publik</h2>
        <form action="{{ route('dokumenPublikAdmin.update', $dokumenpublik->id) }}" method="POST"
            enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-gray-700">Nama File</label>
                <input type="text" name="nama_file" value="{{ old('nama_file', $dokumenpublik->nama_file) }}" required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block font-medium text-gray-700">Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', $dokumenpublik->tahun) }}" min="1900"
                    max="{{ date('Y') }}" required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block font-medium text-gray-700">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $dokumenpublik->kategori) }}" required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block font-medium text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $dokumenpublik->tanggal) }}" required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block font-medium text-gray-700">File PDF</label>
                <input type="file" name="file" accept="application/pdf"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
                @if($dokumenpublik->file)
                    <p class="mt-2 text-sm text-gray-500">File saat ini:
                        <a href="{{ Storage::url($dokumenpublik->file) }}" target="_blank"
                            class="text-blue-600 hover:underline">Lihat PDF</a>
                    </p>
                @endif
            </div>

            <div class="flex justify-between mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection