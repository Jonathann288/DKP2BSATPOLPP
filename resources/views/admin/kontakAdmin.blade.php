@extends('layouts.admin')
@section('title', 'Manajemen Kontak')
@section('page-title', 'Manajemen Kontak')

@section('content')
    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 border-[#7e805d] pl-3">
            Form Manajemen Kontak
        </h2>

        <form action="{{ route('kontakAdmin.store') }}" method="POST">
            @csrf

            <!-- Alamat -->
            <div class="mb-5">
                <label for="alamat" class="block text-gray-700 font-semibold mb-2">Alamat</label>
                <input type="text" name="alamat" id="alamat"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-[#7e805d] focus:outline-none"
                    placeholder="Masukkan alamat lengkap" value="{{ old('alamat', $kontak->alamat ?? '') }}">
            </div>

            <!-- Nomor Telepon -->
            <div class="mb-5">
                <label for="notlp" class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
                <input type="text" name="notlp" id="notlp"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-[#7e805d] focus:outline-none"
                    placeholder="Masukkan nomor telepon" value="{{ old('notlp', $kontak->notlp ?? '') }}">
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                <input type="email" name="email" id="email"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-[#7e805d] focus:outline-none"
                    placeholder="Masukkan email" value="{{ old('email', $kontak->email ?? '') }}">
            </div>

            <!-- Google Maps -->
            <div class="mb-5">
                <label for="maps" class="block text-gray-700 font-semibold mb-2">Google Maps (Embed URL)</label>
                <input type="text" name="maps" id="maps"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-[#7e805d] focus:outline-none"
                    placeholder="Tempelkan link embed Google Maps (https://www.google.com/maps/embed?...)"
                    value="{{ old('maps', $kontak->maps ?? '') }}">
                <small class="text-gray-500">
                    Buka lokasi di Google Maps → klik *Bagikan* → pilih *Sematkan peta* → salin link yang dimulai dengan
                    <br>
                    <code>https://www.google.com/maps/embed?pb=...</code>
                </small>
            </div>

            <!-- Preview Maps -->
            @if (!empty($kontak->maps))
                <div class="mt-6">
                    <h4 class="font-semibold text-gray-700 mb-2">Preview Lokasi:</h4>
                    <div class="rounded-md overflow-hidden shadow">
                        <iframe src="{{ $kontak->maps }}" width="100%" height="300" style="border:0;" allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            @endif

            <!-- Tombol Simpan -->
            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="bg-[#7e805d] text-white font-semibold px-6 py-2 rounded-md hover:bg-[#65674b] transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection