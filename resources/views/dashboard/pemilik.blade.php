@extends('layouts.dashboard')
@section('title', 'Dashboard Pemilik Usaha')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl bg-primary text-on-primary p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="font-label-caps text-[11px] uppercase tracking-widest text-secondary-fixed-dim">Modul Kuliner</p>
            <h2 class="mt-1 font-headline-md text-headline-md font-extrabold">Halo, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-white/80">Kelola profil usaha, menu & harga, serta pantau ulasan pengunjung.</p>
        </div>
        <a href="{{ route('pemilik.usaha.create') }}" class="btn-secondary"><span class="material-symbols-outlined text-[18px]">add_business</span> Daftarkan usaha</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-4">
        @foreach ([
            ['Usaha', $usahas->count(), 'storefront'],
            ['Terverifikasi', $usahas->where('status_verifikasi', 'disetujui')->count(), 'verified'],
            ['Total menu', $usahas->sum('menus_count'), 'restaurant_menu'],
            ['Total ulasan', $usahas->sum('jumlah_ulasan'), 'reviews'],
        ] as [$l, $v, $i])
            <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
                <span class="material-symbols-outlined text-primary">{{ $i }}</span>
                <p class="mt-2 font-jakarta text-3xl font-extrabold text-on-surface">{{ $v }}</p>
                <p class="text-xs text-on-surface-variant">{{ $l }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-4">
            <h3 class="font-title-md text-title-md font-bold text-on-surface">Usaha saya</h3>
            @forelse ($usahas as $u)
                <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm flex gap-4">
                    <img src="{{ $u->foto_url }}" alt="" class="h-24 w-32 shrink-0 rounded-xl object-cover">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="font-semibold text-on-surface">{{ $u->nama }}</h4>
                            <span class="badge badge-{{ $u->status_verifikasi }}">{{ ucfirst($u->status_verifikasi) }}</span>
                        </div>
                        <p class="text-xs text-on-surface-variant">Kec. {{ $u->kecamatan ?: '—' }} · ★ {{ number_format($u->rating_rata, 1) }} ({{ $u->jumlah_ulasan }}) · {{ $u->menus_count }} menu
                            @if ($u->menu_menunggu_count) · <span class="text-secondary font-semibold">{{ $u->menu_menunggu_count }} menu menunggu persetujuan</span>@endif</p>
                        @if ($u->status_verifikasi === 'ditolak' && $u->catatan_verifikasi)
                            <p class="mt-1 text-xs text-error">Catatan admin: {{ $u->catatan_verifikasi }}</p>
                        @endif
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('pemilik.usaha.kelola', $u->id) }}" class="btn-primary btn-xs">Kelola</a>
                            <a href="{{ route('pemilik.menu.create', $u->id) }}" class="btn-outline btn-xs">+ Menu</a>
                            <a href="{{ route('pemilik.usaha.profil.edit', $u->id) }}" class="btn-ghost btn-xs">Edit profil</a>
                            <a href="{{ route('kuliner.show', $u->id) }}" target="_blank" class="btn-ghost btn-xs">Lihat halaman publik</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-surface-container-lowest p-10 text-center shadow-sm">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant">storefront</span>
                    <p class="mt-2 font-semibold">Belum ada usaha terdaftar.</p>
                    <a href="{{ route('pemilik.usaha.create') }}" class="btn-primary btn-sm mt-4">Daftarkan usaha pertama</a>
                </div>
            @endforelse
        </div>

        <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm h-fit">
            <h3 class="font-title-md text-title-md font-bold text-on-surface mb-3">Ulasan terbaru</h3>
            @forelse ($ulasanTerbaru as $r)
                <div class="border-t border-surface-container py-3 first:border-0">
                    <div class="flex items-center justify-between gap-2"><span class="text-sm font-semibold">{{ $r->nama }}</span><x-stars :rating="$r->rating" size="h-3 w-3" /></div>
                    <p class="text-xs text-on-surface-variant">{{ $r->judul_objek }} · {{ $r->created_at->diffForHumans() }}</p>
                    <p class="mt-1 text-sm text-on-surface-variant line-clamp-2">{{ $r->komentar }}</p>
                </div>
            @empty
                <p class="text-sm text-on-surface-variant">Belum ada ulasan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
