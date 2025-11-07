<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DKP2BSATPOLPP</title>
    <style>
        body {
            scroll-behavior: smooth;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Styles */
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
            color: #7e805d;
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
            background-color: #7e805d;
            transition: height 0.25s ease;
            border-radius: 8px;
        }

        .dropdown-menu a:hover::before {
            height: 70%;
        }

        /* Mobile Menu Styles */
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

        /* Burger Icon Animation */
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
            background: #7e805d;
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

        .header-image {
            width: 80%;
            max-height: 500vh;
            object-fit: contain;
            margin: 4rem auto 0 auto;
            padding: 1rem;
            background-color: #f8fafc;
            display: block;
        }

        footer {
            background-color: #7e805d;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        /* Utility Classes */
        .transition-all {
            transition-property: all;
        }

        .duration-300 {
            transition-duration: 300ms;
        }

        .ease-in-out {
            transition-timing-function: ease-in-out;
        }

        /* Scrollbar Styles */
        #mobile-menu::-webkit-scrollbar {
            width: 6px;
        }

        #mobile-menu::-webkit-scrollbar-thumb {
            background-color: rgba(100, 100, 100, 0.3);
            border-radius: 3px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.7);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 8px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.8);
            cursor: zoom-out;
            transition: transform 0.3s ease;
        }

        .modal-content:hover {
            transform: scale(1.02);
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.9);
        }

        .shadowed-image {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: box-shadow 0.3s ease;
            border-radius: 8px;
        }

        .shadowed-image:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body>
    <nav class="bg-transparent fixed w-full top-0 left-0 z-50 transition-all duration-500">
        <div class="max-w-10xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <a href="{{ route('HomePage') }}" class="flex items-center space-x-2">
                        <img src="{{ asset('assets/logoDamkar.png') }}" alt="Logo2"
                            class="h-7 w-auto transition-all duration-500" />
                        <img src="{{ asset('assets/logoBPBD.png') }}" alt="Logo1"
                            class="h-7 w-auto transition-all duration-500" />
                        <img src="{{ asset('assets/logoPolpp.png') }}" alt="Logo3"
                            class="h-7 w-auto transition-all duration-500" />
                        <img src="{{ asset('assets/logoPPS.png') }}" alt="Logo4"
                            class="h-7 w-auto transition-all duration-500" />

                        <div id="header-divider" class="w-px h-8 bg-white mx-3 transition-all duration-500"></div>
                        <div class="flex flex-col text-center leading-tight transition-all duration-500"
                            id="header-text">
                            <span id="header-title"
                                class="text-left text-lg font-bold text-white transition-all duration-500">
                                DKP2BSATPOLPP
                            </span>
                            <span id="header-subtitle"
                                class="text-left text-[10px] text-gray-200 font-medium tracking-wide transition-all duration-500">
                                Provinsi Papua Selatan
                            </span>
                        </div>

                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="{{ route('HomePage') }}"
                        class="nav-link text-white hover:text-[#bbbd8a] transition-all duration-300 font-semibold">Beranda</a>

                    <div class="relative dropdown-wrapper">
                        <button
                            class="flex items-center nav-link text-white hover:text-[#bbbd8a] transition-all duration-300 focus:outline-none font-semibold">
                            Profile
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-menu absolute left-0 mt-0 bg-white rounded shadow-lg min-w-max">
                            <a href="{{ route('profilbadan') }}"
                                class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Profil Badan</a>
                            <a href="{{ route('HalamanStrukturOrganisasi') }}"
                                class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Struktur
                                Organisasi</a>
                            <a href="{{ route('Halamandamkar') }}"
                                class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Penanggulangan Kebakaran dan
                                Penyelamatan</a>
                            <a href="{{ route('HalamanBPBD') }}"
                                class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Penanggulangan Bencana</a>
                            <a href="{{ route('HalamanSATPOLPP') }}"
                                class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Ketentraman dan Ketertiban
                                Umum</a>
                        </div>
                    </div>

                    <a href="{{ route('sambutan') }}"
                        class="nav-link text-white hover:text-[#bbbd8a] transition-all duration-300 font-semibold">Sambutan
                        Kepala Badan</a>

                    <a href="{{ route('HalamanGaleriDokumentasi') }}"
                        class="nav-link text-white hover:text-[#bbbd8a] transition-all duration-300 font-semibold">Galeri
                        Dokumentasi</a>
                    <a href="{{ route('dokumenPublik') }}"
                        class="nav-link text-white hover:text-[#bbbd8a] transition-all duration-300 font-semibold">Dokumen
                        Publik</a>
                    <a href="{{ route('kontak') }}"
                        class="nav-link text-white hover:text-[#bbbd8a] transition-all duration-300 font-semibold">Kontak</a>
                </div>

                <!-- Burger Menu Button -->
                <div class="flex items-center md:hidden">
                    <button id="burger-menu" class="text-gray-900 focus:outline-none transition-all duration-300">
                        <div class="burger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="md:hidden">
            <!-- Logo + Title -->
            <div class="px-4 py-6 flex flex-col items-center border-b border-gray-200">
                <div class="flex space-x-2 mb-2">
                    <img src="{{ asset('assets/logoDamkar.png') }}" alt="Logo Damkar" class="h-10 w-auto">
                    <img src="{{ asset('assets/logoBPBD.png') }}" alt="Logo BPBD" class="h-10 w-auto">
                    <img src="{{ asset('assets/logoPolpp.png') }}" alt="Logo Polpp" class="h-10 w-auto">
                </div>
                <span class="text-lg font-bold text-[#7e805d] text-center">DKP2BSATPOLPP</span>
            </div>

            <!-- Menu Links -->
            <a href="{{ route('HomePage') }}"
                class="block px-4 py-2 text-gray-800 hover:bg-gray-100 font-semibold">Beranda</a>

            <div>
                <button id="mobile-dropdown-btn"
                    class="w-full text-left px-4 py-2 flex items-center justify-between text-gray-800 hover:bg-gray-100 font-semibold focus:outline-none">
                    Profile
                    <svg class="w-4 h-4 ml-1 transition-transform duration-200" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div id="mobile-dropdown-menu" class="bg-gray-50">
                    <a href="{{ route('profilbadan') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Profil
                        Badan</a>

                    <a href="{{ route('HalamanStrukturOrganisasi') }}"
                        class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                        Struktur Organisasi
                    </a>
                    <a href="{{ route('Halamandamkar') }}"
                        class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Penanggulangan Kebakaran dan
                        Penyelamatan</a>
                    <a href="{{ route('HalamanBPBD') }}"
                        class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Penanggulangan Bencana</a>
                    <a href="{{ route('HalamanSATPOLPP') }}"
                        class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Ketentraman dan Ketertiban Umum</a>
                </div>
            </div>

            <a href="{{ route('sambutan') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 font-semibold">
                Sambutan Kepala Badan
            </a>

            <a href="{{ route('HalamanGaleriDokumentasi') }}"
                class="block px-4 py-2 text-gray-800 hover:bg-gray-100 font-semibold">
                Galeri Dokumentasi
            </a>
            <a href="{{ route('dokumenPublik') }}"
                class="block px-4 py-2 text-gray-800 hover:bg-gray-100 font-semibold">
                Dokumen Publik
            </a>
            <a href="{{ route('kontak') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 font-semibold">
                Kontak
            </a>
        </div>
    </nav>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const navbar = document.querySelector("nav");
            const title = document.getElementById("header-title");
            const divider = document.getElementById("header-divider");
            const navLinks = document.querySelectorAll(".nav-link");

            // Deteksi halaman beranda
            const isHomePage = window.location.pathname === "/" || window.location.pathname.includes("HomePage");

            function updateNavbar() {
                if (!isHomePage) {
                    navbar.classList.add("bg-white", "shadow-md");
                    navbar.classList.remove("bg-transparent");
                    title.classList.remove("text-white");
                    title.classList.add("text-[#7e805d]");
                    divider.classList.remove("bg-white");
                    divider.classList.add("bg-[#7e805d]");
                    navLinks.forEach(link => {
                        link.classList.remove("text-white");
                        link.classList.add("text-[#7e805d]");
                    });
                    return;
                }

                if (window.scrollY > 150) {
                    navbar.classList.add("bg-white", "shadow-md");
                    navbar.classList.remove("bg-transparent");
                    title.classList.remove("text-white");
                    title.classList.add("text-[#7e805d]");
                    divider.classList.remove("bg-white");
                    divider.classList.add("bg-[#7e805d]");
                    navLinks.forEach(link => {
                        link.classList.remove("text-white");
                        link.classList.add("text-[#7e805d]");
                    });
                } else {
                    navbar.classList.remove("bg-white", "shadow-md");
                    navbar.classList.add("bg-transparent");
                    title.classList.add("text-white");
                    title.classList.remove("text-[#7e805d]");
                    divider.classList.add("bg-white");
                    divider.classList.remove("bg-[#7e805d]");
                    navLinks.forEach(link => {
                        link.classList.add("text-white");
                        link.classList.remove("text-[#7e805d]");
                    });
                }
            }

            updateNavbar();
            window.addEventListener("scroll", updateNavbar);

            // Burger menu
            const burger = document.getElementById("burger-menu");
            const burgerIcon = document.querySelector(".burger-icon");
            const mobileMenu = document.getElementById("mobile-menu");
            const mobileDropdownBtn = document.getElementById("mobile-dropdown-btn");
            const mobileDropdownMenu = document.getElementById("mobile-dropdown-menu");
            const dropdownIcon = mobileDropdownBtn.querySelector("svg");
            mobileDropdownMenu.style.display = 'none';

            const closeAllMobileMenus = () => {
                burgerIcon.classList.remove("open");
                mobileMenu.classList.remove("open");
                mobileDropdownMenu.style.display = 'none';
                mobileDropdownMenu.classList.remove('open');
                dropdownIcon.classList.remove("rotate-180");
                const overlay = document.getElementById("mobile-menu-overlay");
                if (overlay) overlay.remove();
            };

            burger.addEventListener("click", () => {
                const isOpening = !mobileMenu.classList.contains("open");
                if (isOpening) {
                    burgerIcon.classList.add("open");
                    mobileMenu.classList.add("open");
                    const overlay = document.createElement("div");
                    overlay.id = "mobile-menu-overlay";
                    overlay.className = "fixed inset-0 bg-black bg-opacity-50 z-40";
                    overlay.addEventListener("click", closeAllMobileMenus);
                    document.body.appendChild(overlay);
                } else {
                    closeAllMobileMenus();
                }
            });

            mobileDropdownBtn.addEventListener("click", (e) => {
                e.stopPropagation();
                if (mobileDropdownMenu.style.display === 'none' || !mobileDropdownMenu.classList.contains('open')) {
                    mobileDropdownMenu.style.display = 'block';
                    mobileDropdownMenu.classList.add('open');
                    dropdownIcon.classList.add("rotate-180");
                } else {
                    mobileDropdownMenu.style.display = 'none';
                    mobileDropdownMenu.classList.remove('open');
                    dropdownIcon.classList.remove("rotate-180");
                }
            });

            // Dropdown desktop
            const dropdownWrapper = document.querySelector(".dropdown-wrapper");
            let hideTimeout;
            dropdownWrapper.addEventListener("mouseenter", () => {
                clearTimeout(hideTimeout);
                dropdownWrapper.querySelector(".dropdown-menu").classList.add("show");
            });
            dropdownWrapper.addEventListener("mouseleave", () => {
                hideTimeout = setTimeout(() => {
                    dropdownWrapper.querySelector(".dropdown-menu").classList.remove("show");
                }, 200);
            });
        });
    </script>

    <script>
        window.addEventListener('scroll', () => {
            const headerTitle = document.getElementById('header-title');
            const headerSubtitle = document.getElementById('header-subtitle');
            const headerText = document.getElementById('header-text');

            if (window.scrollY > 50) {
                // Saat discroll ke bawah
                headerTitle.classList.remove('text-lg', 'text-white');
                headerTitle.classList.add('text-base', 'text-[#7e805d]'); // lebih kecil & berubah warna

                headerSubtitle.classList.remove('text-gray-200');
                headerSubtitle.classList.add('text-[#7e805d]'); // warna lebih gelap

                headerText.classList.add('scale-95', 'opacity-90'); // sedikit mengecil
            } else {
                // Saat kembali ke atas
                headerTitle.classList.add('text-lg', 'text-white');
                headerTitle.classList.remove('text-base', 'text-[#7e805d]');

                headerSubtitle.classList.add('text-gray-200');
                headerSubtitle.classList.remove('text-gray-700');

                headerText.classList.remove('scale-95', 'opacity-90');
            }
        });
    </script>

</body>

</html>