@extends('layouts.dashboard')
@section('title', 'Verifikasi Usaha Kuliner')

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        @foreach (['menunggu' => 'Menunggu', 'ditolak' => 'Ditolak', 'disetujui' => 'Disetujui', 'semua' => 'Semua'] as $k => $l)
            <a href="{{ route('admin.kuliner.index', ['status' => $k, 'q' => $q ?: null]) }}" class="chip {{ $status === $k ? 'chip-active' : '' }}">{{ $l }} @if (isset($jumlah[$k]))({{ $jumlah[$k] }})@endif</a>
        @endforeach
        <input type="hidden" name="status" value="{{ $status }}">
        <input name="q" value="{{ $q }}" class="input !w-64 ml-auto" placeholder="Cari nama usaha…">
        <button class="btn-primary btn-sm">Cari</button>
    </form>

    @forelse ($usaha as $u)
        <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm grid gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2 flex gap-4">
                <img src="{{ $u->foto_url }}" alt="" class="h-28 w-36 shrink-0 rounded-xl object-cover">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-semibold text-on-surface">{{ $u->nama }}</h3>
                        <span class="badge badge-{{ $u->status_verifikasi }}">{{ ucfirst($u->status_verifikasi) }}</span>
                    </div>
                    <p class="text-sm text-on-surface-variant">{{ $u->kategori ?: 'Kuliner' }} · {{ $u->alamat }} · Kec. {{ $u->kecamatan ?: '—' }}</p>
                    <p class="text-sm text-on-surface-variant">Pemilik: {{ $u->pemilik->name ?? '—' }} ({{ $u->pemilik->email ?? '—' }}) · {{ $u->menus_count }} menu · Jam: {{ $u->jam_operasional ?: '—' }}</p>
                    @if ($u->deskripsi)<p class="mt-1 text-sm line-clamp-2">{{ $u->deskripsi }}</p>@endif
                    @if ($u->catatan_verifikasi)<p class="mt-1 text-xs text-error">Catatan: {{ $u->catatan_verifikasi }}</p>@endif
                    <a href="{{ route('kuliner.show', $u->id) }}" target="_blank" class="mt-2 inline-flex text-sm font-semibold text-primary hover:underline">Pratinjau halaman →</a>
                </div>
            </div>
            <div class="space-y-2">
                @if ($u->latitude && $u->longitude)
                    <div class="h-32 overflow-hidden rounded-xl" data-map-view data-zoom="15" data-markers="{{ json_encode([['lat' => $u->latitude, 'lng' => $u->longitude, 'nama' => $u->nama, 'jenis' => 'kuliner']]) }}"></div>
                @endif
                @if ($u->status_verifikasi !== 'disetujui')
                    <form method="POST" action="{{ route('admin.kuliner.setujui', $u) }}">@csrf<button class="btn-success w-full btn-sm">Setujui &amp; tampilkan</button></form>
                @endif
                <form method="POST" action="{{ route('admin.kuliner.tolak', $u) }}" class="space-y-2">
                    @csrf
                    <textarea name="catatan_verifikasi" rows="2" class="input" required minlength="5" placeholder="Catatan penolakan…"></textarea>
                    <button class="btn-danger w-full btn-sm">{{ $u->status_verifikasi === 'disetujui' ? 'Cabut verifikasi' : 'Tolak' }}</button>
                </form>
            </div>
        </div>
    @empty
        <div class="rounded-2xl bg-surface-container-lowest p-12 text-center shadow-sm text-on-surface-variant">Tidak ada usaha pada status ini.</div>
    @endforelse
    {{ $usaha->links() }}
</div>
@endsection
