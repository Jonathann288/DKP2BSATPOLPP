@extends('layouts.app')
@section('title', 'Sambutan Kepala Badan')

@section('content')
    <div class="relative w-full min-h-screen flex items-center justify-center overflow-hidden py-20 pb-20 -mt-20">
        <!-- Background -->
        <div class="absolute inset-0">
            <img src="{{ asset('assets/background2.jpg') }}" alt="Background Kata Sambutan"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-100 via-white/80 to-gray-100 opacity-60"></div>
        </div>

        <!-- Konten Sambutan -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-16 lg:px-24 space-y-20">
            @foreach ($sambutan as $item)
                <div class="flex flex-col md:flex-row items-center gap-16" data-aos="fade-up">
                    <!-- Gambar -->
                    <div class="flex-shrink-0 text-center" data-aos="fade-right">
                        <img src="{{ asset('storage/sambutan/' . basename($item->image)) }}" alt="{{ $item->name }}"
                            class="w-96 h-100 object-cover rounded-xl shadow-lg border-4 border-[#7e805d] mx-auto">

                        <h3 class="mt-6 text-2xl font-semibold text-gray-800">{{ $item->name }}</h3>

                        <!-- Garis pemisah -->
                        <div class="w-40 h-[2px] bg-gray-400 mx-auto my-2"></div>

                        <p class="text-gray-600 text-sm leading-snug max-w-[20rem] mx-auto">
                            Kepala Dinas Kebakaran & Penyelamatan,<br>
                            Penanggulangan Bencana dan Satpol PP<br>
                            Provinsi Papua Selatan
                        </p>
                    </div>


                    <!-- Isi Sambutan -->
                    <div class="md:w-2/3 text-left md:text-left" data-aos="fade-left" data-aos-delay="150">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-8 mt-6 border-l-4 border-[#7e805d] pl-4">
                            Kata Sambutan
                        </h2>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            {!! $item->description !!}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection