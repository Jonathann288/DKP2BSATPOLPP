<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Meta SEO -->
    <meta name="description" content="DKP2BSATPOLPP Provinsi Papua Selatan - Informasi resmi dan layanan publik.">
    <meta name="keywords" content="DKP2BSATPOLPP, Papua Selatan, Satpol PP, BPBD, Damkar, Dokumen Publik">
    <meta name="author" content="DKP2BSATPOLPP">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="@yield('title', 'DKP2BSATPOLPP')">
    <meta property="og:description"
        content="DKP2BSATPOLPP Provinsi Papua Selatan - Informasi resmi dan layanan publik.">
    <meta property="og:image" content="{{ asset('assets/logoPolpp.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'DKP2BSATPOLPP')">
    <meta name="twitter:description"
        content="DKP2BSATPOLPP Provinsi Papua Selatan - Informasi resmi dan layanan publik.">
    <meta name="twitter:image" content="{{ asset('assets/logoPolpp.png') }}">

    <title>@yield('title', 'DKP2BSATPOLPP')</title>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="icon" href="@yield('favicon', asset('assets/logoPolpp.png'))" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        body {
            scroll-behavior: smooth;
        }

        /* Dropdown */
        .dropdown-menu {
            transition: opacity 0.3s ease, transform 0.3s ease;
            opacity: 0;
            transform: translateY(10px) scale(0.95);
            pointer-events: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-radius: 0.5rem;
        }

        .dropdown-menu.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .dropdown-menu a {
            position: relative;
            transition: all 0.25s ease;
        }

        .dropdown-menu a:hover {
            background-color: #eff6ff;
            color: #1d4ed8;
            padding-left: 1.5rem;
        }

        .dropdown-menu a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 0%;
            width: 4px;
            background-color: #1d4ed8;
            transition: height 0.25s ease;
            border-radius: 2px;
        }

        .dropdown-menu a:hover::before {
            height: 70%;
        }

        /* Mobile */
        #mobile-dropdown-menu {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            display: none;
        }

        #mobile-dropdown-menu.open {
            max-height: 500px;
            opacity: 1;
            display: block;
        }

        #mobile-menu {
            position: fixed;
            top: 0;
            right: 0;
            width: 70vw;
            max-width: 300px;
            height: 100vh;
            background-color: white;
            border-left: 1px solid #e5e7eb;
            box-shadow: -4px 0 6px rgba(0, 0, 0, 0.1);
            transform: translateX(100%);
            transition: transform 0.3s ease;
            z-index: 60;
            overflow-y: auto;
            padding-top: 4rem;
        }

        #mobile-menu.open {
            transform: translateX(0);
        }

        .burger-icon {
            width: 24px;
            height: 24px;
            position: relative;
            transform: rotate(0deg);
            transition: .5s ease-in-out;
            cursor: pointer;
        }

        .burger-icon span {
            display: block;
            position: absolute;
            height: 2px;
            width: 100%;
            background: #1f2937;
            border-radius: 1px;
            opacity: 1;
            left: 0;
            transform: rotate(0deg);
            transition: .25s ease-in-out;
        }

        .burger-icon span:nth-child(1) {
            top: 4px;
        }

        .burger-icon span:nth-child(2),
        .burger-icon span:nth-child(3) {
            top: 12px;
        }

        .burger-icon span:nth-child(4) {
            top: 20px;
        }

        .burger-icon.open span:nth-child(1) {
            top: 12px;
            width: 0%;
            left: 50%;
        }

        .burger-icon.open span:nth-child(2) {
            transform: rotate(45deg);
        }

        .burger-icon.open span:nth-child(3) {
            transform: rotate(-45deg);
        }

        .burger-icon.open span:nth-child(4) {
            top: 12px;
            width: 0%;
            left: 50%;
        }

        #mobile-menu::-webkit-scrollbar {
            width: 6px;
        }

        #mobile-menu::-webkit-scrollbar-thumb {
            background-color: rgba(100, 100, 100, 0.3);
            border-radius: 3px;
        }

        /* 🔥 Loading Screen Styles */
        #loading-screen {
            position: fixed;
            inset: 0;
            background-color: #ffffffff;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            transition: opacity 0.7s ease;
        }

        #loading-screen.fade-out {
            opacity: 0;
            pointer-events: none;
        }

        /* Animasi popup logo sekali */
        @keyframes popup-once {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            50% {
                transform: scale(1.2);
                opacity: 1;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .popup-logo-once {
            animation: popup-once 0.8s ease-out forwards;
        }

        .popup-delay1 {
            animation-delay: 0s;
        }

        .popup-delay2 {
            animation-delay: 0.2s;
        }

        .popup-delay3 {
            animation-delay: 0.4s;
        }

        /* Sedikit bounce tambahan */
        @keyframes bounce-once {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .bounce-logo {
            animation: bounce-once 0.8s ease-in-out forwards;
        }

        section {
            scroll-margin-top: 6rem;
            /* sesuai tinggi header */
        }

        .garis-vertikal {
            border-left: 2px solid white;
            /* Lebar, gaya, dan warna garis */
            height: 100px;
            /* Tinggi garis */
            margin-left: 20px;
            /* Opsional: Jarak dari elemen lain */
            margin-right: 20px;
            /* Opsional: Jarak dari elemen lain */
        }
    </style>

    @stack('styles')
</head>

<body class="bg-white">
    @if (Route::currentRouteName() === 'HomePage')
        <div id="loading-screen"
            class="fixed inset-0 flex flex-col items-center justify-center bg-white text-white z-[9999]">

            <div class="flex flex-col items-center justify-center mb-8 text-center">
                <!-- Deretan Logo -->
                <div class="flex flex-row flex-wrap items-center justify-center gap-6 mb-6">
                    <img src="{{ asset('assets/logoDamkar2.png') }}" alt="Logo Damkar"
                        class="w-20 h-20 object-contain popup-logo-once popup-delay1">
                    <img src="{{ asset('assets/logoBPBD2.png') }}" alt="Logo BPBD"
                        class="w-36 h-20 object-contain popup-logo-once popup-delay2">
                    <img src="{{ asset('assets/logoPolpp.png') }}" alt="Logo Satpol PP"
                        class="w-20 h-20 object-contain popup-logo-once popup-delay3">
                </div>

                <!-- Teks di bawah logo -->
                <h2 class="text-4xl font-bold leading-tight text-[#7e805d]">
                    DKP2BSATPOLPP<br>
                    <span class="text-lg font-medium">Provinsi Papua Selatan</span>
                </h2>
            </div>

        </div>
    @endif

    {{-- Navbar --}}
    @extends('partials.navbar')

    {{-- Konten utama --}}
    <main class="-mt-8 pt-24">
        @yield('content')
    </main>


    {{-- Footer --}}
    <footer class="text-white py-4 mt-8" style="background-color: #7e805d;">
        <div class="max-w-10xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Bagian Logo -->
            <div
                class="flex flex-row flex-wrap items-center justify-center md:justify-start gap-3 mb-8 text-center md:text-left">
                <img src="{{ asset('assets/logoDamkar2.png') }}" alt="Logo Damkar" class="w-14 h-14 object-contain">
                <img src="{{ asset('assets/logoBPBD.png') }}" alt="Logo BPBD" class="w-24 h-14 object-contain">
                <img src="{{ asset('assets/logoPolpp.png') }}" alt="Logo Satpol PP" class="w-14 h-14 object-contain">
                <div class="garis-vertikal"></div>
                <h2 class="text-2xl font-bold leading-tight text-center md:text-left">
                    DKP2BSATPOLPP<br>
                    <span class="text-sm font-medium">Provinsi Papua Selatan</span>
                </h2>
            </div>

            <!-- Grid isi footer -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                <div class="space-y-4">
                    <h3 class="text-xl font-bold border-b-2 border-white pb-2">Alamat</h3>
                    <div class="flex justify-center md:justify-start items-start space-x-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mt-1 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <p>{{ $kontakFooter->alamat ?? 'info@papuaselatan.go.id' }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-xl font-bold border-b-2 border-white pb-2">Kontak</h3>
                    <div class="space-y-3">
                        <div class="flex justify-center md:justify-start items-center space-x-3">
                            <i class="fa-regular fa-envelope"></i>
                            <span>{{ $kontakFooter->email ?? 'Email Belum Tersedia' }}</span>
                        </div>
                        <div class="flex justify-center md:justify-start items-center space-x-3">
                            <i class="fa-solid fa-phone"></i>
                            <span>{{ $kontakFooter->notlp ?? 'Nomor Telepon Belum Tersedia' }}</span>
                        </div>
                        <div class="flex justify-center md:justify-start items-center space-x-3">
                            <i class="fa-regular fa-clock"></i>
                            <div class="text-left">
                                <span>Senin - Kamis : 07:30 - 16:00 WIT</span><br />
                                <span>Jumat : 07:30 - 16:30 WIT</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-xl font-bold border-b-2 border-white pb-2">Lokasi</h3>
                    <div class="w-full h-48 rounded overflow-hidden shadow-lg">
                        <iframe
                            src="{{ $kontakFooter->maps }}"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            <div class="border-t border-white mt-8 pt-4 text-center text-white">
                <p>© 2025 <strong>KOMINFO</strong> Papua Selatan, All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 1000, once: true });
        });

        // 🔥 Loading Screen hanya aktif di beranda
        @if (Request::is('/'))
            window.addEventListener('load', () => {
                const loader = document.getElementById('loading-screen');
                setTimeout(() => {
                    loader.classList.add('fade-out');
                    setTimeout(() => loader.style.display = 'none', 700);
                }, 800);
            });
        @endif
    </script>

    <style>
        /* Animasi Bounce dengan delay berbeda */
        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .animate-bounce-delay1 {
            animation: bounce 1s infinite ease-in-out;
        }

        .animate-bounce-delay2 {
            animation: bounce 1s infinite ease-in-out 0.2s;
        }

        .animate-bounce-delay3 {
            animation: bounce 1s infinite ease-in-out 0.4s;
        }
    </style>

    @stack('scripts')
</body>

</html>