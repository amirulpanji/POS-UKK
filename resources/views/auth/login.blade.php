<x-guest-layout>
    <!-- Latar belakang gelap polos tanpa ornamen -->
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-900 font-mono py-12 px-4">
        
        <!-- Header / Logo Sederhana ala forum lama -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-emerald-600 tracking-wider">POS_MARKET</h1>
            <p class="text-xs text-gray-500 mt-1">secure vendor gateway</p>
        </div>

        <!-- Box Form Login -->
        <div class="max-w-md w-full bg-gray-800 border border-gray-700 p-6">
            
            <x-auth-session-status class="mb-4 text-emerald-500 text-sm" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Input Email/Username -->
                <div>
                    <label for="email" class="block text-sm text-gray-300 mb-1">Email / Username</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-gray-900 border border-gray-600 text-gray-200 px-3 py-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-xs" />
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-sm text-gray-300 mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full bg-gray-900 border border-gray-600 text-gray-200 px-3 py-2 rounded-none focus:outline-none focus:border-emerald-600 focus:ring-0">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-xs" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-2">
                    <label class="flex items-center text-sm text-gray-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="bg-gray-900 border-gray-600 text-emerald-600 rounded-none focus:ring-emerald-600 cursor-pointer">
                        <span class="ml-2">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-gray-500 hover:text-emerald-500 underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Tombol Submit Datar & Kaku -->
                <div class="mt-4 pt-4 border-t border-gray-700">
                    <button type="submit" class="w-full bg-emerald-800 hover:bg-emerald-700 text-gray-100 font-bold py-2 px-4 border border-emerald-600 rounded-none transition-colors">
                        LOG IN
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Footer Info -->
        <div class="mt-8 text-xs text-gray-600">
            <p>Use PGP encryption for sensitive communications.</p>
        </div>
    </div>
</x-guest-layout>