<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
        }

        .card-hover {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
        }

        .btn {
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .table-row:hover {
            background-color: #f8fafc;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
        }

        .file-upload-area {
            transition: all 0.3s ease;
            border: 2px dashed #cbd5e0;
        }

        .file-upload-area:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }

        .image-preview {
            max-height: 300px;
            object-fit: contain;
            border-radius: 8px;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-700 p-4 text-white flex justify-between items-center shadow-lg">
        <div class="flex items-center">
            <i class="fas fa-tachometer-alt mr-3 text-2xl"></i>
            <h1 class="text-2xl font-bold">Dashboard Admin</h1>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                class="bg-red-500 px-5 py-2.5 rounded-lg hover:bg-red-600 flex items-center btn shadow-md">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </button>
        </form>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto mt-10 px-4 pb-12 max-w-7xl">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="stats-card card-hover">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm opacity-80">Total Kegiatan</p>
                        <p class="text-3xl font-bold mt-1">{{ $kegiatans->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-full">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Section -->
        <div class="bg-white p-8 rounded-2xl shadow-xl card-hover mb-12">
            <h2 class="text-3xl font-bold mb-8 text-center text-blue-700 flex items-center justify-center">
                <i class="fas fa-upload mr-4 text-3xl"></i> Upload Kegiatan Baru
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                    <p class="text-lg">{{ $errors->first() }}</p>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-3 text-xl"></i>
                    <p class="text-lg">{{ session('success') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('kegiatan.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Upload Gambar -->
                <div class="mb-5">
                    <label class="block font-medium mb-2 text-gray-700">
                        <i class="fas fa-image mr-2 text-blue-500"></i>Upload Gambar
                    </label>
                    <div class="flex items-center justify-center w-full">
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer border-gray-300 hover:border-blue-400 hover:bg-blue-50 transition-all duration-200">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk
                                        upload</span> atau drag and drop</p>
                                <p class="text-xs text-gray-500">PNG, JPG, JPEG (Max. 5MB)</p>
                            </div>
                            <input id="gambar" type="file" name="gambar" class="hidden" accept="image/*" required />
                        </label>
                    </div>
                    <div id="imagePreview" class="mt-4 hidden">
                        <p class="text-sm text-gray-600 mb-2">Preview:</p>
                        <img id="previewImage" class="image-preview w-full border rounded-lg shadow-sm">
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-6">
                    <label class="block font-medium mb-3 text-gray-700 text-lg">
                        <i class="fas fa-align-left mr-2 text-blue-500"></i>Deskripsi Kegiatan
                    </label>
                    <textarea name="deskripsi" rows="4"
                        class="w-full border-2 rounded-xl px-5 py-4 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        placeholder="Masukkan deskripsi kegiatan secara detail..." required></textarea>
                </div>

                <!-- Tanggal Kegiatan -->
                <div class="mb-8">
                    <label class="block font-medium mb-3 text-gray-700 text-lg">
                        <i class="fas fa-calendar-day mr-2 text-blue-500"></i>Tanggal Kegiatan
                    </label>
                    <input type="date" name="tanggal"
                        class="w-full border-2 rounded-xl px-5 py-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        required>
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 text-xl rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 flex items-center justify-center btn shadow-lg">
                    <i class="fas fa-save mr-3 text-xl"></i> Simpan Kegiatan
                </button>
            </form>
        </div>

        <!-- Daftar Kegiatan Section -->
        <div class="bg-white p-8 rounded-2xl shadow-xl card-hover">
            <h2 class="text-3xl font-bold mb-8 text-center text-blue-700 flex items-center justify-center">
                <i class="fas fa-list mr-4 text-3xl"></i> Daftar Kegiatan
            </h2>

            @if ($kegiatans->isEmpty())
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-5"></i>
                    <p class="text-gray-500 text-xl mb-2">Belum ada kegiatan yang diupload.</p>
                    <p class="text-gray-400">Mulai dengan mengupload kegiatan pertama Anda!</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-xl shadow-inner">
                    <table class="w-full table-auto text-lg">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 text-left text-lg">
                                <th class="px-6 py-4 font-bold rounded-tl-xl">Gambar</th>
                                <th class="px-6 py-4 font-bold">Deskripsi</th>
                                <th class="px-6 py-4 font-bold">Tanggal</th>
                                <th class="px-6 py-4 font-bold rounded-tr-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kegiatans as $kegiatan)
                                <tr class="border-b border-gray-200 table-row hover:bg-blue-50 transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="border rounded-xl overflow-hidden shadow-sm">
                                            <img src="{{ asset('uploads/kegiatan/' . $kegiatan->gambar) }}"
                                                alt="Gambar Kegiatan" class="w-full h-56 object-cover">
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-gray-700 font-medium">{{ Str::limit($kegiatan->deskripsi, 70) }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="bg-blue-100 text-blue-700 py-2 px-4 rounded-full text-sm font-medium inline-flex items-center">
                                            <i class="fas fa-calendar-day mr-2"></i>
                                            {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('kegiatan.edit', $kegiatan->id) }}"
                                                class="bg-yellow-500 text-white px-4 py-2.5 rounded-xl hover:bg-yellow-600 flex items-center btn shadow-md">
                                                <i class="fas fa-edit mr-2"></i> Edit
                                            </a>
                                            <form action="{{ route('kegiatan.destroy', $kegiatan->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 text-white px-4 py-2.5 rounded-xl hover:bg-red-600 flex items-center btn shadow-md">
                                                    <i class="fas fa-trash mr-2"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    
    <footer class="mt-8 py-4 text-center text-gray-600 text-sm">
        <p>© {{ date('Y') }} Dashboard Admin. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById('gambar').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const previewDiv = document.getElementById('imagePreview');
            const previewImage = document.getElementById('previewImage');

            if (file) {
                const label = document.querySelector('.file-upload-area');
                if (label) {
                    label.innerHTML = `
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="fas fa-file-image text-4xl text-blue-500 mb-3"></i>
                            <p class="text-lg text-gray-700 font-medium">${file.name}</p>
                            <p class="text-sm text-gray-500">${(file.size / 1024 / 1024).toFixed(2)} MB</p>
                        </div>
                    `;
                }

                // Show image preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                    previewDiv.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // Drag and drop functionality
        const fileUploadArea = document.querySelector('.file-upload-area');
        const fileInput = document.getElementById('gambar');

        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.classList.add('border-blue-400', 'bg-blue-50');
        });

        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.classList.remove('border-blue-400', 'bg-blue-50');
        });

        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.classList.remove('border-blue-400', 'bg-blue-50');

            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                const event = new Event('change');
                fileInput.dispatchEvent(event);
            }
        });
    </script>
</body>

</html>