@extends('layouts.app')
@section('title', 'Panduan 3 Hari Eksplorasi Padang')

@section('content')
<section class="w-full py-10 bg-surface print:py-0">
    <div class="max-w-[960px] mx-auto px-6">
        <div class="flex items-center justify-between gap-4 print:hidden">
            <a href="{{ route('home') }}" class="btn-outline btn-sm">← Beranda</a>
            <button type="button" onclick="window.print()" class="btn-primary btn-sm"><span class="material-symbols-outlined text-[18px]">download</span> Cetak / Simpan PDF</button>
        </div>

        <header class="mt-8">
            <p class="kicker text-primary">Panduan Resmi RuangPadang</p>
            <h1 class="mt-2 font-headline-lg text-headline-lg font-extrabold text-on-surface">3 Hari Eksplorasi Padang Tanpa Bingung</h1>
            <p class="mt-2 text-on-surface-variant">Disusun otomatis dari destinasi, kuliner, dan event terverifikasi per {{ now()->translatedFormat('d F Y') }}.</p>
        </header>

        @foreach ([1, 2, 3] as $hari)
            @php $w = $wisata->slice(($hari - 1) * 3, 3); $k = $kuliner->slice(($hari - 1) * 3, 3); @endphp
            <article class="mt-10 rounded-2xl bg-surface-container-lowest p-6 shadow-sm break-inside-avoid">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Hari {{ $hari }}</h2>
                <div class="mt-4 grid gap-6 md:grid-cols-2">
                    <div>
                        <h3 class="kicker text-on-surface-variant mb-2">Destinasi</h3>
                        <ol class="space-y-3">
                            @foreach ($w as $d)
                                <li class="flex gap-3">
                                    <img src="{{ $d->sampul_url }}" alt="" class="h-14 w-20 rounded-lg object-cover">
                                    <div><a href="{{ route('wisata.show', $d) }}" class="font-semibold hover:text-primary">{{ $d->nama }}</a>
                                        <p class="text-xs text-on-surface-variant">{{ $d->jam_operasional ?: '—' }} · {{ $d->harga_tiket ?: '—' }}</p></div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    <div>
                        <h3 class="kicker text-on-surface-variant mb-2">Makan di</h3>
                        <ol class="space-y-3">
                            @foreach ($k as $u)
                                <li class="flex gap-3">
                                    <img src="{{ $u->foto_url }}" alt="" class="h-14 w-20 rounded-lg object-cover">
                                    <div><a href="{{ route('kuliner.show', $u->id) }}" class="font-semibold hover:text-primary">{{ $u->nama }}</a>
                                        <p class="text-xs text-on-surface-variant">Kec. {{ $u->kecamatan }} · {{ $u->harga_range ?? '—' }}</p></div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </article>
        @endforeach

        @if ($event->isNotEmpty())
            <article class="mt-10 rounded-2xl bg-surface-container-lowest p-6 shadow-sm">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Agenda terdekat</h2>
                <ul class="mt-4 divide-y divide-surface-container">
                    @foreach ($event as $e)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <a href="{{ route('event.show', $e->slug) }}" class="font-semibold hover:text-primary">{{ $e->title }}</a>
                            <span class="text-sm text-on-surface-variant">{{ optional($e->start_date)->translatedFormat('d M Y') }} · {{ $e->venue_name }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        @endif
    </div>
</section>
@endsection
