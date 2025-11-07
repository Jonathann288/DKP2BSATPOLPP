@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', '')

@section('content')
    <style>
        /* ==== VARIABEL WARNA ==== */
        :root {
            --satpolpp-primary: #4f5126;
            --satpolpp-secondary: #7e805d;
            --bpbd-primary: #ea580c;
            --bpbd-secondary: #fdba74;
            --damkar-primary: #1d4ed8;
            --damkar-secondary: #60a5fa;
        }

        /* ==== TAB STYLE ==== */
        .tab-btn {
            position: relative;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: #4b5563;
            transition: all 0.3s ease;
            border-radius: 8px 8px 0 0;
        }

        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            transform-origin: center;
            width: 80%;
            height: 3px;
            border-radius: 2px;
            transition: transform 0.3s ease;
        }

        .tab-btn:hover {
            color: #111827;
            background-color: #f9fafb;
        }

        .tab-btn:hover::after {
            transform: translateX(-50%) scaleX(1);
        }

        .tab-btn.active {
            color: #111827;
            background-color: #f3f4f6;
        }

        .tab-btn.active::after {
            transform: translateX(-50%) scaleX(1);
        }

        .tab-btn[data-target="pemerintahan"]::after {
            background-color: var(--satpolpp-primary);
        }

        .tab-btn[data-target="pembangunan"]::after {
            background-color: var(--bpbd-primary);
        }

        .tab-btn[data-target="kemasyarakatan"]::after {
            background-color: var(--damkar-primary);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.4s ease-in-out;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==== NAVIGASI CEPAT ==== */
        .nav-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border-radius: 10px;
        }

        .nav-btn .icon,
        .nav-btn .text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.4s ease;
        }

        .nav-btn .text {
            opacity: 0;
        }

        .nav-btn:hover .icon {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.8);
        }

        .nav-btn:hover .text {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        /* ==== STATISTIC CARDS ==== */
        .stat-card {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card.blue::before {
            background-color: #3b82f6;
        }

        .stat-card.green::before {
            background-color: #10b981;
        }

        .stat-card.yellow::before {
            background-color: #f59e0b;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .logo-item:hover {
            transform: scale(1.05);
        }

        .logo-label {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            opacity: 0.8;
        }
    </style>

    {{-- ==== TAB BIDANG ==== --}}
    <div class="bg-white rounded-xl shadow-md p-4 mb-6">
        <div class="flex items-center justify-between border-b pb-3">
            <!-- Tombol Tab di kiri -->
            <div class="flex flex-wrap gap-2 md:gap-6">
                <button class="tab-btn active" data-target="pemerintahan">
                    SATPOLPP
                </button>
                <button class="tab-btn" data-target="pembangunan">
                    BPBD
                </button>
                <button class="tab-btn" data-target="kemasyarakatan">
                    DAMKAR
                </button>
            </div>

            <!-- Logo di kanan -->
            <div class="flex items-center gap-4">
                <div class="flex flex-col items-center">
                    <img src="{{ asset('assets/logoDamkar2.png') }}" alt="Logo DAMKAR" class="w-10 h-10 object-contain">
                </div>
                <div class="flex flex-col items-center">
                    <img src="{{ asset('assets/logoBPBD2.png') }}" alt="Logo BPBD" class="w-16 h-10 object-contain">
                </div>
                <div class="flex flex-col items-center">
                    <img src="{{ asset('assets/logoPolpp.png') }}" alt="Logo SATPOLPP" class="w-10 h-10 object-contain">
                </div>
            </div>
        </div>
    </div>


    {{-- ==== BIDANG SATPOLPP ==== --}}
    <div id="pemerintahan" class="tab-content active">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md lg:col-span-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                    Statistik Bidang SATPOLPP
                </h2>
                <p class="text-gray-600 mb-6">Ringkasan data dan konten untuk bidang SATPOLPP</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="stat-card blue bg-blue-50 border border-blue-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Foto Kegiatan</h3>
                            <p class="text-3xl font-bold text-blue-700">{{ $satpolpp['foto'] }}</p>
                        </div>
                    </div>

                    <div class="stat-card green bg-green-50 border border-green-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Deskripsi</h3>
                            <p class="text-3xl font-bold text-green-700">{{ $satpolpp['deskripsi'] }}</p>
                        </div>
                    </div>

                    <div class="stat-card yellow bg-yellow-50 border border-yellow-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Tupoksi</h3>
                            <p class="text-3xl font-bold text-yellow-700">{{ $satpolpp['tupoksi'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Navigasi Cepat</h2>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <a href="/admin/sambutan"
                        class="nav-btn bg-[#7e805d] hover:bg-[#4f5126] text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-user fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Kelola Sambutan</span>
                    </a>
                    <a href="/admin/carousel-hero"
                        class="nav-btn bg-[#7e805d] hover:bg-[#4f5126] text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-image fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Carousels</span>
                    </a>
                    <a href="/admin/profilbadan"
                        class="nav-btn bg-[#7e805d] hover:bg-[#4f5126] text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-building fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Profil Badan</span>
                    </a>
                    <a href="/admin/strukturorganisasiAdmin"
                        class="nav-btn bg-[#7e805d] hover:bg-[#4f5126] text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-sitemap fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Struktur Organisasi</span>
                    </a>
                    <a href="/admin/dokumenPublikAdmin"
                        class="nav-btn bg-[#7e805d] hover:bg-[#4f5126] text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-file fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Dokumen Publik</span>
                    </a>
                    <a href="/admin/kontakAdmin"
                        class="nav-btn bg-[#7e805d] hover:bg-[#4f5126] text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-phone fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Kontak</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ==== BIDANG BPBD ==== --}}
    <div id="pembangunan" class="tab-content">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md lg:col-span-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                    Statistik Bidang BPBD
                </h2>
                <p class="text-gray-600 mb-6">Ringkasan data dan konten untuk bidang BPBD</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="stat-card blue bg-blue-50 border border-blue-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Foto Kegiatan</h3>
                            <p class="text-3xl font-bold text-blue-700">{{ $bpbd['foto'] }}</p>
                        </div>
                    </div>

                    <div class="stat-card green bg-green-50 border border-green-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Deskripsi</h3>
                            <p class="text-3xl font-bold text-green-700">{{ $bpbd['deskripsi'] }}</p>
                        </div>
                    </div>

                    <div class="stat-card yellow bg-yellow-50 border border-yellow-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Tupoksi</h3>
                            <p class="text-3xl font-bold text-yellow-700">{{ $bpbd['tupoksi'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Navigasi Cepat</h2>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <a href="/admin/sambutan"
                        class="nav-btn bg-orange-500 hover:bg-orange-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-user fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Kelola Sambutan</span>
                    </a>
                    <a href="/admin/carousel-hero"
                        class="nav-btn bg-orange-500 hover:bg-orange-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-image fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Carousels</span>
                    </a>
                    <a href="/admin/profilbadan"
                        class="nav-btn bg-orange-500 hover:bg-orange-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-building fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Profil Badan</span>
                    </a>
                    <a href="/admin/strukturorganisasiAdmin"
                        class="nav-btn bg-orange-500 hover:bg-orange-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-sitemap fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Struktur Organisasi</span>
                    </a>
                    <a href="/admin/dokumenPublikAdmin"
                        class="nav-btn bg-orange-500 hover:bg-orange-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-file fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Dokumen Publik</span>
                    </a>
                    <a href="/admin/kontakAdmin"
                        class="nav-btn bg-orange-500 hover:bg-orange-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-phone fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Kontak</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ==== BIDANG DAMKAR ==== --}}
    <div id="kemasyarakatan" class="tab-content">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md lg:col-span-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                    Statistik Bidang DAMKAR
                </h2>
                <p class="text-gray-600 mb-6">Ringkasan data dan konten untuk bidang DAMKAR</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="stat-card blue bg-blue-50 border border-blue-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Foto Kegiatan</h3>
                            <p class="text-3xl font-bold text-blue-700">{{ $damkar['foto'] }}</p>
                        </div>
                    </div>

                    <div class="stat-card green bg-green-50 border border-green-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Deskripsi</h3>
                            <p class="text-3xl font-bold text-green-700">{{ $damkar['deskripsi'] }}</p>
                        </div>
                    </div>

                    <div class="stat-card yellow bg-yellow-50 border border-yellow-100 p-6">
                        <div class="flex flex-col items-center justify-center text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Tupoksi</h3>
                            <p class="text-3xl font-bold text-yellow-700">{{ $damkar['tupoksi'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Navigasi Cepat</h2>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <a href="/admin/sambutan"
                        class="nav-btn bg-blue-500 hover:bg-blue-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-user fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Kelola Sambutan</span>
                    </a>
                    <a href="/admin/carousel-hero"
                        class="nav-btn bg-blue-500 hover:bg-blue-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-image fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Carousels</span>
                    </a>
                    <a href="/admin/profilbadan"
                        class="nav-btn bg-blue-500 hover:bg-blue-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-building fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Profil Badan</span>
                    </a>
                    <a href="/admin/strukturorganisasiAdmin"
                        class="nav-btn bg-blue-500 hover:bg-blue-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-sitemap fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Struktur Organisasi</span>
                    </a>
                    <a href="/admin/dokumenPublikAdmin"
                        class="nav-btn bg-blue-500 hover:bg-blue-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-file fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Dokumen Publik</span>
                    </a>
                    <a href="/admin/kontakAdmin"
                        class="nav-btn bg-blue-500 hover:bg-blue-600 text-white py-12 rounded-lg shadow-md">
                        <i class="fa fa-phone fa-2x icon"></i>
                        <span class="text text-sm font-semibold">Kontak</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const buttons = document.querySelectorAll('.tab-btn');
        const contents = document.querySelectorAll('.tab-content');

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                buttons.forEach(b => b.classList.remove('active'));
                contents.forEach(c => c.classList.remove('active'));

                button.classList.add('active');
                document.getElementById(button.dataset.target).classList.add('active');
            });
        });
    </script>
@endsection