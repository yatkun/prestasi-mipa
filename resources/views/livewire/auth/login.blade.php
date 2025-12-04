<div class="min-h-screen bg-gradient-to-br from-indigo-600 to-indigo-800 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 p-8 text-center">
                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-4 text-2xl">
                    🎓
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">FMIPA Prestasi</h1>
                <p class="text-indigo-100 text-sm">Sistem Data Prestasi Fakultas MIPA</p>
            </div>

            <!-- Form -->
            <form wire:submit="login" class="p-8 space-y-6">
                <!-- Error Message -->
                @if($errorMessage)
                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-600 text-sm font-medium">{{ $errorMessage }}</p>
                    </div>
                @endif

                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        Username
                    </label>
                    <input
                        type="text"
                        id="username"
                        wire:model="username"
                        placeholder="Masukkan username Anda"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    >
                    @error('username')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700">
                            Password
                        </label>
                        <button
                            type="button"
                            wire:click="$toggle('showPassword')"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-medium"
                        >
                            {{ $showPassword ? 'Sembunyikan' : 'Tampilkan' }}
                        </button>
                    </div>
                    <input
                        type="{{ $showPassword ? 'text' : 'password' }}"
                        id="password"
                        wire:model="password"
                        placeholder="Masukkan password Anda"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    >
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="rememberMe"
                        wire:model="rememberMe"
                        class="w-4 h-4 text-indigo-600 rounded focus:ring-2 focus:ring-indigo-500 cursor-pointer"
                    >
                    <label for="rememberMe" class="ml-2 text-sm text-gray-600 cursor-pointer">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold rounded-lg hover:shadow-lg transform hover:scale-105 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>Login</span>
                    <span wire:loading>
                        <svg class="animate-spin h-5 w-5 inline mr-2" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Loading...
                    </span>
                </button>

             
            </form>

            <!-- Footer -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-200">
                <p class="text-center text-sm text-gray-600">
                    &copy; 2025 FMIPA - Universitas Sulawesi Barat. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</div>
