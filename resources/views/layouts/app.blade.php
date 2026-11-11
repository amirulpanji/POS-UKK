<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Hasyim Net</title>

    <!-- Tailwind CSS CDN (Pastikan Vite tetap jalan kalau kamu pakai Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts (Mengganti font monospace dengan font Sans Serif yang bersih) -->
   <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Roboto', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- Sidebar Kiri -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between flex-shrink-0">
        <div>
            <!-- Logo Area -->
            <div class="h-16 flex items-center px-6 border-b border-slate-200">
                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <h1 class="text-xl font-bold text-slate-800">Hasyim Net</h1>
            </div>

            <!-- Navigasi -->
            <nav class="p-4 space-y-1">
                <!-- Sesuaikan nama route dengan yang ada di project kamu -->
                <a href="{{ route('produk.index') }}" class="flex items-center px-4 py-2 text-sm font-medium text-slate-700 rounded-md hover:bg-slate-100 {{ request()->routeIs('produk.*') ? 'bg-green-50 text-green-700' : '' }}">
                    Data Produk
                </a>
                <!-- Anggap saja route kasir kamu bernama 'kasir.store' atau sesuaikan sendiri -->
                <a href="{{ url('/kasir') }}" class="flex items-center px-4 py-2 text-sm font-medium text-slate-700 rounded-md hover:bg-slate-100 {{ request()->is('kasir*') ? 'bg-green-50 text-green-700' : '' }}">
                    Mesin Kasir
                </a>
                <a href="{{ route('histori.index') }}" class="flex items-center px-4 py-2 text-sm font-medium text-slate-700 rounded-md hover:bg-slate-100 {{ request()->routeIs('histori.*') ? 'bg-green-50 text-green-700' : '' }}">
                    Histori Transaksi
                </a>
            </nav>
        </div>

        <!-- Logout Area -->
        <div class="p-4 border-t border-slate-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-2 text-sm font-medium text-red-600 rounded-md hover:bg-red-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama Kanan -->
    <main class="flex-1 overflow-y-auto p-8">
        {{ $slot }}
    </main>

</body>
</html>