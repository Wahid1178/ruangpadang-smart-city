@extends('layouts.app')
@section('title', 'Peta Terpadu')

@section('content')
@include('partials.hero-modul', [
    'kicker' => 'Peta Terpadu',
    'judul' => 'Wisata, kuliner, dan event dalam satu peta',
    'sub' => 'Semua titik berasal dari data terverifikasi ketiga modul RuangPadang. Klik penanda untuk melihat ringkasan dan membuka halaman detail.',
    'img' => 'images/seed/site-hero.jpg',
    'ikon' => 'map',
])

<section class="w-full py-10 bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="mb-4 flex flex-wrap gap-3 text-sm">
            <span class="chip"><span class="rp-pin rp-pin-wisata !h-3 !w-3 !border-0"></span> Wisata ({{ $jumlah['wisata'] }})</span>
            <span class="chip"><span class="rp-pin rp-pin-kuliner !h-3 !w-3 !border-0"></span> Kuliner ({{ $jumlah['kuliner'] }})</span>
            <span class="chip"><span class="rp-pin rp-pin-event !h-3 !w-3 !border-0"></span> Event mendatang ({{ $jumlah['event'] }})</span>
        </div>
        <div class="relative z-0 h-[70vh] overflow-hidden rounded-2xl shadow-sm" data-map-view data-zoom="13"
             data-markers="{{ json_encode($markers) }}"></div>
    </div>
</section>
@endsection
