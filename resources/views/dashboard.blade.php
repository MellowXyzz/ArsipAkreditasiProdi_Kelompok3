<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-[9px] uppercase tracking-[.2em] text-cyan-200">Portal Akun / UTM</p>
            <h1 class="mt-2 font-serif text-3xl font-normal text-white">
                {{ __('Dashboard') }}
            </h1>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl">
        <section class="border border-cyan-300/30 bg-[#0b1e49]/80 p-6 shadow-xl shadow-blue-950/20 backdrop-blur-md sm:p-8">
                <div class="font-sans text-blue-50">
                    {{ __("You're logged in!") }}
                </div>
        </section>
    </div>
</x-app-layout>
