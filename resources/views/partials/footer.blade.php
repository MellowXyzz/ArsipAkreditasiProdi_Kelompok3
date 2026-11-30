<footer class="relative overflow-hidden border-t border-cyan-300/30 bg-gradient-to-r from-[#08132f] via-[#0b1e49] to-[#155ca8] text-white">

    {{-- GRID BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 opacity-30"
         style="background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 26px 26px;">
    </div>

    <div class="relative z-10 mx-auto grid w-full max-w-7xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-2 lg:px-12">

        {{-- BRAND --}}
        <div>
            <p class="font-mono text-[10px] tracking-[.2em] text-cyan-200">
                ACADEMIC ARCHIVE / UTM
            </p>

            <h2 class="mt-5 font-serif text-2xl font-normal text-white sm:text-3xl">
                Prodi Sistem <span class="italic text-pink-300">Informasi</span>
            </h2>

            <p class="mt-3 text-sm leading-7 text-blue-100/80">
                {{ config('prodi.faculty') }}
                · {{ config('prodi.univ') }}
            </p>

            <div class="mt-6 h-px w-20 bg-gradient-to-r from-cyan-300 to-pink-300"></div>
        </div>

        {{-- CONTACT --}}
        <div class="md:justify-self-end md:w-full md:max-w-md">

            <p class="font-mono text-[10px] tracking-[.2em] text-cyan-200">
                KONTAK / INFORMATION
            </p>

            <div class="mt-5 space-y-4 text-sm leading-6 text-blue-50/90">

                <p class="flex items-start gap-3">
                    <span class="font-mono text-pink-300">01.</span>
                    <span>{{ config('prodi.contact.address') }}</span>
                </p>

                <p class="flex items-start gap-3">
                    <span class="font-mono text-pink-300">02.</span>
                    <span>{{ config('prodi.contact.email') }}</span>
                </p>

                <p class="flex items-start gap-3">
                    <span class="font-mono text-pink-300">03.</span>
                    <span>{{ config('prodi.contact.phone') }}</span>
                </p>

            </div>

        </div>

    </div>

    {{-- COPYRIGHT --}}
    <div class="relative z-10 border-t border-cyan-200/20 bg-[#08132f]/40">

        <div class="mx-auto flex w-full max-w-7xl flex-col justify-between gap-3 px-5 py-5 font-mono text-[9px] tracking-[.15em] text-blue-100/70 sm:px-8 md:flex-row lg:px-12">

            <span>
                © {{ date('Y') }} ARSIP AKREDITASI SI UTM
            </span>

            <span class="text-cyan-200">
                DOCUMENTING TOMORROW, <span class="text-pink-300">TODAY</span>
            </span>

        </div>

    </div>

</footer>