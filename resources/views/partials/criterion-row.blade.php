<a href="{{ route('criteria.show', $c) }}"
   class="group grid grid-cols-[auto_1fr] items-baseline gap-x-5 border-t border-rule py-6 transition-colors hover:bg-forest/5 sm:grid-cols-[auto_1fr_auto] sm:gap-x-10">
  <span class="font-mono text-4xl text-clay sm:text-6xl">{{ str_pad($c->number, 2, '0', STR_PAD_LEFT) }}</span>
  <span class="min-w-0">
    <span class="block font-serif text-2xl font-semibold leading-tight decoration-clay decoration-2 underline-offset-4 group-hover:underline sm:text-3xl">{{ $c->name }}</span>
    @if ($showDesc ?? false)
      <span class="mt-1.5 block max-w-2xl text-muted">{{ $c->description }}</span>
    @endif
    <span class="mt-1 block font-mono text-sm text-muted sm:hidden">{{ $c->documents_count }} dokumen →</span>
  </span>
  <span class="hidden font-mono text-sm text-muted sm:block">{{ $c->documents_count }} dokumen →</span>
</a>