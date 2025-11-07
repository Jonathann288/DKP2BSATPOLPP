@extends('layouts.app')

@section('title', 'Profil Badan')

@section('content')
    <style>
        /* ====== STYLE UTAMA ====== */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }

        /* Efek animasi */
        .fade-section {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }

        .fade-section.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Transisi untuk heading */
        .section-title {
            position: relative;
            display: inline-block;
            padding-left: 12px;
        }
        
        .card-profil {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border: 2px solid #e5e7eb;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card-profil:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        /* Header background */
        .background-img {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .background-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .background-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.8), rgba(250, 250, 250, 0.9));
        }
    </style>

    <div class="relative w-full min-h-screen flex items-center justify-center overflow-hidden py-20 pb-20 -mt-20">
        {{-- Background Gambar --}}
        <div class="background-img">
            <img src="{{ asset('assets/background2.jpg') }}" alt="Background Profil Badan">
            <div class="background-overlay"></div>
        </div>

        {{-- Konten Utama --}}
        <div class="relative w-full px-4 py-12">
            @if($profilbadan)
                <div class="card-profil p-8 rounded-2xl max-w-5xl mx-auto fade-section">
                    <!-- Description -->
                    <div class="mb-8 fade-section">
                        <h2 class="text-3xl font-bold mb-3 text-blue-900">Tentang Profil Badan</h2>
                        <p class="text-gray-800 leading-relaxed text-justify">{!! $profilbadan->description !!}</p>
                    </div>

                    <!-- Visi -->
                    <div class="mb-8 fade-section">
                        <h2 class="text-3xl font-bold mb-3 text-blue-900">Visi</h2>
                        <p class="text-gray-800 leading-relaxed text-justify">{!! nl2br(e($profilbadan->visi)) !!}</p>
                    </div>

                    <!-- Misi -->
                    <div class="fade-section">
                        <h2 class="text-3xl font-bold mb-3 text-blue-900">Misi</h2>
                        <p class="text-gray-800 leading-relaxed text-justify">{!! nl2br(e($profilbadan->misi)) !!}</p>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center fade-section">Belum ada profil badan yang tersedia.</p>
            @endif
        </div>
    </div>

    {{-- ====== SCRIPT ANIMASI JAVASCRIPT ====== --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const fadeSections = document.querySelectorAll(".fade-section");

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            fadeSections.forEach(section => observer.observe(section));
        });
    </script>
@endsection
