@extends('layouts.app')
@section('title', $d->nama)
@section('meta', Str::limit(strip_tags($d->deskripsi), 150))

@section('content')
@php
    $kreditHtml = function ($path) {
        $c = photo_credit($path);
        return $c ? 'Foto: <a href="' . e($c['source']) . '" target="_blank" rel="noopener license" class="underline underline-offset-2">' . e(Str::limit($c['author'], 40)) . '</a> · ' . e($c['license']) : '';
    };
    $fotoPertama = $d->foto->first();
    $koordinat = sprintf('%.4f°%s  %.4f°%s', abs($d->latitude), $d->latitude < 0 ? 'LS' : 'LU', abs($d->longitude), $d->longitude < 0 ? 'BB' : 'BT');
@endphp
<div class="mx-auto max-w-7xl px-4 pt-8 sm:px-6">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-sm text-stone-500">
        <a href="{{ route('wisata.index') }}" class="hover:text-arang">Wisata</a> <x-icon name="chevron-right" size="h-3.5 w-3.5" />
        <a href="{{ route('wisata.index', ['kategori' => $d->kategori->slug]) }}" class="hover:text-arang">{{ $d->kategori->nama }}</a> <x-icon name="chevron-right" size="h-3.5 w-3.5" />
        <span class="text-arang" aria-current="page">{{ $d->nama }}</span>
    </nav>

    @if (! ($d->status_verifikasi === 'disetujui' && $d->is_published))
        <div class="mt-5 flex items-start gap-3 rounded-md border border-emas-400/40 bg-emas-50 p-4 text-sm text-emas-700"><x-icon name="eye" size="h-5 w-5" /> <p>Mode pratinjau — destinasi ini belum tampil di publik (status: <b>{{ $d->status_verifikasi }}</b>{{ $d->is_published ? '' : ', belum dipublikasikan' }}).</p></div>
    @endif

    <header class="mt-6 grid gap-4 border-b border-arang/12 pb-8 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-8">
            <p class="kicker text-marawa-700">{{ $d->kategori->nama }}</p>
            <h1 class="mt-2 font-display text-4xl leading-[1.05] sm:text-6xl">{{ $d->nama }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 lg:col-span-4 lg:justify-end">
            <span class="flex items-center gap-2"><x-stars :rating="$d->rating_rata" /> <b class="font-display text-xl">{{ number_format($d->rating_rata, 1) }}</b></span>
            <a href="#ulasan" class="text-sm text-stone-600 underline decoration-arang/20 underline-offset-4 hover:text-arang">{{ $d->jumlah_ulasan }} ulasan</a>
        </div>
    </header>

    {{-- Galeri --}}
    <div data-gallery class="mt-8 grid gap-3 lg:grid-cols-12">
        <figure class="lg:col-span-9">
            <div class="overflow-hidden rounded-md">
                <img data-gallery-main src="{{ $d->sampul_url }}" alt="{{ $d->nama }}" class="aspect-[16/9] w-full object-cover" fetchpriority="high">
            </div>
            <figcaption data-gallery-credit class="mt-2 text-[11px] text-stone-400">{!! $kreditHtml($fotoPertama?->path) !!}</figcaption>
        </figure>
        @if ($d->foto->count() > 1)
            <div class="flex gap-3 overflow-x-auto pb-1 lg:col-span-3 lg:flex-col lg:overflow-visible">
                @foreach ($d->foto as $f)
                    <button type="button" data-gallery-thumb="{{ $f->url }}" data-credit="{{ $kreditHtml($f->path) }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="Tampilkan foto {{ $loop->iteration }}"
                            class="shrink-0 overflow-hidden rounded-md outline-offset-2 {{ $loop->first ? 'outline-2 outline-arang' : '' }}">
                        <img src="{{ $f->url }}" class="h-20 w-28 object-cover transition hover:opacity-85 lg:aspect-[16/10] lg:h-auto lg:w-full" alt="" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="mt-12 grid gap-12 lg:grid-cols-12">
        <div class="space-y-16 lg:col-span-8">
            <section>
                <h2 class="sr-only">Tentang {{ $d->nama }}</h2>
                <div class="prose-rp dropcap max-w-[68ch]">{!! collect(preg_split('/\n\s*\n/', trim($d->deskripsi)))->map(fn ($p) => '<p>' . nl2br(e($p)) . '</p>')->join('') !!}</div>
            </section>

            {{-- Integrasi Modul Event --}}
            @if ($eventDiSini->isNotEmpty())
                <section>
                    <h2 class="mb-6 border-b border-arang/12 pb-3 font-display text-2xl">Agenda di tempat ini</h2>
                    <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2">
                        @foreach ($eventDiSini as $e) @include('partials.card-event') @endforeach
                    </div>
                </section>
            @endif

            <section id="ulasan" class="scroll-mt-24">
                <h2 class="mb-6 border-b border-arang/12 pb-3 font-display text-2xl">Ulasan pengunjung</h2>
                @include('partials.rating-ringkasan', ['obj' => $d])
                <div class="mt-8">@include('partials.ulasan-form', ['action' => route('wisata.ulasan.store', $d), 'min' => 10, 'jenisLabel' => 'destinasi ini'])</div>
                <div class="mt-6">@include('partials.ulasan-list')</div>
            </section>
        </div>

        <aside class="space-y-10 lg:col-span-4">
            <section class="lg:sticky lg:top-24">
                <h2 class="kicker mb-3 font-sans text-stone-500">Info praktis</h2>
                <dl class="divide-y divide-arang/10 border-y border-arang/10 text-sm">
                    @foreach ([['pin', 'Alamat', $d->alamat], ['clock', 'Jam buka', $d->jam_operasional], ['ticket', 'Tiket masuk', $d->harga_tiket], ['phone', 'Kontak', $d->kontak]] as [$ico, $label, $val])
                        <div class="flex gap-3 py-3">
                            <x-icon :name="$ico" class="mt-0.5 text-stone-400" />
                            <div><dt class="text-xs text-stone-500">{{ $label }}</dt><dd class="mt-0.5 font-medium">{{ $val ?: '—' }}</dd></div>
                        </div>
                    @endforeach
                </dl>
                <div class="mt-4 h-56 overflow-hidden rounded-md border border-arang/10" data-map-view data-zoom="15" role="region" aria-label="Peta lokasi {{ $d->nama }}"
                     data-markers="{{ json_encode([['lat' => $d->latitude, 'lng' => $d->longitude, 'nama' => $d->nama, 'jenis' => 'wisata']]) }}"></div>
                <p class="meta mt-2">{{ $koordinat }}</p>
                <a href="{{ $d->petunjuk_arah_url }}" target="_blank" rel="noopener" class="btn-ink mt-4 w-full"><x-icon name="navigation" /> Petunjuk arah</a>
            </section>
        </aside>
    </div>

    {{-- Integrasi: sekitar (GeoService - Haversine 2 km) --}}
    <section class="mt-20 border-t-2 border-arang pt-6">
        <h2 class="font-display text-3xl">Di sekitar {{ $d->nama }}</h2>
        <p class="mt-1 text-sm text-stone-500">Dalam radius 2 km.</p>
        <div class="mt-8 grid gap-10 md:grid-cols-3">
            @include('partials.nearby-list', ['judul' => 'Tempat makan', 'list' => $kulinerTerdekat, 'jenis' => 'kuliner', 'kosong' => 'Belum ada tempat makan dalam radius 2 km.'])
            @include('partials.nearby-list', ['judul' => 'Agenda terdekat', 'list' => $eventTerdekat, 'jenis' => 'event', 'kosong' => 'Tidak ada agenda mendatang di sekitar.'])
            @include('partials.nearby-list', ['judul' => 'Destinasi lain', 'list' => $wisataTerdekat, 'jenis' => 'wisata', 'kosong' => 'Tidak ada destinasi lain di sekitar.'])
        </div>
    </section>
</div>
@endsection
