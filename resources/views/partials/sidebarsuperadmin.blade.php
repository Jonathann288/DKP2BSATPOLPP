<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SuperAdmin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        #sidebar {
            transition: all 0.3s ease-in-out;
        }

        #sidebarMenu::-webkit-scrollbar {
            width: 6px;
        }

        #sidebarMenu::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        /* Efek menu aktif */
        .active {
            background-color: #1f2937;
            /* bg-gray-800 */
            color: #007bff;
            /* text-yellow-400 */
            font-weight: 600;
        }

        .active i {
            color: #007bff;
            transform: scale(1.1);
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside id="sidebar"
            class="w-64 bg-gradient-to-b from-[#212121] via-[#212121] to-[#212121] text-white flex flex-col relative shadow-xl rounded-r-md">

            <!-- Toggle Button -->
            <button id="toggleSidebar"
                class="absolute -right-3 top-20 bg-[#212121] border border-white rounded-full w-7 h-10 flex items-center justify-center hover:bg-gray-800 transition">
                <span id="toggleIcon" class="text-sm">&#10094;</span>
            </button>

            <!-- Logo / Header -->
            <div class="p-6 text-center border-b border-white flex flex-col items-center space-y-2">
                <div class="flex items-center justify-center w-12 h-12 rounded-full shadow-md">
                    <img src="{{ asset('assets/logoPPS.png') }}" alt="logo pps">
                </div>
                <span id="sidebarTitle" class="text-lg font-bold tracking-wide">SuperAdmin</span>
                <p class="text-xs text-gray-400">Panel Kontrol</p>
            </div>

            <!-- Menu -->
            <nav id="sidebarMenu" class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 
                    hover:bg-gray-800 hover:text-[#007bff] text-gray-300 font-medium group 
                    {{ Request::routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                    <span class="menu-text">Dashboard</span>
                </a>

                <a href="{{ route('superadmin.kelolaAdmin') }}" class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 
                    hover:bg-gray-800 hover:text-[#007bff] text-gray-300 font-medium group 
                    {{ Request::routeIs('superadmin.kelolaAdmin') ? 'active' : '' }}">
                    <i data-lucide="users" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                    <span class="menu-text">Manajemen Admin</span>
                </a>
                <a href="{{ route('superadmin.panduan') }}" class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 
                    hover:bg-gray-800 hover:text-[#007bff] text-gray-300 font-medium group 
                    {{ Request::routeIs('superadmin.panduan') ? 'active' : '' }}">
                    <i data-lucide="book" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                    <span class="menu-text">Panduan Manajemen Admin</span>
                </a>
            </nav>

            <!-- Logout -->
            <form action="{{ route('superadmin.logout') }}" method="POST" class="p-4 border-t border-gray-700">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white rounded-lg transition font-semibold justify-center shadow-md hover:shadow-lg">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span class="menu-text">Logout</span>
                </button>
            </form>
        </aside>
    </div>

    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const toggleIcon = document.getElementById('toggleIcon');
        const sidebarTitle = document.getElementById('sidebarTitle');
        const menuTexts = document.querySelectorAll('.menu-text');

        let collapsed = false;

        toggleBtn.addEventListener('click', () => {
            collapsed = !collapsed;

            if (collapsed) {
                sidebar.classList.add('w-20');
                sidebar.classList.remove('w-64');
                sidebarTitle.style.display = 'none';
                menuTexts.forEach(text => text.style.display = 'none');
                toggleIcon.innerHTML = '&#10095;';
            } else {
                sidebar.classList.add('w-64');
                sidebar.classList.remove('w-20');
                sidebarTitle.style.display = 'block';
                menuTexts.forEach(text => text.style.display = 'inline');
                toggleIcon.innerHTML = '&#10094;';
            }
        });
    </script>

</body>

</html>