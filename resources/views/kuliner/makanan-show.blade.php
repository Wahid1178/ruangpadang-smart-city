@extends('layouts.app')
@section('title', $m->nama)

@section('content')
@include('partials.hero-modul', [
    'kicker' => 'Makanan Khas · ' . ($m->asal_daerah ?: 'Minangkabau'),
    'judul' => $m->nama,
    'sub' => $m->deskripsi,
    'img' => $m->gambar ?: 'images/seed/site-kuliner.jpg',
    'ikon' => 'menu_book',
])

<section class="w-full py-12 lg:py-16 bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="flex items-center justify-between gap-4 mb-6">
            <h2 class="font-headline-md text-headline-md font-bold text-on-surface">Tempat menyajikan {{ $m->nama }}</h2>
            <a href="{{ route('kuliner.makanan') }}" class="btn-outline btn-sm">← Katalog</a>
        </div>
        @if ($kartu->isEmpty())
            <div class="rounded-2xl bg-surface-container-lowest p-10 text-center text-on-surface-variant shadow-sm">Belum ada usaha terverifikasi yang mencantumkan menu {{ $m->nama }}.</div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($kartu as $k)
                    @include('partials.kartu', ['k' => $k])
                @endforeach
            </div>
        @endif

        @if ($lainnya->isNotEmpty())
            <h3 class="mt-14 mb-4 font-headline-sm text-headline-sm font-bold text-on-surface">Makanan khas lainnya</h3>
            <div class="flex flex-wrap gap-2">
                @foreach ($lainnya as $l)
                    <a href="{{ route('kuliner.makanan.show', $l) }}" class="chip">{{ $l->nama }}</a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
