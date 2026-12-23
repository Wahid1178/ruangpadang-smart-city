@extends('layouts.dashboard')

@section('title', 'Verifikasi Mitra')

@section('content')
<div class="flex flex-col w-full gap-6 px-6 py-4">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <nav class="flex items-center gap-2 text-sm text-on-surface-variant mb-1">
            <span>Admin</span>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-primary font-semibold">Verifikasi Mitra</span>
        </nav>
        <h1 class="text-2xl font-bold text-on-surface">Pusat Verifikasi & Kurasi Mitra</h1>
        <p class="text-sm text-on-surface-variant mt-1">Setujui, tolak, atau minta revisi pengajuan mitra.</p>
    </div>

    <a href="{{ route('admin.mitra.verifikasi.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary font-medium hover:opacity-90 transition">
        <span class="material-symbols-outlined text-[20px]">add</span>
        Tambah Mitra
    </a>
</div>
    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Menunggu</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Disetujui</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['approved'] }}</p>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Ditolak</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['rejected'] }}</p>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Total</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['all'] }}</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2">
        @foreach([
            'pending'  => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'all'      => 'Semua',
        ] as $key => $label)
            <a href="{{ route('admin.mitra.verifikasi.index', ['status' => $key]) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition
               {{ $status === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                {{ $label }}
                <span class="ml-1 opacity-80">({{ $stats[$key] ?? 0 }})</span>
            </a>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex flex-wrap gap-3 items-center bg-surface-container-lowest p-4 rounded-xl shadow-sm">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha / pemilik..."
               class="flex-1 min-w-[180px] px-4 py-2 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        <select name="kecamatan" class="px-3 py-2 rounded-lg bg-surface-container-low border-0">
            <option value="">Semua Kecamatan</option>
            @foreach($kecamatans as $kec)
                <option value="{{ $kec }}" @selected($kecamatan === $kec)>{{ $kec }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-medium">Filter</button>
    </form>

    {{-- List (Card Layout) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($mitras as $m)
            @php
                $docCount = $m->documents?->count() ?? 0;
                $badge = match($m->verification_status ?? 'pending') {
                    'approved' => ['bg-green-100 text-green-800', 'Disetujui'],
                    'rejected' => ['bg-red-100 text-red-800', 'Ditolak'],
                    default    => ['bg-amber-100 text-amber-800', 'Menunggu'],
                };

                // Ambil logo / foto jika ada, kalau tidak pakai placeholder
                $logo = $m->logo_path
                    ? asset('storage/' . $m->logo_path)
                    : ($m->photo_path ? asset('storage/' . $m->photo_path) : null);
            @endphp

            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-low overflow-hidden hover:shadow-md transition">

                {{-- Gambar / Logo --}}
                <div class="h-40 bg-surface-container flex items-center justify-center relative">
                    @if($logo)
                        <img src="{{ $logo }}" alt="{{ $m->business_name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-4xl text-primary">storefront</span>
                        </div>
                    @endif

                    {{-- Badge Status --}}
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold {{ $badge[0] }}">
                        {{ $badge[1] }}
                    </span>
                </div>

                {{-- Informasi Singkat --}}
                <div class="p-4 space-y-3">
                    <div>
                        <h3 class="font-bold text-lg leading-tight">{{ $m->business_name }}</h3>
                        <p class="text-sm text-on-surface-variant">{{ $m->owner_name }}</p>
                    </div>

                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="px-2 py-1 rounded-md bg-surface-container-low">
                            {{ $m->kecamatan ?? 'Wilayah tidak diketahui' }}
                        </span>
                        <span class="px-2 py-1 rounded-md bg-surface-container-low">
                            {{ $docCount }} dokumen
                        </span>
                        @if($m->is_halal_certified)
                            <span class="px-2 py-1 rounded-md bg-green-100 text-green-800 font-medium">
                                ✓ Halal
                            </span>
                        @endif
                    </div>

                    @if($m->verification_status === 'approved' && $m->verified_at)
                        <p class="text-xs text-green-700">
                            Disetujui: {{ $m->verified_at->format('d M Y') }}
                        </p>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.mitra.verifikasi.show', $m) }}"
                           class="flex-1 text-center px-3 py-2 rounded-lg bg-surface-container text-sm font-medium hover:bg-surface-container-high">
                            Detail
                        </a>

                        @if(($m->verification_status ?? 'pending') !== 'approved')
                            <form method="POST" action="{{ route('admin.mitra.verifikasi.approve', $m) }}" class="flex-1">
                                @csrf
                                <button type="submit"
                                        class="w-full px-3 py-2 rounded-lg bg-primary text-on-primary text-sm font-bold"
                                        onclick="return confirm('Setujui mitra ini?')">
                                    Setujui
                                </button>
                            </form>
                        @else
                            <span class="flex-1 text-center px-3 py-2 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
                                Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-5xl opacity-40">storefront</span>
                <p class="mt-3">Tidak ada data mitra.</p>
            </div>
        @endforelse
    </div>

    @if($mitras->hasPages())
        <div class="mt-2">
            {{ $mitras->links() }}
        </div>
    @endif
</div>
@endsection
