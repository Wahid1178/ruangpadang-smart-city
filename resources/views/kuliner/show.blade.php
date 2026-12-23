@extends('layouts.app')
@section('title', $u->nama)

@section('content')
<section class="w-full bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <a href="{{ route('kuliner.index') }}" class="hover:text-primary">Kuliner</a>
            @if ($u->kecamatan)
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <a href="{{ route('kuliner.index', ['kecamatan' => $u->kecamatan]) }}" class="hover:text-primary">Kec. {{ $u->kecamatan }}</a>
            @endif
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-on-surface font-semibold" aria-current="page">{{ $u->nama }}</span>
        </nav>

        @if ($u->status_verifikasi !== 'disetujui')
            <div class="mt-5 flex items-start gap-3 rounded-xl bg-secondary-fixed p-4 text-sm text-on-secondary-fixed">
                <span class="material-symbols-outlined">visibility</span>
                <p>Mode pratinjau — usaha ini belum tampil di publik (status: <b>{{ $u->status_verifikasi }}</b>).
                    @if ($u->catatan_verifikasi)<br>Catatan admin: {{ $u->catatan_verifikasi }}@endif</p>
            </div>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7 overflow-hidden rounded-2xl bg-surface-container">
                <img src="{{ $u->foto_url }}" alt="{{ $u->nama }}" class="aspect-[16/9] w-full object-cover">
            </div>
            <header class="lg:col-span-5">
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full bg-secondary text-on-secondary font-label-caps text-[10px] uppercase tracking-wider">{{ $u->kategori ?: 'Kuliner' }}</span>
                    @if ($u->status_verifikasi === 'disetujui')<span class="badge badge-disetujui">Terverifikasi</span>@endif
                </div>
                <h1 class="mt-3 font-headline-lg text-headline-lg font-extrabold tracking-tight text-on-surface">{{ $u->nama }}</h1>
                <p class="mt-2 text-on-surface-variant leading-relaxed">{{ $u->deskripsi ?: 'Usaha kuliner di Kota Padang.' }}</p>
                <a href="#ulasan" class="mt-5 inline-flex items-center gap-3 rounded-2xl bg-surface-container-lowest px-5 py-3 shadow-sm hover:shadow-md transition">
                    <span class="font-jakarta text-3xl font-extrabold">{{ number_format($u->rating_rata, 1) }}</span>
                    <span><x-stars :rating="$u->rating_rata" /><span class="block text-xs text-on-surface-variant">{{ $u->jumlah_ulasan }} ulasan</span></span>
                </a>
            </header>
        </div>
    </div>
</section>

