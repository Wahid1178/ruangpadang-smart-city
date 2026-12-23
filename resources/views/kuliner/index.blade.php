@extends('layouts.app')
@section('title', 'Kuliner Khas Minang')

@section('content')
@include('partials.hero-modul', [
    'kicker' => 'Kuliner Khas Minang',
    'judul' => 'Rumah makan & kedai Minang terverifikasi di Kota Padang',
    'sub' => 'Cari berdasarkan nama, menu, kecamatan, makanan khas, atau rating. Setiap usaha sudah diverifikasi admin dan dilengkapi menu, harga, lokasi, serta ulasan pengunjung.',
    'img' => 'images/seed/site-kuliner.jpg',
    'ikon' => 'restaurant',
])

<section class="w-full bg-surface-container-lowest shadow-sm sticky top-20 z-20">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-4">
        <form method="GET" action="{{ route('kuliner.index') }}" class="grid gap-3 md:grid-cols-12 md:items-center" role="search">
            <label class="relative md:col-span-4">
                <span class="sr-only">Cari usaha atau menu</span>
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-outline">search</span>
                <input name="q" value="{{ $q }}" class="input pl-9" placeholder="Nama usaha atau menu, mis. rendang…">
            </label>
            <select name="kecamatan" class="input md:col-span-2" aria-label="Kecamatan">
                <option value="">Semua kecamatan</option>
                @foreach ($daftarKecamatan as $k)<option value="{{ $k }}" @selected($kecamatan === $k)>{{ $k }}</option>@endforeach
            </select>
            <select name="makanan" class="input md:col-span-2" aria-label="Makanan khas">
                <option value="">Semua makanan khas</option>
                @foreach ($makananKhas as $m)<option value="{{ $m->slug }}" @selected($makananAktif === $m->slug)>{{ $m->nama }}</option>@endforeach
            </select>
            <select name="rating" class="input md:col-span-2" aria-label="Rating minimal">
                <option value="0">Semua rating</option>
                @foreach ([4.5, 4, 3.5, 3] as $r)<option value="{{ $r }}" @selected((float) $rating === (float) $r)>★ {{ $r }} ke atas</option>@endforeach
            </select>
            <div class="flex gap-2 md:col-span-2">
                <select name="urut" class="input" aria-label="Urutkan" onchange="this.form.submit()">
                    @foreach (['populer' => 'Terpopuler', 'rating' => 'Rating', 'nama' => 'Nama', 'terbaru' => 'Terbaru'] as $v => $l)
                        <option value="{{ $v }}" @selected($urut === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Cari</button>
            </div>
        </form>
        <div class="scroll-x mt-3 flex gap-2">
            <a href="{{ route('kuliner.makanan') }}" class="chip shrink-0"><span class="material-symbols-outlined text-[16px]">menu_book</span> Katalog makanan khas</a>
            @foreach ($makananKhas->take(10) as $m)
                <a href="{{ route('kuliner.index', array_filter(['makanan' => $m->slug, 'kecamatan' => $kecamatan])) }}" class="chip shrink-0 {{ $makananAktif === $m->slug ? 'chip-active' : '' }}">{{ $m->nama }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="w-full py-10 lg:py-14 bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="mb-6 text-sm text-on-surface-variant">
                <span class="font-bold text-on-surface">{{ $usaha->total() }}</span> usaha kuliner
                @if ($q) untuk “{{ $q }}” @endif
                @if ($kecamatan) · Kec. {{ $kecamatan }} @endif
                @if ($makananAktif) · {{ $makananKhas->firstWhere('slug', $makananAktif)?->nama }} @endif
                @if ($rating > 0) · ★ {{ $rating }}+ @endif
                @if ($q || $kecamatan || $makananAktif || $rating > 0)
                    · <a href="{{ route('kuliner.index') }}" class="font-semibold text-primary hover:underline">Hapus filter</a>
                @endif
            </p>

            @if ($usaha->isEmpty())
                <div class="rounded-2xl bg-surface-container-lowest p-12 text-center shadow-sm">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant">no_meals</span>
                    <p class="mt-3 font-title-md text-title-md font-bold">Usaha kuliner tidak ditemukan</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Coba kata kunci lain atau longgarkan filter.</p>
                    <a href="{{ route('kuliner.index') }}" class="btn-outline btn-sm mt-4">Hapus filter</a>
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($kartu as $k)
                    @include('partials.kartu', ['k' => $k])
                @endforeach
            </div>
            <div class="mt-8">{{ $usaha->links() }}</div>
        </div>

        <aside class="lg:col-span-5">
            <div class="lg:sticky lg:top-52">
                <div class="relative z-0 h-[380px] overflow-hidden rounded-2xl shadow-sm lg:h-[calc(100vh-15rem)]"
                     data-map-view data-zoom="13" role="region" aria-label="Peta usaha kuliner pada halaman ini"
                     data-markers="{{ json_encode($kartu->map(fn ($k) => ['lat' => $k['lat'], 'lng' => $k['lng'], 'nama' => $k['judul'], 'jenis' => 'kuliner', 'url' => $k['url'], 'kategori' => $k['badge'], 'rating' => $k['rating'], 'gambar' => $k['foto']])->values()) }}"></div>
                <p class="meta mt-2 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">info</span>Peta menampilkan usaha pada halaman ini (FR-06).</p>
            </div>
        </aside>
    </div>
</section>
@endsection
