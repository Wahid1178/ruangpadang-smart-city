@extends('layouts.dashboard')
@section('title', 'Kelola ' . $usaha->nama)

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm flex flex-col md:flex-row gap-5">
        <img src="{{ $usaha->foto_url }}" alt="" class="h-36 w-full md:w-56 rounded-xl object-cover">
        <div class="flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ $usaha->nama }}</h2>
                <span class="badge badge-{{ $usaha->status_verifikasi }}">{{ ucfirst($usaha->status_verifikasi) }}</span>
            </div>
            <p class="text-sm text-on-surface-variant">{{ $usaha->alamat }} · Kec. {{ $usaha->kecamatan }} · {{ $usaha->jam_operasional ?: 'jam belum diisi' }}</p>
            <p class="mt-1 text-sm">★ <b>{{ number_format($usaha->rating_rata, 1) }}</b> dari {{ $usaha->jumlah_ulasan }} ulasan</p>
            @if ($usaha->status_verifikasi === 'ditolak' && $usaha->catatan_verifikasi)
                <p class="mt-2 rounded-lg bg-error-container p-2 text-sm text-on-error-container">Catatan admin: {{ $usaha->catatan_verifikasi }}</p>
            @endif
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('pemilik.usaha.profil.edit', $usaha->id) }}" class="btn-outline btn-sm"><span class="material-symbols-outlined text-[16px]">edit</span> Edit profil</a>
                <a href="{{ route('pemilik.menu.create', $usaha->id) }}" class="btn-primary btn-sm"><span class="material-symbols-outlined text-[16px]">add</span> Tambah menu</a>
                <a href="{{ route('kuliner.show', $usaha->id) }}" target="_blank" class="btn-ghost btn-sm"><span class="material-symbols-outlined text-[16px]">open_in_new</span> Halaman publik</a>
            </div>
        </div>
    </div>

    <div id="menu" class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
        <div class="p-5 flex items-center justify-between"><h3 class="font-title-md text-title-md font-bold">Menu &amp; harga ({{ $usaha->menus->count() }})</h3></div>
        <div class="overflow-x-auto">
            <table class="rp-table">
                <thead><tr><th>Menu</th><th>Makanan khas</th><th>Harga</th><th>Tersedia</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @forelse ($usaha->menus as $m)
                    <tr>
                        <td><div class="flex items-center gap-3"><img src="{{ $m->foto_url ?? $usaha->foto_url }}" class="h-10 w-10 rounded-lg object-cover" alt=""><span class="font-semibold">{{ $m->nama }}</span></div></td>
                        <td>{{ $m->makananKhas->nama ?? '—' }}</td>
                        <td class="font-semibold">{{ $m->harga_label }}</td>
                        <td>{!! $m->tersedia ? '<span class="badge badge-success">Ya</span>' : '<span class="badge badge-netral">Habis</span>' !!}</td>
                        <td><span class="badge badge-{{ $m->status }}">{{ ucfirst($m->status) }}</span>
                            @if ($m->catatan_admin)<p class="text-[11px] text-error mt-1">{{ $m->catatan_admin }}</p>@endif</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('pemilik.menu.edit', [$usaha->id, $m->id]) }}" class="btn-outline btn-xs">Edit</a>
                            <form method="POST" action="{{ route('pemilik.menu.destroy', [$usaha->id, $m->id]) }}" class="inline" data-confirm="Hapus menu {{ $m->nama }}?">
                                @csrf @method('DELETE')<button class="btn-danger btn-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-on-surface-variant py-8">Belum ada menu. <a href="{{ route('pemilik.menu.create', $usaha->id) }}" class="text-primary font-semibold">Tambah menu</a></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
            <h3 class="font-title-md text-title-md font-bold mb-2">Ulasan pengunjung</h3>
            @forelse ($ulasan as $r)
                <div class="border-t border-surface-container py-3 first:border-0">
                    <div class="flex items-center gap-2"><span class="text-sm font-semibold">{{ $r->nama }}</span><x-stars :rating="$r->rating" size="h-3 w-3" />
                        <span class="meta">{{ $r->created_at->diffForHumans() }}</span>
                        @if ($r->status === 'disembunyikan')<span class="badge badge-disembunyikan">Disembunyikan admin</span>@endif</div>
                    <p class="mt-1 text-sm text-on-surface-variant">{{ $r->komentar }}</p>
                </div>
            @empty
                <p class="text-sm text-on-surface-variant">Belum ada ulasan.</p>
            @endforelse
            <div class="mt-3">{{ $ulasan->links() }}</div>
        </div>
        <div class="space-y-4">
            <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
                <h3 class="font-title-md text-title-md font-bold mb-3">Wisata terdekat</h3>
                @forelse ($wisataDekat as $k)
                    <a href="{{ $k['url'] }}" target="_blank" class="flex items-center gap-3 py-2 hover:text-primary"><img src="{{ $k['foto'] }}" class="h-10 w-14 rounded-lg object-cover" alt=""><span class="text-sm font-semibold flex-1">{{ $k['judul'] }}</span><span class="meta">{{ $k['jarak_km'] }} km</span></a>
                @empty <p class="text-sm text-on-surface-variant">Tidak ada dalam 2 km.</p> @endforelse
            </div>
            <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
                <h3 class="font-title-md text-title-md font-bold mb-3">Event di sekitar &amp; yang diikuti</h3>
                @foreach ($eventDiikuti as $e)
                    <a href="{{ route('event.show', $e->slug) }}" target="_blank" class="flex items-center gap-3 py-2 hover:text-primary"><img src="{{ $e->gambar_url }}" class="h-10 w-14 rounded-lg object-cover" alt=""><span class="text-sm font-semibold flex-1">{{ $e->title }}</span><span class="badge badge-success">Ikut</span></a>
                @endforeach
                @foreach ($eventDekat->whereNotIn('id', $eventDiikuti->pluck('id')) as $k)
                    <a href="{{ $k['url'] }}" target="_blank" class="flex items-center gap-3 py-2 hover:text-primary"><img src="{{ $k['foto'] }}" class="h-10 w-14 rounded-lg object-cover" alt=""><span class="text-sm font-semibold flex-1">{{ $k['judul'] }}</span><span class="meta">{{ $k['jarak_km'] }} km</span></a>
                @endforeach
                @if ($eventDiikuti->isEmpty() && $eventDekat->isEmpty())<p class="text-sm text-on-surface-variant">Belum ada event di sekitar.</p>@endif
            </div>
        </div>
    </div>
</div>
@endsection
