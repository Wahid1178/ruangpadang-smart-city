@extends('layouts.app')
@section('title', 'Jelajah Destinasi Wisata')

@section('content')
@include('partials.hero-modul', [
    'kicker' => 'Destinasi Wisata',
    'judul' => 'Pantai, bukit, masjid tua, dan kota lama Padang',
    'sub' => 'Destinasi yang sudah diverifikasi Dinas Pariwisata Kota Padang, lengkap dengan jam buka, harga tiket, peta, serta ulasan pengunjung.',
    'img' => 'images/seed/site-wisata.jpg',
    'ikon' => 'landscape',
])

<section class="w-full bg-surface-container-lowest shadow-sm sticky top-20 z-20">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-4">
        <form method="GET" action="{{ route('wisata.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-center" role="search">
            <label class="relative flex-1 lg:max-w-sm">
                <span class="sr-only">Cari destinasi</span>
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-outline">search</span>
                <input name="q" value="{{ $q }}" class="input pl-9" placeholder="Nama, alamat, atau kata kunci…">
            </label>
            @if ($kategoriAktif)<input type="hidden" name="kategori" value="{{ $kategoriAktif }}">@endif
            <div class="scroll-x flex gap-2 lg:flex-1">
                <a href="{{ route('wisata.index', array_filter(['q' => $q, 'urut' => $urut, 'kecamatan' => $kecamatan])) }}" class="chip shrink-0 {{ ! $kategoriAktif ? 'chip-active' : '' }}">Semua</a>
                @foreach ($kategori as $k)
                    <a href="{{ route('wisata.index', array_filter(['q' => $q, 'urut' => $urut, 'kecamatan' => $kecamatan, 'kategori' => $k->slug])) }}"
                       class="chip shrink-0 {{ $kategoriAktif === $k->slug ? 'chip-active' : '' }}">{{ $k->nama }} <span class="opacity-60">{{ $k->destinasi_count }}</span></a>
                @endforeach
            </div>
            <div class="flex gap-2">
                <select name="urut" class="input w-full lg:w-48" onchange="this.form.submit()" aria-label="Urutkan">
                    @foreach (['rating' => 'Rating tertinggi', 'ulasan' => 'Ulasan terbanyak', 'nama' => 'Nama (A–Z)', 'terbaru' => 'Terbaru'] as $v => $l)
                        <option value="{{ $v }}" @selected($urut === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Cari</button>
            </div>
        </form>
    </div>
</section>

<section class="w-full py-10 lg:py-14 bg-surface">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="mb-6 text-sm text-on-surface-variant">
                <span class="font-bold text-on-surface">{{ $destinasi->total() }}</span> destinasi
                @if ($q) untuk “{{ $q }}” @endif
                @if ($kategoriAktif) · {{ $kategori->firstWhere('slug', $kategoriAktif)?->nama }} @endif
                @if ($kecamatan) · Kec. {{ $kecamatan }} @endif
                @if ($q || $kategoriAktif || $kecamatan)
                    · <a href="{{ route('wisata.index') }}" class="font-semibold text-primary hover:underline">Hapus filter</a>
                @endif
            </p>

            @if ($destinasi->isEmpty())
                <div class="rounded-2xl bg-surface-container-lowest p-12 text-center shadow-sm">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant">explore_off</span>
                    <p class="mt-3 font-title-md text-title-md font-bold">Tidak ada destinasi yang cocok</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Coba kata kunci lain atau hapus filter kategori.</p>
                    <a href="{{ route('wisata.index') }}" class="btn-outline btn-sm mt-4">Hapus filter</a>
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($kartu as $k)
                    @include('partials.kartu', ['k' => $k])
                @endforeach
            </div>

            <div class="mt-8">{{ $destinasi->links() }}</div>
        </div>

        <aside class="lg:col-span-5">
            <div class="lg:sticky lg:top-44">
                <div class="relative z-0 h-[380px] overflow-hidden rounded-2xl shadow-sm lg:h-[calc(100vh-13rem)]"
                     data-map-view data-zoom="13" role="region" aria-label="Peta destinasi pada halaman ini"
                     data-markers="{{ json_encode($kartu->map(fn ($k) => ['lat' => $k['lat'], 'lng' => $k['lng'], 'nama' => $k['judul'], 'jenis' => 'wisata', 'url' => $k['url'], 'kategori' => $k['badge'], 'rating' => $k['rating'], 'gambar' => $k['foto']])->values()) }}"></div>
                <p class="meta mt-2 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">info</span>Klik penanda untuk melihat ringkasan destinasi.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
