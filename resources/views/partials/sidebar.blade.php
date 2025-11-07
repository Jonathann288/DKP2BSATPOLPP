<aside class="w-64 bg-gray-900 text-white flex flex-col">
    <div class="p-6 text-center border-b border-gray-700">
        <h2 class="text-xl font-bold tracking-wide">Admin Panel</h2>
        <p class="text-xs text-gray-400">DKP2BSATPOLPP</p>
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboardAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.dashboardAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Dashboard
        </a>

        <!-- Dropdown Damkar -->
        <div class="relative dropdown">
            <button class="dropdown-btn flex justify-between items-center w-full py-2 px-4 rounded-lg transition-all duration-200
        {{ request()->routeIs('admin.damkarAdmin', 'admin.statistikdamkarAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
                <span>Damkar</span>
                <svg class="dropdown-arrow w-5 h-5 transition-transform duration-200 ml-2"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div
                class="dropdown-menu hidden absolute left-0 mt-2 w-56 bg-gray-900 rounded-lg shadow-lg border border-gray-700 z-10 overflow-hidden">
                <a href="{{ route('admin.deskripsiDamkarAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.deskripsiDamkarAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Deskripsi Damkar
                </a>
                <a href="{{ route('admin.damkarAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.damkarAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Foto Kegiatan Damkar
                </a>
                <a href="{{ route('admin.tupoksiDamkarAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.tupoksiDamkarAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Tupoksi Damkar
                </a>
            </div>
        </div>

        <!-- Dropdown BPBD -->
        <div class="relative dropdown">
            <button class="dropdown-btn flex justify-between items-center w-full py-2 px-4 rounded-lg transition-all duration-200
        hover:bg-gray-800 hover:text-[#7e805d] text-gray-300">
                <span>BPBD</span>
                <svg class="dropdown-arrow w-5 h-5 transition-transform duration-200 ml-2"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div
                class="dropdown-menu hidden absolute left-0 mt-2 w-56 bg-gray-900 rounded-lg shadow-lg border border-gray-700 z-10 overflow-hidden">
                <a href="{{ route('admin.deskripsiBPBDAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.deskripsiBPBDAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Deskripsi BPBD
                </a>
                <a href="{{ route('admin.bpbdAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.bpbdAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Foto Kegiatan BPBD
                </a>
                <a href="{{ route('admin.tupoksiBPBDAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.tupoksiBPBDAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Tupoksi BPBD
                </a>
            </div>
        </div>

        <div class="relative dropdown">
            <button class="dropdown-btn flex justify-between items-center w-full py-2 px-4 rounded-lg transition-all duration-200
        hover:bg-gray-800 hover:text-[#7e805d] text-gray-300">
                <span>SATPOLPP</span>
                <svg class="dropdown-arrow w-5 h-5 transition-transform duration-200 ml-2"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div
                class="dropdown-menu hidden absolute left-0 mt-2 w-56 bg-gray-900 rounded-lg shadow-lg border border-gray-700 z-10 overflow-hidden">
                <a href="{{ route('admin.deskripsiSATPOLPPAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.deskripsiSATPOLPPAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Deskripsi SATPOLPP
                </a>
                <a href="{{ route('admin.satpolppAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.satpolppAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Foto Kegiatan SATPOLPP
                </a>
                <a href="{{ route('admin.tupoksiSATPOLPPAdmin') }}" class="block py-2 px-4 text-gray-300 hover:bg-gray-800 hover:text-[#7e805d]
            {{ request()->routeIs('admin.tupoksiSATPOLPPAdmin') ? 'bg-gray-800 text-[#7e805d]' : '' }}">
                    Tambah Tupoksi SATPOLPP
                </a>
            </div>
        </div>

        <!-- Kelola Sambutan -->
        <a href="{{ route('admin.sambutanAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.sambutanAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Kelola Sambutan
        </a>

        <!-- Hero Carousels -->
        <a href="{{ route('admin.carouselHeroAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.carouselHeroAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Hero Carousels
        </a>

        <!-- Profil Badan -->
        <a href="{{ route('admin.profilBadanAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.profilBadanAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Profil Badan
        </a>
        <a href="{{ route('admin.strukturorganisasiAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.strukturorganisasiAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Struktur Organisasi
        </a>

        <a href="{{ route('admin.kontakAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.kontakAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Kontak
        </a>

        <a href="{{ route('admin.dokumenPublikAdmin') }}" class="block py-2 px-4 rounded-lg transition-all duration-200 
            {{ request()->routeIs('admin.dokumenPublikAdmin')
    ? 'bg-gray-800 text-[#7e805d] font-semibold shadow-md'
    : 'hover:bg-gray-800 hover:text-[#7e805d] text-gray-300' }}">
            Dokumen Publik
        </a>
    </nav>

    <!-- Logout -->
    <form action="{{ route('admin.logout') }}" method="POST" class="p-4 border-t border-gray-700">
        @csrf
        <button class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
            Logout
        </button>
    </form>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropdowns = document.querySelectorAll('.dropdown');

        dropdowns.forEach(drop => {
            const btn = drop.querySelector('.dropdown-btn');
            const menu = drop.querySelector('.dropdown-menu');
            const arrow = drop.querySelector('.dropdown-arrow');

            btn.addEventListener('click', (e) => {
                e.stopPropagation();

                // Tutup dropdown lain
                dropdowns.forEach(d => {
                    if (d !== drop) {
                        d.querySelector('.dropdown-menu').classList.add('hidden');
                        d.querySelector('.dropdown-arrow').classList.remove('rotate-180');
                    }
                });

                // Toggle dropdown ini
                menu.classList.toggle('hidden');
                arrow.classList.toggle('rotate-180');
            });
        });

        // Klik di luar → tutup semua dropdown
        document.addEventListener('click', () => {
            dropdowns.forEach(drop => {
                drop.querySelector('.dropdown-menu').classList.add('hidden');
                drop.querySelector('.dropdown-arrow').classList.remove('rotate-180');
            });
        });
    });
</script>