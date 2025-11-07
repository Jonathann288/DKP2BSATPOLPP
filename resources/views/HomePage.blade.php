@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="relative w-full h-screen overflow-hidden -mt-16">
        <div class="carousel-inner flex transition-transform duration-700 ease-in-out h-screen">
            @foreach ($carouselHero as $item)
                <div class="carousel-item relative w-full h-screen flex-shrink-0 bg-cover bg-center"
                    style="background-image: url('{{ asset($item->image) }}');">
                    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                    <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4">
                        <h1 class="text-white text-4xl md:text-6xl font-bold mb-4" data-aos="fade-up">
                            {{ $item->title }}
                        </h1>
                        <p class="text-white text-lg md:text-2xl mb-6 max-w-2xl" data-aos="fade-up" data-aos-delay="200">
                            {{ $item->description }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
        </div>

        <!-- Controls -->
        <button
            class="hidden carousel-control prev absolute top-1/2 left-6 transform -translate-y-1/2 bg-black bg-opacity-50 text-white px-4 py-2 rounded-full">❮</button>
        <button
            class="hidden carousel-control next absolute top-1/2 right-6 transform -translate-y-1/2 bg-black bg-opacity-50 text-white px-4 py-2 rounded-full">❯</button>

        <!-- Indicators -->
        <div class="carousel-indicators absolute bottom-10 left-1/2 transform -translate-x-1/2 flex gap-2">
            @foreach ($carouselHero as $index => $item)
                <span
                    class="carousel-indicator w-8 h-1 rounded-full bg-white opacity-50 cursor-pointer transition-all duration-300"
                    data-index="{{ $index }}"></span>
            @endforeach
        </div>
    </section>

    <div class="py-16 bg-gray-50" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- DAMKAR --}}
                <a href="/Halamandamkar"
                    class="block bg-white shadow-lg rounded-lg p-6 transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                    <img src="{{ asset('assets/logoDamkar2.png') }}" alt="Damkar"
                        class="w-20 mx-auto mb-3 transition-transform duration-500 group-hover:scale-110">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">DAMKAR</h3>
                    <p class="text-gray-600 text-sm text-center">Penanggulangan Kebakaran & Penyelamatan</p>
                </a>

                {{-- BPBD --}}
                <a href="/HalamanBPBD"
                    class="block bg-white shadow-lg rounded-lg p-6 transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                    <img src="{{ asset('assets/logoBPBD.png') }}" alt="BPBD"
                        class="w-36 mx-auto mb-3 transition-transform duration-500 group-hover:scale-110">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">BPBD</h3>
                    <p class="text-gray-600 text-sm text-center">Penanggulangan Bencana</p>
                </a>

                {{-- SATPOL PP --}}
                <a href="/HalamanSATPOLPP"
                    class="block bg-white shadow-lg rounded-lg p-6 transform transition duration-500 hover:scale-105 hover:shadow-2xl">
                    <img src="{{ asset('assets/logoPolpp.png') }}" alt="Satpol PP"
                        class="w-20 mx-auto mb-3 transition-transform duration-500 group-hover:scale-110">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">SATPOL PP</h3>
                    <p class="text-gray-600 text-sm text-center">Ketertiban & Ketentraman Umum</p>
                </a>

            </div>
        </div>
    </div>
    </div>

    <!-- Kata Sambutan Section -->
    <div class="relative py-16" data-aos="fade-up">
        <!-- Background -->
        <div class="absolute inset-0">
            <img src="{{ asset('assets/background2.jpg') }}" alt="Background Kata Sambutan"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-100 via-white/80 to-gray-100 opacity-60"></div>
        </div>

        <!-- Konten Sambutan -->
        <div
            class="text-left relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center md:items-start gap-8">
            @if ($sambutan)
                <div class="flex-shrink-0 text-center" data-aos="zoom-in">
                    <img src="{{ asset($sambutan->image) }}" alt="{{ $sambutan->name }}" class="w-80 h-auto object-cover">
                    <div class="mt-4">
                        <h3 class="text-xl font-semibold text-gray-800">{{ $sambutan->name }}</h3>
                        <p class="text-gray-600 text-sm leading-snug max-w-[16rem] mx-auto">
                            Kepala Dinas Kebakaran & Penyelamatan,<br>
                            Penanggulangan Bencana dan Satpol PP<br>
                            Provinsi Papua Selatan
                        </p>
                    </div>
                </div>
            @else
                <p class="text-center text-gray-600">Belum ada data sambutan.</p>
            @endif

            <div class="md:w-2/3 text-left md:text-left" data-aos="fade-left" data-aos-delay="150">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6 border-l-4 border-[#7e805d] pl-4">
                    Kata Sambutan
                </h2>

                @if ($sambutan)
                    @php
                        $limit = 1300;
                        $fullText = strip_tags($sambutan->description);
                        $shortText = strlen($fullText) > $limit ? substr($fullText, 0, $limit) . '...' : $fullText;
                    @endphp

                    <p class="text-gray-700 text-lg leading-relaxed">
                        {!! nl2br(e($shortText)) !!}
                    </p>

                    @if (strlen($fullText) > $limit)
                        <a href="{{ route('sambutan') }}"
                            class="inline-block mt-3 text-[#7e805d] font-semibold hover:underline transition">
                            Baca Selengkapnya →
                        </a>
                    @endif
                @else
                    <p class="text-gray-500 italic">Belum ada data sambutan.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Dokumentasi Kegiatan Damkar -->
    <div class="py-8 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 pl-3 border-blue-500">
                Dokumentasi Kegiatan Damkar
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($damkar as $i => $item)
                    <div class="bg-white rounded-md shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300"
                        data-aos="flip-left" data-aos-delay="{{ ($i + 1) * 150 }}">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                            class="w-full h-56 object-cover">
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $item->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($item->description, 80) }}</p>
                            <a href="{{ route('damkar.show') }}" class="text-blue-500 font-semibold hover:underline">Lihat
                                Detail →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Dokumentasi Kegiatan BPBD -->
    <div class="py-8 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 pl-3 border-orange-600">
                Dokumentasi Kegiatan BPBD
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($bpbd as $i => $item)
                    <div class="bg-white rounded-md shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300"
                        data-aos="flip-left" data-aos-delay="{{ ($i + 1) * 150 }}">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                            class="w-full h-56 object-cover">
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $item->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($item->description, 80) }}</p>
                            <a href="{{ route('bpbd.show', $item->id) }}"
                                class="text-orange-600 font-semibold hover:underline">Lihat Detail →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Dokumentasi Kegiatan Satpol PP -->
    <div class="py-8 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 pl-3" style="border-color: #7e805d;">
                Dokumentasi Kegiatan Satpol PP
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($satpolpp as $i => $item)
                    <div class="bg-white rounded-md shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300"
                        data-aos="flip-left" data-aos-delay="{{ ($i + 1) * 150 }}">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                            class="w-full h-56 object-cover">
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $item->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($item->description, 80) }}</p>
                            <a href="{{ route('satpolpp.show', $item->id) }}" class="text-[#7e805d] font-semibold hover:underline">Lihat Detail →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Carousel Script -->
    <script>
        const slides = document.querySelectorAll('.carousel-item');
        const indicators = document.querySelectorAll('.carousel-indicator');
        let current = 0;

        function showSlide(index) {
            const inner = document.querySelector('.carousel-inner');
            inner.style.transform = `translateX(-${index * 100}%)`;
            indicators.forEach((ind, i) => {
                ind.classList.toggle('opacity-100', i === index);
                ind.classList.toggle('bg-[#7e805d]', i === index);
                ind.classList.toggle('opacity-50', i !== index);
            });
            current = index;
        }

        document.querySelector('.carousel-control.prev').addEventListener('click', () => {
            showSlide((current - 1 + slides.length) % slides.length);
        });
        document.querySelector('.carousel-control.next').addEventListener('click', () => {
            showSlide((current + 1) % slides.length);
        });
        indicators.forEach((ind, i) => ind.addEventListener('click', () => showSlide(i)));
        setInterval(() => showSlide((current + 1) % slides.length), 5000);
        showSlide(0);
    </script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
        });
    </script>
@endsection