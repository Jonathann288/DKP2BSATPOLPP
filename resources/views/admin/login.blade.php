<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | DKP2BSATPOLPP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #3f4026 0%, #3f4026 100%);
            min-height: 100vh;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .brand-section {
            background: linear-gradient(135deg, #7e805d 0%, #65664c 100%);
            color: white;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7e805d;
        }

        .form-input {
            padding-left: 45px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(126, 128, 93, 0.2);
        }

        .btn-login {
            background: linear-gradient(135deg, #7e805d 0%, #65664c 100%);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(126, 128, 93, 0.3);
        }

        .floating-icon {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">
    <div class="login-container w-full max-w-4xl flex flex-col md:flex-row">
        <!-- Brand Section -->
        <div class="brand-section p-8 md:p-12 md:w-2/5 flex flex-col justify-center items-center text-center">
            <div class="mb-6 floating-icon flex space-x-4 items-center">
                <img src="{{ asset('assets/logoDamkar2.png') }}" alt="" class="w-18 h-16 object-contain">
                <img src="{{ asset( 'assets/logoBPBD2.png') }}" alt="" class="w-18 h-16 object-contain">
                <img src="{{ asset('assets/logoPolpp.png') }}" alt="" class="w-18 h-16 object-contain">
            </div>

            <h1 class="text-3xl font-bold mb-2">DKP2BSATPOLPP</h1>
            <p class="text-lg opacity-90 mb-4">Papua Selatan</p>
            <p class="text-sm opacity-80">Dinas Kebakaran & Penyelamatan, Penanggulangan Bencana, Satpol PP</p>

            <div class="mt-8 w-full max-w-xs">
                <div class="bg-white bg-opacity-20 rounded-lg p-4 mb-4">
                    <i class="fas fa-user-tie text-xl mb-2"></i>
                    <h3 class="font-semibold">Admin Access</h3>
                    <p class="text-xs mt-1">Akses penuh ke sistem manajemen</p>
                </div>
            </div>
        </div>

        <!-- Tombol Back -->
        <div class="mb-4">
            <button type="button" onclick="window.location='{{ route('HomePage') }}'"
                class="bg-[#f6f6f6] hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded-lg flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
            </button>
        </div>


        <!-- Login Form Section -->
        <div class="p-8 md:p-12 md:w-3/5">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Login Admin</h2>
                <p class="text-gray-600 mt-2">Masukkan kredensial Anda untuk mengakses sistem</p>
            </div>

            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span class="font-medium">Terjadi kesalahan:</span>
                    </div>
                    <ul class="list-disc ml-5 mt-2 text-sm">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Pesan Sukses -->
            @if (session('success'))
                <div
                    class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 text-sm flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif


            <!-- Form Login -->
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
                @csrf
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="username" name="username" required autofocus
                        class="form-input w-full px-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7e805d]"
                        placeholder="Masukkan username">
                </div>

                <div class="input-group relative">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" required
                        class="form-input w-full px-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7e805d]"
                        placeholder="Masukkan password">
                    <!-- Tombol mata untuk melihat password -->
                    <button type="button" id="togglePassword"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 focus:outline-none">
                        <i class="far fa-eye"></i>
                    </button>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="btn-login w-full text-white font-semibold py-3 rounded-lg shadow-md transition duration-300 flex items-center justify-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk ke Sistem
                    </button>
                </div>
            </form>

            <!-- Additional Info -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
                    <div class="text-center md:text-right">
                        <p class="text-xs text-gray-500">
                            © {{ date('Y') }} KOMINFO Papua Selatan, All Rights Reserved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Animasi sederhana untuk tombol login
        document.querySelector('.btn-login').addEventListener('mouseenter', function () {
            this.classList.add('pulse-animation');
        });

        document.querySelector('.btn-login').addEventListener('mouseleave', function () {
            this.classList.remove('pulse-animation');
        });
    </script>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>

</body>

</html>