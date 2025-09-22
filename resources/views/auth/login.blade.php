<x-guest-layout>
    {{-- =======================
         Logo & Teks Sambutan
    ======================== --}}
    <div class="text-center mb-6">
        {{-- Logo (ganti path dengan logo kamu sendiri) --}}
        <img src="{{ asset('images/logo.png') }}" alt="Logo Toko" class="mx-auto w-24 h-24 mb-3">

        <h1 class="text-2xl font-bold text-indigo-700">
            Selamat Datang di Sistem Toko
        </h1>
        <p class="text-gray-600 mt-1">
            Silakan login untuk melanjutkan
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}"
          class="bg-white p-6 rounded-xl shadow-md">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                       name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('register'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md
                          focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                   href="{{ route('register') }}">
                    {{ __('Register') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    {{-- Footer kecil --}}
    <div class="text-center mt-6 text-gray-500 text-sm">
        &copy; {{ date('Y') }} Sistem Toko – All rights reserved.
    </div>
</x-guest-layout>
 