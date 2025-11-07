@extends('layouts.app')
@section('title', 'Penanggulangan Kebakaran dan Penyelamatan')

@section('content')
    <style>
        /* CKEditor list styling */
        .ck-content ul,
        .ck-content ul li {
            list-style-type: disc;
            margin-left: 1.25rem;
        }

        .ck-content ol,
        .ck-content ol li {
            list-style-type: decimal;
            margin-left: 1.25rem;
        }

        /* Carousel container */
        .carousel-inner {
            display: flex;
            transition: transform 1s ease-in-out;
            width: 100%;
        }

        .carousel-item {
            flex: 0 0 100%;
            position: relative;
        }

        .carousel-item img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
        }

        /* Indicators */
        .carousel-indicator {
            width: 30px;
            height: 5px;
            border-radius: 2px;
            background: white;
            opacity: 0.5;
            cursor: pointer;
            transition: all 0.3s;
        }

        .carousel-indicator.active {
            background: #7e805d;
            opacity: 1;
        }

        /* Controls */
        .carousel-control {
            background: rgba(0, 0, 0, 0.4);
            color: white;
            border-radius: 50%;
            padding: 0.5rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .carousel-control:hover {
            background: rgba(0, 0, 0, 0.6);
        }

        /* Text overlay */
        .carousel-text {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.5);
            color: white;
        }

        /* Fade-up for sections */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 1s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Card animation */
        .card-animate {
            transition: all 1s ease;
        }

        .card-animate.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    <!-- Carousel -->
    <div class="relative overflow-hidden -mt-16" id="carousel">
        <div class="carousel-inner">
            @foreach ($deskripsisatpolpp as $item)
                <div class="carousel-item">
                    <img src="{{ asset('storage/' . $item->image_carousel) }}" alt="{{ $item->title }}">
                    <div class="carousel-text">
                        <h1 class="text-3xl md:text-6xl font-bold mb-4 drop-shadow-lg">
                            {{ $item->title }}
                        </h1>
                        <div class="text-base md:text-lg max-w-4xl">
                            {!! $item->description !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Indicators -->
        <div class="carousel-indicators absolute bottom-10 left-1/2 transform -translate-x-1/2 flex gap-2">
            @foreach ($deskripsisatpolpp as $index => $item)
                <span class="carousel-indicator" data-index="{{ $index }}"></span>
            @endforeach
        </div>

        <!-- Controls -->
        <button class="hidden carousel-control prev absolute left-4 top-1/2 transform -translate-y-1/2">&#10094;</button>
        <button class="hidden carousel-control next absolute right-4 top-1/2 transform -translate-y-1/2">&#10095;</button>
    </div>

    <!-- === Bagian Tugas Pokok & Fungsi === -->
    <section class="py-16 max-w-7xl mx-auto px-6 pb-16 reveal fade-up ck-content">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 border-l-4 pl-3 text-left" style="border-color: #7e805d;">
            Tugas Pokok & Fungsi
        </h2>
        @foreach ($tupoksiSATPOLPP as $item)
            <p class="text-gray-700 leading-relaxed text-justify mb-4">
                {!! $item->description !!}
            </p>
        @endforeach
    </section>

    <!-- Konten lainnya -->
    <div class="p-6 max-w-5xl mx-auto text-center reveal fade-up">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Informasi Ketentraman dan Ketertiban Umum</h2>
        <p class="text-gray-600 mb-2">Dokumentasi seputar kegiatan Ketentraman dan Ketertiban Umum.</p>
    </div>

    <!-- Section Card Berita -->
    <section class="max-w-7xl mx-auto px-6 pb-16 reveal fade-up">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 pl-3" style="border-color: #7e805d;">
            Dokumentasi Kegiatan
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($satpolpp as $index)
                <div
                    class="bg-white rounded-md shadow-md overflow-hidden hover:shadow-lg transition-all duration-500 transform hover:scale-[1.03] opacity-0 translate-y-10 card-animate border">
                    <img src="{{ asset('storage/' . $index->image) }}" alt="{{ $index->name }}"
                        class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">
                            {{ $index->title }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-2">
                            {{ \Carbon\Carbon::parse($index->date)->locale('id')->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-gray-600 text-sm line-clamp-3">
                            {{ Str::limit(strip_tags($index->isi), 100, '...') }}
                        </p>
                        <a href="{{ route('satpolpp.show', $index->id) }}" class="inline-block mt-3 font-medium hover:underline"
                            style="color: #7e805d;">
                            Baca selengkapnya →
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-600">Belum ada dokumentasi yang ditambahkan.</p>
            @endforelse
        </div>
    </section>

    <!-- Script carousel + scroll animation -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inner = document.querySelector('.carousel-inner');
            const slides = document.querySelectorAll('.carousel-item');
            const indicators = document.querySelectorAll('.carousel-indicator');
            const prevBtn = document.querySelector('.carousel-control.prev');
            const nextBtn = document.querySelector('.carousel-control.next');
            let current = 0;

            function showSlide(index) {
                if (index < 0) index = slides.length - 1;
                if (index >= slides.length) index = 0;

                inner.style.transform = `translateX(-${index * 100}%)`;

                indicators.forEach((ind, i) => {
                    ind.classList.toggle('active', i === index);
                });

                current = index;
            }

            indicators.forEach((ind, i) => ind.addEventListener('click', () => showSlide(i)));
            prevBtn.addEventListener('click', () => showSlide(current - 1));
            nextBtn.addEventListener('click', () => showSlide(current + 1));

            setInterval(() => showSlide(current + 1), 5000);
            showSlide(0);

            // Scroll animation
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                    }
                });
            }, { threshold: 0.2 });
            document.querySelectorAll('.reveal, .card-animate').forEach(el => observer.observe(el));
        });
    </script>
@endsection