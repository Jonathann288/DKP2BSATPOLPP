<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind + Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-100 font-inter">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <div class="text-gray-600">
                    @php
                        $user = \App\Models\User::find(session('user_id'));
                    @endphp
                    @if ($user)
                        <span class="font-semibold">{{ $user->username }}</span>
                    @endif
                </div>
            </header>

            <!-- Page Content -->
            <section>
                @yield('content')
            </section>
        </main>
    </div>
</body>

</html>