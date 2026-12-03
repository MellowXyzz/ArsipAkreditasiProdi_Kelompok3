<footer class="relative overflow-hidden border-t border-[#0870E0] bg-[#0A2540] text-white">

    {{-- GRID BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 opacity-30"
         style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
    </div>

    <div class="relative z-10 mx-auto grid w-full max-w-7xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-2 lg:px-12">

        {{-- BRAND --}}
        <div>
            <p class="font-mono text-[10px] tracking-[.2em] text-[#F8B010]">
                ACADEMIC ARCHIVE / UTM
            </p>

            <h2 class="mt-5 font-serif text-2xl font-normal text-white sm:text-3xl">
                Prodi Sistem <span class="italic text-[#F8B010]">Informasi</span>
            </h2>

            <p class="mt-3 text-sm leading-7 text-white/80">
                {{ config('prodi.faculty') }}
                · {{ config('prodi.univ') }}
            </p>

            <div class="mt-6 h-px w-20 bg-[#F8B010]"></div>
        </div>

        {{-- CONTACT --}}
        <div class="md:justify-self-end md:w-full md:max-w-md">

            <p class="font-mono text-[10px] tracking-[.2em] text-[#F8B010]">
                KONTAK / INFORMATION
            </p>

            <div class="mt-5 space-y-4 text-sm leading-6 text-white/90">

                <p class="flex items-start gap-3">
                    <span class="font-mono text-[#F8B010]">01.</span>
                    <span>{{ config('prodi.contact.address') }}</span>
                </p>

                <p class="flex items-start gap-3">
                    <span class="font-mono text-[#F8B010]">02.</span>
                    <span>{{ config('prodi.contact.email') }}</span>
                </p>

                <p class="flex items-start gap-3">
                    <span class="font-mono text-[#F8B010]">03.</span>
                    <span>{{ config('prodi.contact.phone') }}</span>
                </p>

            </div>

        </div>

    </div>

    {{-- COPYRIGHT --}}
    <div class="relative z-10 border-t border-white/20 bg-black/20">

        <div class="mx-auto flex w-full max-w-7xl flex-col justify-between gap-3 px-5 py-5 font-mono text-[9px] tracking-[.15em] text-white/70 sm:px-8 md:flex-row lg:px-12">

            <span>
                © {{ date('Y') }} ARSIP AKREDITASI SI UTM
            </span>

            <span class="text-[#F8B010]">
                DOCUMENTING TOMORROW, <span class="text-white">TODAY</span>
            </span>

        </div>

    </div>

</footer>