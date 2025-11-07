<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body class="bg-gray-100 font-inter">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('partials.sidebarsuperadmin')

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard Super Admin')</h1>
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