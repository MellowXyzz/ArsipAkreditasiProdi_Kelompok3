@extends('layouts.app')
@section('title', 'Kriteria '.$criterion->number)
@section('content')
<div class="mx-auto max-w-6xl px-6 pt-12">

  <p class="font-mono text-sm text-muted">
    <a href="{{ route('criteria.index') }}" class="underline underline-offset-4 hover:text-clay">Kriteria</a> / {{ str_pad($criterion->number, 2, '0', STR_PAD_LEFT) }}
  </p>

  <div class="mt-4 flex flex-wrap items-baseline gap-x-8">
    <span class="font-mono text-7xl leading-none text-clay md:text-9xl">{{ str_pad($criterion->number, 2, '0', STR_PAD_LEFT) }}</span>
    <h1 class="min-w-0 flex-1 basis-80 font-serif text-4xl font-semibold leading-tight md:text-5xl">{{ $criterion->name }}</h1>
  </div>

  {{-- Filter --}}
  <form method="GET" class="mt-12 flex flex-wrap items-end gap-x-8 gap-y-5 border-t border-ink pt-6">
    <div class="flex flex-1 basis-64 flex-col">
      <label for="q" class="font-mono text-xs uppercase tracking-widest text-muted">Cari</label>
      <input id="q" name="q" value="{{ request('q') }}" placeholder="Judul dokumen"
             class="min-h-11 border-0 border-b border-ink bg-transparent px-0 focus:border-b-2 focus:border-clay focus:outline-none focus:ring-0">
    </div>
    <div class="flex w-44 flex-col">
      <label for="type" class="font-mono text-xs uppercase tracking-widest text-muted">Jenis</label>
      <select id="type" name="type" class="min-h-11 border-0 border-b border-ink bg-transparent px-0 focus:border-b-2 focus:border-clay focus:outline-none focus:ring-0">
        <option value="">Semua</option>
        @foreach ($types as $t)
          <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <div class="flex w-32 flex-col">
      <label for="year" class="font-mono text-xs uppercase tracking-widest text-muted">Tahun</label>
      <select id="year" name="year" class="min-h-11 border-0 border-b border-ink bg-transparent px-0 focus:border-b-2 focus:border-clay focus:outline-none focus:ring-0">
        <option value="">Semua</option>
        @foreach ($years as $y)
          <option value="{{ $y }}" @selected((string) request('year') === (string) $y)>{{ $y }}</option>
        @endforeach
      </select>
    </div>
    <button class="min-h-11 bg-ink px-6 font-semibold text-paper hover:bg-clay">Terapkan</button>
  </form>

  {{-- Tabel buku besar --}}
  <div class="mt-8 overflow-x-auto">
    <table class="w-full min-w-[720px] text-left">
      <thead>
        <tr class="border-y border-ink font-mono text-xs uppercase tracking-widest text-muted">
          <th class="py-3 pr-4 font-normal">Judul dokumen</th>
          <th class="px-3 py-3 font-normal">Jenis</th>
          <th class="px-3 py-3 font-normal">Tahun</th>
          <th class="px-3 py-3 font-normal">Berkas</th>
          <th class="py-3 pl-3 text-right font-normal">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($documents as $d)
          <tr class="border-b border-rule align-top">
            <td class="py-5 pr-4">
              <a href="{{ route('documents.show', $d) }}" class="font-serif text-xl font-semibold decoration-clay decoration-2 underline-offset-4 hover:underline">{{ $d->title }}</a>
              <span class="mt-0.5 block font-mono text-xs text-muted">Diunggah {{ $d->created_at->translatedFormat('d M Y') }}</span>
            </td>
            <td class="px-3 py-5 text-sm">{{ $d->type }}</td>
            <td class="px-3 py-5 font-mono text-sm">{{ $d->year }}</td>
            <td class="px-3 py-5 font-mono text-sm text-muted">{{ $d->size_label }}</td>
            <td class="whitespace-nowrap py-5 pl-3 text-right text-sm font-semibold">
              <a href="{{ route('documents.show', $d) }}" class="text-forest underline underline-offset-4 hover:text-clay">Lihat →</a>
              <a href="{{ route('documents.download', $d) }}" class="ml-4 text-forest underline underline-offset-4 hover:text-clay">Unduh →</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="py-14 text-center text-muted">Belum ada dokumen yang sesuai.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-8">{{ $documents->links() }}</div>
</div>
@endsection