@extends('layouts.app')
@section('title', 'Struktur Organisasi - DKP2BSATPOLPP')

@section('content')
    <style>
        /* CSS untuk modal gambar */
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.9);
            justify-content: center;
            align-items: center;
            animation: fadeInModal 0.3s forwards;
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 90%;
            max-width: 1000px;
            max-height: 90vh;
            object-fit: contain;
            animation: zoomIn 0.3s forwards;
        }

        @keyframes fadeInModal {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
            }

            to {
                transform: scale(1);
            }
        }

        .header-image {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: zoom-in;
        }

        .header-image:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .zoom-info {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            color: #fff;
            background-color: rgba(0, 0, 0, 0.6);
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .main-content:hover .zoom-info {
            opacity: 1;
        }

        /* === Background Gambar === */
        .background-image {
            min-height: 100vh;
            background-image: url('{{ asset('assets/background2.jpg') }}');
            /* ubah nama sesuai file kamu */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 6rem 0;
        }
    </style>

    <div class="background-image">
        <div class="container mx-auto px-4 relative main-content">
            @foreach ($strukturorganisasi as $item)
                <img src="{{ asset('storage/' . $item->image_SO) }}" alt="{{ $item->title }}"
                    class="header-image shadowed-image" data-aos="fade-up" data-aos-duration="1500" />
                <p class="zoom-info md:hidden">Ketuk gambar untuk memperbesar</p>
            @endforeach
        </div>
    </div>

    <div id="imageModal" class="modal">
        <img class="modal-content" id="modalImage" alt="Enlarged Structure Image" />
    </div>

    @push('scripts')
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                // Inisialisasi AOS
                AOS.init({
                    duration: 1000,
                    once: true
                });

                const modal = document.getElementById('imageModal');
                const modalImg = document.getElementById('modalImage');
                const headerImage = document.querySelector('.header-image');
                const zoomInfo = document.querySelector('.zoom-info');

                if (window.innerWidth >= 768) {
                    zoomInfo.style.opacity = 1;
                }

                headerImage.addEventListener('click', () => {
                    modal.style.display = 'flex';
                    modalImg.src = headerImage.src;
                    modalImg.alt = headerImage.alt;
                });

                modal.addEventListener('click', () => {
                    modal.style.display = 'none';
                });
            });
        </script>
    @endpush
@endsection