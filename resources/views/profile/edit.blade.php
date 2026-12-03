<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-[9px] uppercase tracking-[.2em] text-cyan-200">Pengaturan / Akun</p>
            <h1 class="mt-2 font-serif text-3xl font-normal text-white">{{ __('Profile') }}</h1>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl">
        <div class="space-y-5">
            <section class="border border-cyan-300/30 bg-[#0b1e49]/80 p-5 shadow-lg shadow-blue-950/20 sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="border border-cyan-300/30 bg-[#0b1e49]/80 p-5 shadow-lg shadow-blue-950/20 sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            <section class="border border-pink-200/30 bg-[#0b1e49]/80 p-5 shadow-lg shadow-blue-950/20 sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
