@extends('layouts.app')
@section('title', 'Katalog Makanan Khas Minang')

@section('content')
@include('partials.hero-modul', [
    'kicker' => 'Katalog Makanan Khas',
    'judul' => 'Kenali masakan Minang sebelum mencicipinya',
    'sub' => 'Acuan makanan khas Minangkabau beserta asal daerahnya. Pilih makanan untuk melihat usaha terverifikasi di Kota Padang yang menyajikannya.',
    'img' => 'images/seed/makanan-rendang.jpg',
    'ikon' => 'menu_book',
])

<section class="w-full py-12 lg:py-16 bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($makanan as $m)
            <article class="group relative bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col">
                <div class="relative h-48 bg-surface-container overflow-hidden">
                    <img src="{{ $m->gambar_url }}" alt="{{ $m->nama }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-secondary text-on-secondary font-label-caps text-[10px] uppercase tracking-wider">{{ $m->asal_daerah ?: 'Minangkabau' }}</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">
                            <a href="{{ route('kuliner.makanan.show', $m) }}" class="after:absolute after:inset-0 hover:text-primary">{{ $m->nama }}</a>
                        </h2>
                        <p class="mt-1.5 text-body-sm text-on-surface-variant line-clamp-3">{{ $m->deskripsi }}</p>
                    </div>
                    <div class="pt-3 border-t border-surface-container flex items-center justify-between text-xs">
                        <span class="text-on-surface-variant">{{ $m->menus_count }} menu di Padang</span>
                        <span class="inline-flex items-center gap-1 font-bold text-secondary">Cari tempat <span class="material-symbols-outlined text-[15px]">arrow_forward</span></span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
