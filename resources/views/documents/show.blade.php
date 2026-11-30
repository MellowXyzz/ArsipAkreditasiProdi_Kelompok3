@extends('layouts.app')
@section('title', $document->title)
@section('content')
<div class="mx-auto max-w-6xl px-6 pt-12">

  <p class="font-mono text-sm text-muted">
    <a href="{{ route('criteria.show', $document->criterion) }}" class="underline underline-offset-4 hover:text-clay">
      Kriteria {{ str_pad($document->criterion->number, 2, '0', STR_PAD_LEFT) }}
    </a> / Dokumen
  </p>
  <h1 class="mt-4 max-w-4xl font-serif text-4xl font-semibold leading-tight md:text-6xl">{{ $document->title }}</h1>

  <div class="mt-10 grid gap-10 border-t border-ink pt-8 lg:grid-cols-[1fr_320px]">

    {{-- Pratinjau --}}
    <div class="min-w-0">
      @if (str_ends_with($document->file_path, '.pdf'))
        <iframe src="{{ route('documents.file', $document) }}" title="Pratinjau {{ $document->title }}"
                class="h-[680px] w-full border border-ink bg-white"></iframe>
      @else
        <div class="flex h-72 items-center justify-center border border-ink p-6 text-center text-muted">
          Pratinjau hanya tersedia untuk PDF. Silakan unduh dokumen.
        </div>
      @endif
    </div>

    {{-- Kartu katalog --}}
    <aside class="flex flex-col gap-8">
      <div>
        <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Kartu katalog</h2>
        @php
          $meta = [
            'Kriteria' => $document->criterion->number.'. '.$document->criterion->name,
            'Jenis'    => $document->type,
            'Tahun'    => $document->year,
            'Format'   => $document->size_label,
            'Diunggah' => $document->created_at->translatedFormat('d M Y'),
          ];
        @endphp
        <dl class="mt-3 border-t border-ink text-sm">
          @foreach ($meta as $k => $v)
            <div class="flex justify-between gap-4 border-b border-rule py-3">
              <dt class="font-mono text-muted">{{ $k }}</dt><dd class="text-right">{{ $v }}</dd>
            </div>
          @endforeach
        </dl>
        @if ($document->description)
          <p class="mt-4 leading-relaxed text-muted">{{ $document->description }}</p>
        @endif
        <a href="{{ route('documents.download', $document) }}"
           class="mt-6 flex min-h-12 items-center justify-center bg-clay font-semibold text-white hover:bg-ink">Unduh dokumen →</a>
      </div>

      <div>
        <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Dokumen lain di kriteria ini</h2>
        <ul class="mt-3 border-t border-ink">
          @foreach ($related as $r)
            <li class="border-b border-rule">
              <a href="{{ route('documents.show', $r) }}" class="flex min-h-11 items-center py-2 font-serif text-lg hover:text-clay">{{ $r->title }}</a>
            </li>
          @endforeach
        </ul>
      </div>
    </aside>
  </div>
</div>
@endsection