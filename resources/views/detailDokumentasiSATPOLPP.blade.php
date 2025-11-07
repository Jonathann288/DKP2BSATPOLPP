@extends('layouts.app')
@section('title', $satpolpp->title)

@section('content')
    <div class="relative bg-cover bg-center px-6" style="background-image: url('{{ asset('assets/background2.jpg') }}');">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-gray-100 via-white/80 to-gray-100 opacity-60"></div>

        <!-- Konten -->
        <div class="relative z-10 container mx-auto py-12">
            <div class="max-w-4xl mx-auto bg-white bg-opacity-90 shadow-lg p-8 backdrop-blur-sm">
                <!-- Tombol kembali -->
                <div class="mb-6">
                    <a href="{{ route('HalamanSATPOLPP') }}" class="inline-flex items-center font-semibold transition"
                        style="color: #7e805d;">
                        ← Kembali
                    </a>
                </div>

                <!-- Judul dan tanggal publikasi -->
                <div class="mb-6 text-left">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-snug mb-2">
                        {{ $satpolpp->title }}
                    </h1>
                </div>

                <hr class="my-4 border-gray-200">

                <!-- Gambar utama -->
                <div class="mb-8">
                    <img src="{{ asset('storage/' . $satpolpp->image) }}" alt="{{ $satpolpp->title }}"
                        class="w-full shadow-md object-cover ">
                    <p class="text-gray-500 text-sm mt-4">
                        Tanggal Kegiatan pada
                        {{ \Carbon\Carbon::parse($satpolpp->date)->locale('id')->translatedFormat('l, d F Y') }}
                    </p>
                </div>

                <hr class="my-4 border-gray-200">

                <!-- Isi konten dengan Read More -->
                <div class="prose max-w-none text-gray-800 leading-relaxed text-justify">
                    <div id="short-text">
                        {!! Str::limit(strip_tags($satpolpp->description_image), 400) !!}
                        <button id="readMoreBtn" class="hover:underline ml-1 font-semibold" style="color: #7e805d;">
                            Baca Selengkapnya
                        </button>
                    </div>
                    <div id="full-text" class="hidden">
                        {!! $satpolpp->description_image !!}
                        <button id="readLessBtn" class="hover:underline mt-2 block font-semibold" style="color: #7e805d;">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Read More -->
    <script>
        const readMoreBtn = document.getElementById('readMoreBtn');
        const readLessBtn = document.getElementById('readLessBtn');
        const shortText = document.getElementById('short-text');
        const fullText = document.getElementById('full-text');

        readMoreBtn.addEventListener('click', () => {
            shortText.classList.add('hidden');
            fullText.classList.remove('hidden');
        });

        readLessBtn.addEventListener('click', () => {
            fullText.classList.add('hidden');
            shortText.classList.remove('hidden');
        });
    </script>
@endsection