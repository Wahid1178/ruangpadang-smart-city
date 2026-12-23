@extends('layouts.app')
@section('title', $d->nama)

@section('content')
@php
    $kreditHtml = function ($path) {
        $c = photo_credit($path);
        return $c ? 'Foto: <a href="' . e($c['source']) . '" target="_blank" rel="noopener license" class="underline underline-offset-2">' . e(Str::limit($c['author'], 40)) . '</a> · ' . e($c['license']) : '';
    };
    $fotoPertama = $d->foto->firstWhere('is_sampul', true) ?? $d->foto->first();
@endphp

<section class="w-full bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a href="{{ route('wisata.index') }}" class="hover:text-primary">Wisata</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a href="{{ route('wisata.index', ['kategori' => $d->kategori->slug]) }}" class="hover:text-primary">{{ $d->kategori->nama }}</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-semibold" aria-current="page">{{ $d->nama }}</span>
        </nav>

        @if (! ($d->status_verifikasi === 'disetujui' && $d->is_published))
            <div class="mt-5 flex items-start gap-3 rounded-xl bg-secondary-fixed p-4 text-sm text-on-secondary-fixed">
                <span class="material-symbols-outlined">visibility</span>
                <p>Mode pratinjau — destinasi ini belum tampil di publik (status: <b>{{ $d->status_verifikasi }}</b>{{ $d->is_published ? '' : ', belum dipublikasikan' }}).</p>
            </div>
        @endif

        <header class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="inline-flex px-3 py-1 rounded-full bg-primary text-on-primary font-label-caps text-[10px] uppercase tracking-wider">{{ $d->kategori->nama }}</span>
                <h1 class="mt-3 font-headline-xl text-headline-xl-mobile md:text-headline-xl font-extrabold tracking-tight text-on-surface">{{ $d->nama }}</h1>
                <p class="mt-1 flex items-center gap-1 text-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-primary">location_on</span>{{ $d->alamat }}</p>
            </div>
            <a href="#ulasan" class="flex items-center gap-3 rounded-2xl bg-surface-container-lowest px-5 py-3 shadow-sm hover:shadow-md transition">
                <span class="font-jakarta text-3xl font-extrabold">{{ number_format($d->rating_rata, 1) }}</span>
                <span><x-stars :rating="$d->rating_rata" /><span class="block text-xs text-on-surface-variant">{{ $d->jumlah_ulasan }} ulasan</span></span>
            </a>
        </header>

        {{-- Galeri (FR-04) --}}
        <div data-gallery class="mt-8 grid gap-3 lg:grid-cols-12">
            <figure class="{{ $d->foto->count() > 1 ? 'lg:col-span-9' : 'lg:col-span-12' }}">
                <div class="overflow-hidden rounded-2xl bg-surface-container">
                    <img data-gallery-main src="{{ $d->sampul_url }}" alt="{{ $d->nama }}" class="aspect-[16/9] w-full object-cover" fetchpriority="high">
                </div>
                <figcaption data-gallery-credit class="mt-2 text-[11px] text-on-surface-variant">{!! $kreditHtml($fotoPertama?->path) !!}</figcaption>
            </figure>
            @if ($d->foto->count() > 1)
                <div class="flex gap-3 overflow-x-auto pb-1 lg:col-span-3 lg:flex-col lg:overflow-visible">
                    @foreach ($d->foto as $f)
                        <button type="button" data-gallery-thumb="{{ $f->url }}" data-credit="{{ $kreditHtml($f->path) }}"
                                aria-label="Tampilkan foto {{ $loop->iteration }}"
                                class="shrink-0 overflow-hidden rounded-xl {{ $loop->first ? 'ring-2 ring-primary' : '' }}">
                            <img src="{{ $f->url }}" class="h-20 w-28 object-cover transition hover:opacity-85 lg:aspect-[16/10] lg:h-auto lg:w-full" alt="" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<section class="w-full bg-surface py-10 lg:py-14">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin grid gap-10 lg:grid-cols-12">
        <div class="space-y-12 lg:col-span-8">
            <div class="rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
                <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-4">Tentang destinasi</h2>
                <div class="prose-rp max-w-[70ch]">
                    {!! collect(preg_split('/\n\s*\n/', trim($d->deskripsi)))->map(fn ($p) => '<p>' . nl2br(e($p)) . '</p>')->join('') !!}
                </div>
            </div>

            {{-- Integrasi Modul Event: event di destinasi ini (FR-19) --}}
            <div class="rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#0f766e]">event</span>Event di destinasi ini
                    </h2>
                    <a href="{{ route('event.index') }}" class="text-sm font-bold text-primary hover:underline">Semua event</a>
                </div>
                @if ($eventDiSini->isEmpty())
                    <p class="text-sm text-on-surface-variant">Belum ada agenda mendatang yang berlokasi di {{ $d->nama }}.</p>
                @else
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ($eventDiSini as $k)
                            @include('partials.kartu', ['k' => $k, 'compact' => true])
                        @endforeach
                    </div>
                @endif
            </div>

            <div id="ulasan" class="scroll-mt-24 rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
                <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-6">Ulasan &amp; rating pengunjung</h2>
                @include('partials.rating-ringkasan', ['obj' => $d])
                <div class="mt-8">
                    @include('partials.ulasan-form', ['action' => route('wisata.ulasan.store', $d), 'min' => 10, 'jenisLabel' => $d->nama])
                </div>
                <div class="mt-4">@include('partials.ulasan-list')</div>
            </div>
        </div>

        <aside class="lg:col-span-4">
            <div class="lg:sticky lg:top-24 rounded-2xl bg-surface-container-lowest p-6 shadow-sm">
                <h2 class="font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-3">Info praktis</h2>
                <dl class="divide-y divide-surface-container text-sm">
                    @foreach ([['location_on', 'Alamat', $d->alamat], ['schedule', 'Jam buka', $d->jam_operasional], ['confirmation_number', 'Tiket masuk', $d->harga_tiket], ['call', 'Kontak', $d->kontak]] as [$ico, $label, $val])
                        <div class="flex gap-3 py-3">
                            <span class="material-symbols-outlined text-[20px] text-primary">{{ $ico }}</span>
                            <div><dt class="text-xs text-on-surface-variant">{{ $label }}</dt><dd class="mt-0.5 font-medium text-on-surface">{{ $val ?: '—' }}</dd></div>
                        </div>
                    @endforeach
                </dl>
                <div class="relative z-0 mt-4 h-56 overflow-hidden rounded-xl" data-map-view data-zoom="15" role="region" aria-label="Peta lokasi {{ $d->nama }}"
                     data-markers="{{ json_encode([['lat' => $d->latitude, 'lng' => $d->longitude, 'nama' => $d->nama, 'jenis' => 'wisata']]) }}"></div>
                <a href="{{ $d->petunjuk_arah_url }}" target="_blank" rel="noopener" class="btn-primary mt-4 w-full">
                    <span class="material-symbols-outlined text-[18px]">directions</span> Petunjuk arah
                </a>
                @if (Route::has('retribusi.step1') && $d->harga_tiket && ! str_contains(strtolower($d->harga_tiket), 'gratis'))
                    <a href="{{ route('retribusi.step1', $d->slug) }}" class="btn-outline mt-2 w-full">
                        <span class="material-symbols-outlined text-[18px]">local_activity</span> Pesan tiket masuk
                    </a>
                @endif
            </div>
        </aside>
    </div>
</section>

@include('partials.sekitar', [
    'judul' => 'Di sekitar ' . $d->nama,
    'radius' => 2,
    'kelompok' => ['kuliner' => $sekitar['kuliner'], 'event' => $sekitar['event'], 'wisata' => $sekitar['wisata']],
])
@endsection
