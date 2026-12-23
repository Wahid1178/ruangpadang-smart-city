{{-- Header halaman daftar (seragam untuk Wisata, Kuliner, Event, Makanan Khas). $kicker, $judul, $sub, $img, $ikon --}}
<section class="relative w-full -mt-20 pt-20 overflow-hidden bg-primary text-on-primary">
    <img src="{{ asset($img) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/85 to-primary/40"></div>
    <div class="relative max-w-[1280px] mx-auto px-6 lg:px-margin py-14 lg:py-20">
        <div class="flex items-center gap-2 text-secondary-fixed-dim mb-2">
            <span class="material-symbols-outlined text-[20px]">{{ $ikon ?? 'explore' }}</span>
            <span class="font-label-caps text-label-caps tracking-widest uppercase font-bold">{{ $kicker }}</span>
        </div>
        <h1 class="font-headline-xl text-headline-xl-mobile md:text-headline-xl font-extrabold tracking-tight max-w-3xl">{{ $judul }}</h1>
        <p class="mt-3 font-body-lg text-body-md md:text-body-lg text-white/85 max-w-2xl">{{ $sub }}</p>
    </div>
</section>
