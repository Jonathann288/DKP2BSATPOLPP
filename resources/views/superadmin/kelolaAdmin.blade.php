@extends('layouts.superadmin')
@section('title', 'Manajemen Admin')
@section('page-title', 'Manajemen Admin')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow-md">
    
        <!-- Snackbar -->
        @if (session('success'))
            <div id="snackbar"
                class="fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg opacity-0 transition-opacity duration-500 z-50">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div id="snackbar"
                class="fixed top-5 right-5 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg opacity-0 transition-opacity duration-500 z-50">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Tambah Admin -->
        <h2 class="text-xl font-semibold mb-4">Tambah Admin Baru</h2>
        <form action="{{ route('superadmin.kelolaAdmin.store') }}" method="POST" class="space-y-4 mb-6">
            @csrf
            <div>
                <label class="block font-medium text-gray-700">Username</label>
                <input type="text" name="username" value="{{ old('username') }}"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200 @error('username') border-red-500 @enderror"
                    required>
                @error('username')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-gray-700">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200 @error('password') border-red-500 @enderror"
                        required>
                    <button type="button" id="togglePassword" class="absolute top-3 right-4 text-gray-500">
                        <i class="far fa-eye"></i> <!-- Ikon mata untuk melihat password -->
                    </button>
                </div>
                @error('password')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror

                <!-- Panduan Pembuatan Password -->
                <p class="text-sm text-gray-600 mt-2">
                    <strong>Panduan Pembuatan Username & Password:</strong><br>
                    • <span class="text-gray-700">Username</span> hanya boleh berisi huruf, angka, titik ( . ) atau garis
                    bawah ( _ ).<br>
                    • Panjang <span class="text-gray-700">username</span> minimal 5 karakter.<br>
                    • <span class="text-gray-700">Password</span> harus minimal 8 karakter.<br>
                    • Wajib mengandung huruf besar, huruf kecil, angka, dan satu simbol (contoh: <code>@</code>,
                    <code>#</code>, <code>!</code>, <code>*</code>).<br>
                    • Hindari penggunaan password yang mudah ditebak (contoh: <code>12345678</code> atau
                    <code>password</code>).
                </p>
            </div>

            <div>
                <label class="block font-medium text-gray-700">Role</label>
                <select name="role"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200 @error('role') border-red-500 @enderror"
                    required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                </select>
                @error('role')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <i data-lucide="user-plus" class="inline w-4 h-4 mr-1"></i> Tambah
            </button>
        </form>

        <hr class="my-6">

        <!-- Daftar Admin -->
        <h2 class="text-xl font-semibold mb-4">Daftar Admin</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4 border">Username</th>
                        <th class="py-2 px-4 border">Role</th>
                        <th class="py-2 px-4 border w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $admin)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-4 border">{{ $admin->username }}</td>
                            <td class="py-2 px-4 border capitalize">{{ $admin->role }}</td>
                            <td class="py-2 px-4 border text-center space-x-2">
                                <!-- Tombol Edit -->
                                <button
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded inline-flex items-center gap-1"
                                    onclick="openEditModal({{ $admin->id }}, '{{ $admin->username }}', '{{ $admin->role }}')">
                                    <i data-lucide='edit-3' class='w-4 h-4'></i>
                                </button>

                                <!-- Form Hapus -->
                                <form id="deleteForm-{{ $admin->id }}"
                                    action="{{ route('superadmin.kelolaAdmin.destroy', $admin->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $admin->id }})"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded inline-flex items-center gap-1">
                                        <i data-lucide='trash-2' class='w-4 h-4'></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-96 p-6">
            <h2 class="text-lg font-semibold mb-4">Edit Admin</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('POST')
                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Username</label>
                    <input type="text" id="editUsername" name="username"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" required>
                </div>
                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Password (opsional)</label>
                    <input type="password" id="editPassword" name="password"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
                </div>
                <div class="mb-3">
                    <label class="block font-medium text-gray-700">Role</label>
                    <select id="editRole" name="role"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
                        <option value="admin">Admin</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeEditModal()"
                        class="bg-gray-400 hover:bg-white-300 text-white px-4 py-2 rounded">Batal</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        lucide.createIcons();

        // Snackbar otomatis
        document.addEventListener('DOMContentLoaded', function () {
            const snackbar = document.getElementById('snackbar');
            if (snackbar) {
                setTimeout(() => snackbar.style.opacity = '1', 100);
                setTimeout(() => {
                    snackbar.style.opacity = '0';
                    setTimeout(() => snackbar.remove(), 500);
                }, 3000);
            }
        });

        // Modal Edit
        function openEditModal(id, username, role) {
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('editUsername').value = username;
            document.getElementById('editRole').value = role;
            document.getElementById('editForm').action = `/superadmin/kelola-admin/update/${id}`;
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
        }

        // Konfirmasi Hapus
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data admin akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`deleteForm-${id}`).submit();
                }
            });
        }
    </script>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('password');
            const icon = this.querySelector('i');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';  // Menampilkan password
                icon.classList.remove('far', 'fa-eye');
                icon.classList.add('far', 'fa-eye-slash');  // Ganti ikon ke mata tertutup
            } else {
                passwordField.type = 'password';  // Menyembunyikan password
                icon.classList.remove('far', 'fa-eye-slash');
                icon.classList.add('far', 'fa-eye');  // Ganti ikon ke mata terbuka
            }
        });
    </script>

@endsection