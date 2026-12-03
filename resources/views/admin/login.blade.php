<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <div x-data="{ visible: false }" class="relative mt-1">
                <x-text-input id="password" class="block w-full pe-24"
                                x-bind:type="visible ? 'text' : 'password'"
                                name="password"
                                required autocomplete="current-password" />
                <button type="button"
                        x-on:click="visible = ! visible"
                        x-bind:aria-pressed="visible.toString()"
                        x-text="visible ? 'Sembunyikan' : 'Lihat'"
                        class="absolute inset-y-0 end-3 my-auto h-10 px-2 font-mono text-[10px] uppercase tracking-wider text-[#0870E0] transition hover:text-[#0A4FA8] focus:outline-none focus:ring-2 focus:ring-[#0870E0]">
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="border-[#484848]/40 bg-white text-[#0870E0] shadow-sm focus:ring-[#0870E0]" name="remember">
                <span class="ms-2 text-sm text-[#484848]">{{ __('Remember me') }}</span>
            </label>
        </div>

        <!-- reCAPTCHA: Saya bukan robot -->
        <div class="mt-4">
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-theme="light"></div>
            <x-input-error :messages="$errors->get('g-recaptcha-response')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="text-sm text-[#0870E0] underline hover:text-[#0A4FA8] focus:outline-none focus:ring-2 focus:ring-[#0870E0]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</x-guest-layout>