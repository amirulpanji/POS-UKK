<nav x-data="{ open: false }" class="bg-[#0e1317] border-b border-neutral-800 text-slate-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                        <span class="text-emerald-400 font-bold tracking-widest text-lg group-hover:text-emerald-300 transition-colors">ROOT@POS:~#</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-neutral-400 hover:text-white font-mono text-xs uppercase tracking-wider">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('kasir.index')" :active="request()->routeIs('kasir.*')" class="text-neutral-400 hover:text-emerald-400 font-mono text-xs uppercase tracking-wider">
                        {{ __('[01 // TERMINAL_KASIR]') }}
                    </x-nav-link>
                    <x-nav-link :href="route('produk.index')" :active="request()->routeIs('produk.*')" class="text-neutral-400 hover:text-emerald-400 font-mono text-xs uppercase tracking-wider">
                        {{ __('[02 // DATA_PRODUK]') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings & System Status -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                <div class="flex items-center gap-2 text-xs font-mono text-neutral-400 bg-neutral-900/90 border border-neutral-800 px-3 py-1 rounded">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-neutral-400">NET:</span>
                    <span class="text-emerald-400 font-semibold">ENCRYPTED</span>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 border border-neutral-700 text-xs font-mono rounded bg-neutral-900 text-neutral-300 hover:text-white hover:border-emerald-500/50 focus:outline-none transition duration-150">
                            <div>usr: {{ Auth::user()->name }}</div>

                            <div class="ms-1 text-emerald-400">
                                <svg class="fill-current h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="font-mono text-xs hover:bg-neutral-800 hover:text-emerald-400">
                            {{ __('> PROFILE_SETTINGS') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="font-mono text-xs text-red-400 hover:bg-red-950/40 hover:text-red-300">
                                {{ __('> DISCONNECT (LOGOUT)') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-neutral-400 hover:text-white hover:bg-neutral-800 border border-neutral-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-neutral-900 border-b border-neutral-800">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-neutral-300">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('kasir.index')" :active="request()->routeIs('kasir.*')" class="text-neutral-300">
                {{ __('[01 // TERMINAL_KASIR]') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('produk.index')" :active="request()->routeIs('produk.*')" class="text-neutral-300">
                {{ __('[02 // DATA_PRODUK]') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
