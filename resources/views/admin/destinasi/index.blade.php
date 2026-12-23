@extends('layouts.dashboard')

@section('title', 'Kelola Destinasi')

@section('content')
@php
    $items = $destinasi ?? ($destinations ?? collect());
    $qVal = $q ?? request('q', '');
    $statusVal = $status ?? request('status', '');

    $prefix = request()->routeIs('admin.wisata.*') && Route::has('admin.wisata.index')
        ? 'admin.wisata'
        : (Route::has('admin.destinasi.index') ? 'admin.destinasi' : 'admin.wisata');

    $routeCreate     = Route::has("{$prefix}.create") ? route("{$prefix}.create") : null;
    $routeVerifikasi = Route::has("{$prefix}.verifikasi")
        ? route("{$prefix}.verifikasi")
        : (Route::has('admin.destinasi.verifikasi') ? route('admin.destinasi.verifikasi') : null);

    $safeRoute = static function (string $name, $param): ?string {
        if (!Route::has($name)) {
            return null;
        }
        try {
            return route($name, $param);
        } catch (\Throwable $e) {
            return null;
        }
    };
@endphp

<div class="space-y-6">
    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                <span>Super Admin</span>
                <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                <span class="text-primary font-bold">Kurasi Destinasi</span>
            </div>
            <h1 class="font-jakarta text-2xl font-bold text-on-surface mt-1">Kelola Destinasi Wisata</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Kelola data destinasi, status verifikasi, dan penayangan ke publik.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($routeVerifikasi)
                <a href="{{ $routeVerifikasi }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-surface-container text-sm font-semibold text-on-surface transition">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Antrean Verifikasi</span>
                </a>
            @endif

            @if ($routeCreate)
                <a href="{{ $routeCreate }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-primary-container hover:opacity-95 text-sm font-semibold text-on-primary shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Tambah Destinasi</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ $qVal }}" placeholder="Cari nama atau kecamatan destinasi..."
                   class="flex-1 min-w-[220px] h-10 px-3.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20">

            <select name="status" onchange="this.form.submit()"
                    class="h-10 px-3.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">Semua status</option>
                @foreach (['draft', 'curated', 'published', 'archived', 'menunggu', 'disetujui', 'ditolak'] as $s)
                    <option value="{{ $s }}" @selected($statusVal === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>

            <button type="submit"
                    class="h-10 px-4 rounded-lg border border-outline-variant hover:bg-surface-container text-sm font-semibold text-on-surface transition">
                Cari
            </button>

            @if ($qVal !== '' || $statusVal !== '')
                <a href="{{ url()->current() }}" class="h-10 inline-flex items-center px-3 text-sm text-on-surface-variant hover:text-on-surface">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Destinasi --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-container-low text-on-surface-variant text-xs font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Destinasi</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Pengelola / Wilayah</th>
                        <th class="py-3.5 px-4">Rating</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Publikasi</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/30">
                    @forelse ($items as $d)
                        @php
                            $namaDest = $d->nama ?? $d->name ?? '-';
                            $alamatDest = $d->alamat ?? $d->address ?? $d->kecamatan ?? '-';
                            $katDest = $d->kategori->nama ?? $d->category ?? '-';
                            $pengelolaDest = $d->pengelola->name ?? ($d->kecamatan ?? '-');
                            $ratingDest = $d->rating_rata ?? $d->rating ?? 0;
                            $ulasanDest = $d->jumlah_ulasan ?? 0;
                            $statusDest = $d->status_verifikasi ?? $d->status ?? 'draft';
                            $isPub = isset($d->is_published) ? (bool) $d->is_published : (($d->status ?? '') === 'published');
                            $fotoDest = $d->sampul_url ?? (!empty($d->cover_image) ? asset('storage/' . $d->cover_image) : asset('images/logo-ruangpadang.png'));

                            $publicShowUrl = filled($d->slug ?? null)
                                ? $safeRoute('wisata.show', $d)
                                : null;
                            $publikasiUrl = $safeRoute("{$prefix}.publikasi", $d);
                            $editUrl      = $safeRoute("{$prefix}.edit", $d);
                            $destroyUrl   = $safeRoute("{$prefix}.destroy", $d);
                        @endphp
                        <tr class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $fotoDest }}" class="h-11 w-14 rounded-lg object-cover shrink-0 bg-surface-container" alt="{{ $namaDest }}">
                                    <div class="min-w-0">
                                        @if ($publicShowUrl)
                                            <a href="{{ $publicShowUrl }}" target="_blank" class="font-semibold text-on-surface hover:text-primary truncate block">
                                                {{ $namaDest }}
                                            </a>
                                        @else
                                            <div class="font-semibold text-on-surface truncate">{{ $namaDest }}</div>
                                        @endif
                                        <div class="text-xs text-on-surface-variant truncate max-w-[240px]">{{ \Illuminate\Support\Str::limit($alamatDest, 45) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-on-surface whitespace-nowrap">{{ $katDest }}</td>
                            <td class="py-3.5 px-4 text-on-surface-variant whitespace-nowrap">{{ $pengelolaDest }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="font-semibold text-on-surface">★ {{ number_format((float) $ratingDest, 1) }}</span>
                                <span class="text-xs text-on-surface-variant">({{ $ulasanDest }})</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container text-on-surface">
                                    {{ ucfirst($statusDest) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($publikasiUrl)
                                    <form method="POST" action="{{ $publikasiUrl }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold transition {{ $isPub ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
                                            {{ $isPub ? 'Tayang' : 'Tidak tayang' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isPub ? 'bg-emerald-100 text-emerald-700' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $isPub ? 'Tayang' : 'Tidak tayang' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if ($editUrl)
                                        <a href="{{ $editUrl }}"
                                           class="px-3 py-1.5 rounded-lg border border-outline-variant hover:bg-surface-container text-xs font-semibold text-on-surface transition">
                                            Ubah
                                        </a>
                                    @endif

                                    @if ($destroyUrl)
                                        <form method="POST" action="{{ $destroyUrl }}"
                                              onsubmit="return confirm('Hapus destinasi {{ addslashes($namaDest) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold text-error hover:bg-error-container/50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-on-surface-variant">
                                Belum ada data destinasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (method_exists($items, 'links'))
        <div>{{ $items->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
