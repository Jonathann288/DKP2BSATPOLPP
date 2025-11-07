@extends('layouts.superadmin')
@section('title', 'Dashboard Superadmin')

@section('content')
    <div class="p-6 max-w-7xl mx-auto relative">
        <h1 class="text-3xl font-bold mb-4">Selamat datang, Superadmin!</h1>
        <p>Ini halaman khusus Superadmin dengan akses penuh.</p>

        <div class="mt-6">
            <div class="flex justify-between">
                <div class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                    <p><strong>Jumlah Admin:</strong> {{ $adminCount }}</p>
                </div>
                <div class="bg-green-600 text-white px-6 py-3 rounded-lg">
                    <p><strong>Jumlah Super Admin:</strong> {{ $superAdminCount }}</p>
                </div>
            </div>
        </div>

        <div id="time" class="absolute top-5 right-5 bg-gray-800 text-white px-4 py-2 rounded-full shadow-lg"></div>
    </div>

    <script>
        function updateTime() {
            const options = {
                timeZone: 'Asia/Jayapura',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            const time = new Date().toLocaleTimeString('id-ID', options);
            document.getElementById('time').textContent = time;
        }

        setInterval(updateTime, 1000);
        updateTime();
    </script>
@endsection