@props(['title' => '', 'cartCount' => 0, 'iconColor' => 'text-[#FA858C]'])

<!-- ================= HEADER  ================= -->
<div class="flex justify-between items-center p-6 w-full relative z-20">
    
    <div class="flex-1 mr-4 flex flex-col justify-center">
        @if($title)
            <h1 class="font-freehand text-4xl drop-shadow-md">{{ $title }}</h1>
        @endif
        
        @if($slot->isNotEmpty())
            <div class="w-full">
                {{ $slot }}
            </div>
        @endif
    </div>
    
    <div onclick="openMenu()" class="relative cursor-pointer hover:scale-105 transition-transform shrink-0">
        <i class="fa-solid fa-bars-staggered text-3xl {{ $iconColor }} drop-shadow"></i>
        
        @if($cartCount > 0)
            <span class="absolute -top-2 -right-2 bg-white text-red-500 text-sm font-bold w-6 h-6 flex items-center justify-center rounded-full border border-pink-200 shadow-sm">
                {{ $cartCount }}
            </span>
        @endif
    </div>
</div>

<!-- ================= OVERLAY & SIDEBAR MENU ================= -->
<div id="menu-overlay" class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity duration-300" onclick="closeMenu()"></div>

<div id="side-menu" class="fixed top-0 right-0 bottom-0 w-[75%] max-w-[300px] bg-[#FFE6EA] z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl rounded-l-2xl">
    
    <div class="px-6 pt-10 pb-6 flex justify-between items-center">
        <h2 class="font-freehand text-[32px] text-black leading-none drop-shadow-sm mt-2">Pacotta.Co</h2>
        <button onclick="closeMenu()" class="text-white text-[32px] font-bold drop-shadow-md hover:scale-110 transition-transform">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="flex-1 flex flex-col gap-5 px-8 mt-4 font-inria font-bold text-[22px] tracking-wide">
        <!-- Beranda -->
        <a href="{{ route('home') }}" class="flex items-center gap-4 transition-colors {{ request()->routeIs('home') ? 'text-red-600' : 'text-[#FA858C] hover:opacity-80' }}">
            <i class="fa-solid fa-house-chimney text-xl"></i> Beranda
        </a>
        <!-- Katalog Menu -->
        <a href="{{ route('katalog') }}" class="flex items-center gap-4 transition-colors {{ request()->routeIs('katalog') ? 'text-red-600' : 'text-[#FA858C] hover:opacity-80' }}">
            <i class="fa-solid fa-book-open text-xl"></i> Katalog Menu
        </a>
        <!-- Cara Pesan -->
        <a href="#" class="flex items-center gap-4 text-[#FA858C] hover:opacity-80 transition-opacity">
            <i class="fa-solid fa-circle-question text-xl"></i> Cara Pesan
        </a>
        <!-- Keranjang -->
        <a href="{{ route('keranjang') }}" class="flex items-center gap-4 text-[#FA858C] relative w-max hover:opacity-80 transition-opacity {{ request()->routeIs('keranjang') ? 'text-red-600' : 'text-[#FA858C] hover:opacity-80' }}"">
            <div class="relative">
                <i class="fa-solid fa-basket-shopping text-xl"></i>
                <span class="absolute -top-1.5 -right-2 bg-white text-[#FA858C] text-[10px] font-extrabold w-[15px] h-[15px] flex items-center justify-center rounded-full shadow-sm">
                    {{ $cartCount > 0 ? $cartCount : '0' }}
                </span>
            </div>
            Keranjang
        </a>
        <!-- Riwayat -->
        <a href="{{ route('riwayat') }}" class="flex items-center gap-3 bg-[#FA2D65] text-white px-5 py-2.5 rounded-full shadow-md w-max mt-2 hover:bg-[#e01b52] transition-colors">
            <i class="fa-solid fa-clock-rotate-left text-lg"></i> Riwayat
        </a>
    </div>

    <!-- Syarat & Ketentuan -->
    <div class="px-8 pb-4">
        <a href="#"onclick="openTncOverlay()" class="flex items-center gap-2 text-[#FA858C] text-[13px] font-bold font-inria hover:opacity-80 transition-opacity">
            <i class="fa-solid fa-circle-question text-xs"></i> Syarat Dan Ketentuan
        </a>
    </div>

    <!-- Footer Menu (Settings & Account) -->
    <div class="bg-[#FA2D65] text-white px-8 py-8 flex flex-col gap-6 font-inria font-bold text-[22px] rounded-bl-2xl shadow-[0_-4px_10px_rgba(0,0,0,0.1)]">
        <a href="{{ route('setelan') }}" class="flex items-center gap-4 hover:text-gray-200 transition-colors">
            <i class="fa-solid fa-gear text-2xl"></i> Setelan
        </a>
        <a href="#" class="flex items-center gap-4 hover:text-gray-200 transition-colors">
            <i class="fa-solid fa-user text-2xl"></i> Account
        </a>
    </div>
</div>

<script>
    function openMenu() {
        const overlay = document.getElementById('menu-overlay');
        const menu = document.getElementById('side-menu');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        overlay.classList.add('opacity-100', 'pointer-events-auto');
        menu.classList.remove('translate-x-full');
        menu.classList.add('translate-x-0');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        const overlay = document.getElementById('menu-overlay');
        const menu = document.getElementById('side-menu');
        overlay.classList.remove('opacity-100', 'pointer-events-auto');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        menu.classList.remove('translate-x-0');
        menu.classList.add('translate-x-full');
        document.body.style.overflow = 'auto';
    }
</script>