<section class="w-full bg-surface py-10 lg:py-14">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin grid gap-10 lg:grid-cols-12">
        <div class="space-y-10 lg:col-span-8">
            <div class="rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
                <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2 mb-5">
                    <span class="material-symbols-outlined text-secondary">restaurant_menu</span>Menu &amp; harga
                    <span class="text-sm font-normal text-on-surface-variant">({{ $u->menuPublik->count() }})</span>
                </h2>
                @if ($u->menuPublik->isEmpty())
                    <p class="text-sm text-on-surface-variant">Pemilik usaha belum menambahkan menu.</p>
                @else
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($u->menuPublik as $m)
                            <div class="flex gap-4 rounded-xl border border-surface-container p-3">
                                <img src="{{ $m->foto_url ?? $u->foto_url }}" alt="{{ $m->nama }}" class="h-20 w-20 shrink-0 rounded-lg object-cover" loading="lazy">
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-on-surface leading-snug">{{ $m->nama }}</p>
                                    @if ($m->makananKhas)
                                        <a href="{{ route('kuliner.makanan.show', $m->makananKhas) }}" class="text-[11px] font-bold uppercase tracking-wide text-secondary hover:underline">{{ $m->makananKhas->nama }}</a>
                                    @endif
                                    @if ($m->deskripsi)<p class="text-xs text-on-surface-variant line-clamp-2">{{ $m->deskripsi }}</p>@endif
                                    <p class="mt-1 font-jakarta font-extrabold text-primary">{{ $m->harga_label }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($eventDiikuti->isNotEmpty() || $promo->isNotEmpty())
                <div class="rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
                    <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2 mb-5">
                        <span class="material-symbols-outlined text-[#0f766e]">celebration</span>Ikut meramaikan event
                    </h2>
                    @if ($promo->isNotEmpty())
                        <div class="mb-6 grid gap-3 sm:grid-cols-2">
                            @foreach ($promo as $p)
                                <div class="rounded-xl border-2 border-dashed border-secondary-fixed-dim bg-secondary-fixed/40 p-4">
                                    <p class="text-xs font-bold uppercase tracking-wide text-secondary">Promo {{ $p->event }}</p>
                                    <p class="mt-1 font-semibold text-on-surface">{{ $p->nama }} · diskon {{ (int) $p->diskon }}%</p>
                                    @if ($p->kode)
                                        <button type="button" class="btn-secondary btn-xs mt-2" onclick="navigator.clipboard && navigator.clipboard.writeText(@js($p->kode)); this.textContent='Tersalin: ' + @js($p->kode);">Salin kode {{ $p->kode }}</button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ($eventDiikuti as $k)
                            @include('partials.kartu', ['k' => $k, 'compact' => true])
                        @endforeach
                    </div>
                </div>
            @endif

            <div id="ulasan" class="scroll-mt-24 rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
                <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-6">Ulasan &amp; rating pengunjung</h2>
                @include('partials.rating-ringkasan', ['obj' => $u])
                <div class="mt-8">
                    @include('partials.ulasan-form', ['action' => route('kuliner.ulasan.store', $u->id), 'min' => 20, 'jenisLabel' => $u->nama])
                </div>
                <div class="mt-4">@include('partials.ulasan-list')</div>
            </div>
        </div>

        <aside class="lg:col-span-4">
            <div class="lg:sticky lg:top-24 rounded-2xl bg-surface-container-lowest p-6 shadow-sm">
                <h2 class="font-label-caps text-label-caps uppercase tracking-widest text-on-surface-variant mb-3">Info usaha</h2>
                <dl class="divide-y divide-surface-container text-sm">
                    @foreach ([['location_on', 'Alamat', $u->alamat], ['map', 'Kecamatan', $u->kecamatan], ['schedule', 'Jam operasional', $u->jam_operasional], ['payments', 'Kisaran harga', $u->harga_range], ['call', 'Kontak', $u->telepon]] as [$ico, $label, $val])
                        <div class="flex gap-3 py-3">
                            <span class="material-symbols-outlined text-[20px] text-secondary">{{ $ico }}</span>
                            <div><dt class="text-xs text-on-surface-variant">{{ $label }}</dt><dd class="mt-0.5 font-medium text-on-surface">{{ $val ?: '—' }}</dd></div>
                        </div>
                    @endforeach
                </dl>
                @if ($u->latitude && $u->longitude)
                    <div class="relative z-0 mt-4 h-56 overflow-hidden rounded-xl" data-map-view data-zoom="16"
                         data-markers="{{ json_encode([['lat' => $u->latitude, 'lng' => $u->longitude, 'nama' => $u->nama, 'jenis' => 'kuliner']]) }}"></div>
                    <a href="{{ $u->petunjuk_arah_url }}" target="_blank" rel="noopener" class="btn-primary mt-4 w-full">
                        <span class="material-symbols-outlined text-[18px]">directions</span> Petunjuk arah
                    </a>
                @endif
                @if ($u->telepon)
                    <a href="https://wa.me/62{{ ltrim(preg_replace('/\D/', '', $u->telepon), '0') }}" target="_blank" rel="noopener" class="btn-outline mt-2 w-full">
                        <span class="material-symbols-outlined text-[18px]">chat</span> Hubungi via WhatsApp
                    </a>
                @endif
            </div>
        </aside>
    </div>
</section>

@include('partials.sekitar', [
    'judul' => 'Di sekitar ' . $u->nama,
    'radius' => 2,
    'kelompok' => ['wisata' => $sekitar['wisata'], 'event' => $sekitar['event'], 'kuliner' => $sekitar['kuliner']],
])
@endsection
