@extends('layouts.dashboard')
@section('title', 'Dashboard Pengelola Wisata')
@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @include('partials.stat', ['label' => 'Destinasi saya', 'ico' => 'landmark', 'value' => $destinasi->count(), 'sub' => $destinasi->where('status_verifikasi', 'disetujui')->count() . ' disetujui'])
    @include('partials.stat', ['label' => 'Menunggu verifikasi', 'ico' => 'hourglass', 'value' => $destinasi->where('status_verifikasi', 'menunggu')->count()])
    @include('partials.stat', ['label' => 'Rating rata-rata', 'ico' => 'star', 'value' => number_format($rataRating, 1)])
    @include('partials.stat', ['label' => 'Total ulasan', 'ico' => 'message', 'value' => $totalUlasan])
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="panel p-5 xl:col-span-2">
        <div class="mb-3 flex items-center justify-between"><h2 class="font-display text-xl">Status destinasi saya</h2><a href="{{ route('pengelola.destinasi.create') }}" class="btn-primary btn-sm"><x-icon name="plus" /> Ajukan Destinasi</a></div>
        <div class="space-y-3">
            @forelse ($destinasi as $d)
                <div class="flex flex-col gap-3 rounded-lg p-3 border border-arang/10 sm:flex-row sm:items-center">
                    <img src="{{ $d->sampul_url }}" class="h-16 w-24 rounded-md object-cover" alt="">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><b>{{ $d->nama }}</b><x-status-badge :status="$d->status_verifikasi" />@if($d->is_published)<span class="badge bg-laut-50 text-laut-700">Tayang</span>@endif</div>
                        <div class="text-xs text-stone-500">{{ $d->kategori->nama }} · ★ {{ number_format($d->rating_rata, 1) }} ({{ $d->jumlah_ulasan }} ulasan)</div>
                        @if ($d->status_verifikasi === 'ditolak')<div class="mt-1 rounded-lg bg-marawa-50 px-2.5 py-1.5 text-xs text-marawa-800">Catatan admin: {{ $d->catatan_verifikasi }}</div>@endif
                    </div>
                    <a href="{{ route('pengelola.destinasi.edit', $d) }}" class="btn-outline btn-sm">Ubah</a>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-stone-500">Belum ada destinasi yang ditautkan ke akun Anda.</p>
            @endforelse
        </div>
    </div>
    <div class="panel p-5">
        <h2 class="font-display text-xl">Ulasan terbaru</h2>
        <div class="mt-3 space-y-3">
            @forelse ($ulasanTerbaru as $r)
                <div class="text-sm"><div><b>{{ $r->nama }}</b> <span class="text-emas-600">{{ str_repeat('★', $r->rating) }}</span></div><div class="text-xs text-stone-500">{{ $r->judul_objek }} · {{ $r->created_at->diffForHumans() }}</div><p class="line-clamp-2 text-stone-700">{{ $r->komentar }}</p></div>
            @empty <p class="text-sm text-stone-500">Belum ada ulasan.</p> @endforelse
        </div>
    </div>
</div>

<div class="panel mt-6 p-5">
    <h2 class="font-display text-xl">Event di destinasi saya <span class="text-sm font-normal text-stone-500">(dari Modul Event — siapkan jam buka & fasilitas)</span></h2>
    <div class="mt-3 overflow-x-auto">
        <table class="table-rp">
            <thead><tr><th>Event</th><th>Destinasi</th><th>Tanggal</th><th>Kuota</th><th>Status</th></tr></thead>
            <tbody class="divide-y divide-arang/[.07]">
                @forelse ($eventDiDestinasi as $e)
                    <tr><td class="font-semibold"><a href="{{ route('event.show', $e->slug) }}" target="_blank" class="flex items-center gap-3 hover:text-primary"><img src="{{ $e->gambar_url }}" class="h-10 w-14 rounded-lg object-cover" alt="">{{ $e->title }}</a></td><td>{{ $e->destinasi->nama ?? '—' }}</td><td class="whitespace-nowrap">{{ optional($e->start_date)->translatedFormat('d M Y H:i') }}</td><td>{{ $e->quota ?? '—' }}</td><td><span class="badge badge-netral">{{ $e->status }}</span></td></tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-stone-500">Belum ada event terjadwal di destinasi Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="panel mt-6 p-5">
    <h2 class="font-display text-xl">Kuliner terverifikasi di sekitar destinasi saya <span class="text-sm font-normal text-stone-500">(dari Modul Kuliner, radius 1 km)</span></h2>
    <div class="mt-3 grid gap-4 md:grid-cols-2">
        @foreach ($destinasi->where('status_verifikasi', 'disetujui') as $d)
            <div class="rounded-lg border border-arang/10 p-3">
                <p class="font-semibold">{{ $d->nama }}</p>
                @forelse ($kulinerSekitar[$d->id] ?? [] as $k)
                    <a href="{{ $k['url'] }}" target="_blank" class="mt-2 flex items-center gap-3 hover:text-primary"><img src="{{ $k['foto'] }}" class="h-10 w-14 rounded-lg object-cover" alt=""><span class="flex-1 text-sm">{{ $k['judul'] }}</span><span class="meta">{{ $k['jarak_km'] }} km</span></a>
                @empty
                    <p class="mt-1 text-sm text-stone-500">Belum ada usaha kuliner dalam 1 km.</p>
                @endforelse
            </div>
        @endforeach
    </div>
</div>
@endsection
