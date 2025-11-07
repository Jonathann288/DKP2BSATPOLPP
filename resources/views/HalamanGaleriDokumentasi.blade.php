@extends('layouts.app')
@section('title', 'Galeri Dokumentasi - DKP2BSATPOLPP')

@section('content')
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
        }

        /* === GALERI ITEM === */
        .gallery-item {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .gallery-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .border-custom {
            border-left: 4px solid #7e805d;
        }

        header {
            animation: fadeInHeader 1.2s ease forwards;
        }

        @keyframes fadeInHeader {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <header class="relative text-center py-24 bg-cover bg-center bg-fixed"
        style="background-image:url('{{ asset('assets/background2.jpg') }}');">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="relative z-10">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-4 drop-shadow-lg animate__animated animate__fadeInDown">
                Galeri Dokumentasi
            </h1>
            <p class="text-gray-200 text-lg max-w-xl mx-auto mb-8 animate__animated animate__fadeInUp">
                Dinas Kebakaran dan Penyelamatan, Penanggulangan Bencana dan Satuan Polisi Pamong Praja
            </p>
        </div>
    </header>

    <div class="container mx-auto px-6 py-16">

        {{-- ============================= BPBD ============================= --}}
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-l-4 border-orange-500 pl-3">
                Dokumentasi Penanggulangan Bencana
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach ($bpbd as $item)
                    <a href="{{ route('bpbd.show', $item->id) }}"
                        class="gallery-item bg-white rounded-md overflow-hidden shadow-md block">
                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-64 object-cover" loading="lazy">
                        <div class="p-5">
                            <h3 class="font-semibold text-lg text-gray-800 mb-2 leading-tight">
                                {{ $item->title }}
                            </h3>           
                            <p class="text-sm text-gray-500 flex items-center">
                                <i class="far fa-calendar-alt mr-2"></i>
                                {{ \Carbon\Carbon::parse($item->date)->locale('id')->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- ============================= DAMKAR ============================= --}}
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-l-4 border-blue-600 pl-3">
                Dokumentasi Penanggulangan Kebakaran dan Penyelamatan
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach ($damkar as $item)
                    <a href="{{ route('damkar.show', $item->id) }}"
                        class="gallery-item bg-white rounded-md overflow-hidden shadow-md block">
                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-64 object-cover" loading="lazy">
                        <div class="p-5">
                            <h3 class="font-semibold text-lg text-gray-800 mb-2 leading-tight">
                                {{ $item->title }}
                            </h3>
                            <p class="text-sm text-gray-500 flex items-center">
                                <i class="far fa-calendar-alt mr-2"></i>
                                {{ \Carbon\Carbon::parse($item->date)->locale('id')->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- ============================= SATPOL PP ============================= --}}
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-l-4 border-custom pl-3">
                Dokumentasi Ketentraman dan Ketertiban Umum
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach ($satpolpp as $item)
                    <a href="{{ route('satpolpp.show', $item->id) }}"
                        class="gallery-item bg-white rounded-md overflow-hidden shadow-md block">
                        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-64 object-cover" loading="lazy">
                        <div class="p-5">
                            <h3 class="font-semibold text-lg text-gray-800 mb-2 leading-tight">
                                {{ $item->title }}
                            </h3>
                            <p class="text-sm text-gray-500 flex items-center">
                                <i class="far fa-calendar-alt mr-2"></i>
                                {{ \Carbon\Carbon::parse($item->date)->locale('id')->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- === Animasi dengan JavaScript === --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const items = document.querySelectorAll(".gallery-item");

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        observer.unobserve(entry.target); // hanya animasi sekali
                    }
                });
            }, { threshold: 0.2 });

            items.forEach(item => observer.observe(item));
        });
    </script>
@endsection