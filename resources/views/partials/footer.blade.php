<footer class="mt-24 bg-forest text-paper">
  <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 md:grid-cols-2">
    <div>
      <p class="font-serif text-3xl font-semibold leading-tight">Prodi Sistem Informasi</p>
      <p class="mt-2 text-paper/80">{{ config('prodi.faculty') }} · {{ config('prodi.univ') }}</p>
    </div>
    <div class="font-mono text-sm leading-7 text-paper/90">
      <p class="mb-1 uppercase tracking-widest text-paper/60">Kontak</p>
      <p>{{ config('prodi.contact.address') }}</p>
      <p>{{ config('prodi.contact.email') }}</p>
      <p>{{ config('prodi.contact.phone') }}</p>
    </div>
  </div>
</footer>