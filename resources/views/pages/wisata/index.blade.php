@extends('layouts.app')
@section('title', 'Jelajah Destinasi Wisata')

@section('content')
@include('partials.page-hero', [
    'kicker' => 'Destinasi wisata',
    'title' => 'Pantai, bukit, masjid tua, dan kota lama',
    'sub' => 'Destinasi di Kota Padang yang sudah diverifikasi Dinas Pariwisata, lengkap dengan jam buka, harga tiket, dan ulasan pengunjung.',
    'img' => 'images/seed/site-wisata.jpg',
])

<div class="mx-auto max-w-7xl px-4 sm:px-6">
    {{-- Bilah filter --}}
    <div class="border-b border-arang/10 py-4">
        <form class="flex flex-col gap-3 lg:flex-row lg:items-center" role="search">
            <label class="relative flex-1 lg:max-w-sm">
                <span class="sr-only">Cari destinasi</span>
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" />
                <input name="q" value="{{ $q }}" class="input pl-9" placeholder="Nama, alamat, atau kata kunci…">
            </label>
            @if ($kategoriAktif)<input type="hidden" name="kategori" value="{{ $kategoriAktif }}">@endif
            <div class="scroll-x -mx-4 flex gap-2 px-4 lg:mx-0 lg:flex-1 lg:px-0">
                <a href="{{ route('wisata.index', array_filter(['q' => $q, 'urut' => $urut])) }}" class="chip shrink-0 {{ ! $kategoriAktif ? 'chip-active' : '' }}">Semua</a>
                @foreach ($kategori as $k)
                    <a href="{{ route('wisata.index', array_filter(['q' => $q, 'urut' => $urut, 'kategori' => $k->slug])) }}" class="chip shrink-0 {{ $kategoriAktif === $k->slug ? 'chip-active' : '' }}">{{ $k->nama }}</a>
                @endforeach
            </div>
            <div class="flex gap-2">
                <label class="sr-only" for="urut">Urutkan</label>
                <select id="urut" name="urut" class="input w-full lg:w-48" onchange="this.form.submit()">
                    @foreach (['rating' => 'Rating tertinggi', 'ulasan' => 'Ulasan terbanyak', 'nama' => 'Nama (A–Z)', 'terbaru' => 'Terbaru'] as $v => $l)
                        <option value="{{ $v }}" @selected($urut === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-ink">Cari</button>
            </div>
        </form>
    </div>

    <div class="grid gap-10 pt-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <p class="mb-6 text-sm text-stone-600"><span class="font-semibold text-arang">{{ $destinasi->total() }}</span> destinasi @if ($q) untuk “{{ $q }}” @endif @if ($kategoriAktif) · {{ $kategori->firstWhere('slug', $kategoriAktif)?->nama }} @endif</p>
            @if ($destinasi->isEmpty())
                @include('partials.empty', ['icon' => 'map', 'title' => 'Tidak ada destinasi yang cocok', 'text' => 'Coba kata kunci lain atau hapus filter kategori.', 'action' => [route('wisata.index'), 'Hapus filter']])
            @endif
            <div class="grid gap-x-6 gap-y-12 sm:grid-cols-2">
                @foreach ($destinasi as $d)
                    @include('partials.card-wisata')
                @endforeach
            </div>
            {{ $destinasi->links() }}
        </div>
        <aside class="lg:col-span-5">
            <div class="lg:sticky lg:top-24">
                <div class="h-[380px] overflow-hidden rounded-lg border border-arang/10 lg:h-[calc(100vh-8rem)]" data-map-view data-zoom="13" role="region" aria-label="Peta destinasi pada halaman ini"
                     data-markers="{{ json_encode($destinasi->map(fn ($d) => ['lat' => $d->latitude, 'lng' => $d->longitude, 'nama' => $d->nama, 'jenis' => 'wisata', 'url' => route('wisata.show', $d), 'kategori' => $d->kategori->nama, 'rating' => $d->rating_rata, 'jumlah_ulasan' => $d->jumlah_ulasan, 'gambar' => $d->sampul_url])->values()) }}"></div>
                <p class="meta mt-2">Peta menampilkan destinasi pada halaman ini.</p>
            </div>
        </aside>
    </div>
</div>
@endsection
