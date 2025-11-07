@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
    <div class="relative py-12 bg-cover bg-center" style="background-image: url('{{ asset('assets/background2.jpg') }}');">
        <!-- Overlay transparan agar background sedikit memudar -->
        <div class="absolute inset-0 bg-black/10"></div>

        <div class="relative max-w-6xl mx-auto px-6 lg:px-8 z-10">
            <h2
                class="text-3xl font-bold text-black text-center mb-10 border-l-4 border-[#7e805d] pl-3 inline-block drop-shadow-md">
                Hubungi Kami
            </h2>

            <div class="bg-white/90 backdrop-blur-md p-8 rounded-md shadow-lg">
                <!-- Google Maps -->
                @if (!empty($kontak->maps))
                    <div class="mb-10 rounded-md overflow-hidden shadow-xl">
                        <iframe src="{{ $kontak->maps }}" width="100%" height="450" style="border:0;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                @endif

                <!-- Informasi Kontak -->
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Informasi Kontak</h3>

                <div class="space-y-3 text-gray-800">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-map-marker-alt text-[#7e805d]"></i>
                        <span>{{ $kontak->alamat ?? 'Alamat belum diatur' }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-phone-alt text-[#7e805d]"></i>
                        <span>{{ $kontak->notlp ?? '-' }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-[#7e805d]"></i>
                        <span>{{ $kontak->email ?? '-' }}</span>
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Jam Operasional</h4>
                    <p class="text-gray-700">Senin – Jumat: 08.00 – 16.00 WIT</p>
                    <p class="text-gray-700">Sabtu & Minggu: Tutup</p>
                </div>
            </div>
        </div>
    </div>
@endsection