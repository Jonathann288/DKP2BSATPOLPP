@extends('layouts.superadmin')

@section('title', 'Panduan Penggunaan Kelola Admin')
@section('page-title', '')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-3xl font-bold mb-6">Panduan Penggunaan Kelola Admin</h1>

        <p class="text-lg text-gray-700 mb-4">Berikut adalah panduan penggunaan untuk kelola admin pada sistem ini.</p>

        <h2 class="text-xl font-semibold mb-4">1. Menambah Admin Baru</h2>
        <p class="text-gray-700 mb-4">Untuk menambah admin baru, ikuti langkah-langkah berikut:</p>
        <ol class="list-decimal list-inside text-gray-600 mb-4">
            <li>Isi form dengan username, password, dan role yang diinginkan (Admin/Super Admin).</li>
            <li>Pastikan username dan password memenuhi persyaratan keamanan yang tertera di form.</li>
            <li>Tekan tombol <strong>Tambah</strong> untuk menyimpan admin baru.</li>
        </ol>
        <img src="{{ asset('assets/kelolaadminform.png') }}" alt="Form Kelola Admin"
            class="w-full rounded-lg shadow-md mb-6" />
        <hr>
        <h2 class="text-xl font-semibold mb-4">2. Mengedit Admin</h2>
        <p class="text-gray-700 mb-4">Untuk mengedit data admin yang sudah ada:</p>
        <ol class="list-decimal list-inside text-gray-600 mb-4">
            <li>Pilih admin yang ingin diedit dari daftar admin.</li>
            <li>Klik tombol <strong>Edit</strong> di sebelah admin yang dipilih.</li>
            <li>Update data yang diperlukan, seperti username, password, dan role.</li>
            <li>Tekan tombol <strong>Simpan</strong> untuk memperbarui data admin.</li>
        </ol>
        <img src="{{ asset('assets/editadmin.png') }}" alt="Edit Admin" class="w-full rounded-lg shadow-md mb-6" />
        <hr>
        <h2 class="text-xl font-semibold mb-4">3. Menghapus Admin</h2>
        <p class="text-gray-700 mb-4">Untuk menghapus admin:</p>
        <ol class="list-decimal list-inside text-gray-600 mb-4">
            <li>Pilih admin yang ingin dihapus dari daftar admin.</li>
            <li>Klik tombol <strong>Hapus</strong> di sebelah admin yang dipilih.</li>
            <li>Konfirmasi penghapusan admin melalui dialog yang muncul.</li>
        </ol>
        <img src="{{ asset('assets/deleteadmin.png') }}" alt="Delete Admin" class="w-full rounded-lg shadow-md mb-6" />
    </div>
@endsection             