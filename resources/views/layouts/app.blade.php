<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HasyimNet Blackmarket</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Kombinasi Font: Inter (Teks Biasa) & Courier Prime (Judul Retro) -->
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-retro { font-family: 'Courier Prime', monospace; }
        .bg-cream { background-color: #F8F5EE; }
        .bg-paper { background-color: #FFFCF7; }
        
        /* Custom scrollbar estetik untuk menyesuaikan tema */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #D5D1C3; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #C4C0B2; }
    </style>
</head>
<body class="bg-cream text-gray-800 antialiased flex h-screen overflow-hidden">

    <!-- Sidebar Minimalis -->
    <aside class="w-60 bg-cream border-r border-[#E8E4D9] flex flex-col justify-between flex-shrink-0">
        <div>
            <!-- Logo Area (Ikon Kubus 3D Retro) -->
            <div class="h-16 flex items-center px-6 mt-4 text-gray-800">
                <svg class="w-6 h-6 mr-2 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h1 class="text-xl font-retro font-bold tracking-tight">HasyimNet</h1>
            </div>

            <!-- Navigasi -->
            <nav class="p-4 space-y-2 mt-4">
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-sm rounded hover:bg-[#EAE6D8] transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#EAE6D8] font-semibold text-gray-900' : 'text-gray-600' }}">
                    <svg class="w-4 h-4 mr-2.5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('produk.index') }}" class="flex items-center px-3 py-2 text-sm rounded hover:bg-[#EAE6D8] transition-colors {{ request()->routeIs('produk.*') ? 'bg-[#EAE6D8] font-semibold text-gray-900' : 'text-gray-600' }}">
                    <svg class="w-4 h-4 mr-2.5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                    </svg>
                    Data Produk
                </a>
                <a href="{{ route('kategori.index') }}" class="flex items-center px-3 py-2 text-sm rounded hover:bg-[#EAE6D8] transition-colors {{ request()->routeIs('kategori.*') ? 'bg-[#EAE6D8] font-semibold text-gray-900' : 'text-gray-600' }}">
                    <svg class="w-4 h-4 mr-2.5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Kategori
                </a>
                <a href="{{ url('/kasir') }}" class="flex items-center px-3 py-2 text-sm rounded hover:bg-[#EAE6D8] transition-colors {{ request()->is('kasir*') ? 'bg-[#EAE6D8] font-semibold text-gray-900' : 'text-gray-600' }}">
                    <svg class="w-4 h-4 mr-2.5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Mesin Kasir
                </a>
                <a href="{{ route('histori.index') }}" class="flex items-center px-3 py-2 text-sm rounded hover:bg-[#EAE6D8] transition-colors {{ request()->routeIs('histori.*') ? 'bg-[#EAE6D8] font-semibold text-gray-900' : 'text-gray-600' }}">
                    <svg class="w-4 h-4 mr-2.5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Histori Transaksi
                </a>
            </nav>
        </div>

        <div class="p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2 text-sm text-red-500 hover:bg-red-50 hover:text-red-700 rounded transition-colors">
                    <svg class="w-4 h-4 mr-2.5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8 custom-scrollbar">
        {{ $slot }}
    </main>

</body>
</html>