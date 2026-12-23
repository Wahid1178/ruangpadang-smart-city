@extends('layouts.dashboard')

@section('title', 'Event Saya - Portal Mitra')

@section('content')
<div class="w-full bg-surface min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Header & Tombol Ajukan Event -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container/60">
            <div>
                <span class="font-label-caps text-label-caps text-primary uppercase tracking-wider font-bold">
                    Portal Mitra Event RuangPadang
                </span>
                <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-0.5">
                    Manajemen Event &amp; Penjualan Tiket
                </h1>
                <p class="font-body-sm text-on-surface-variant mt-0.5">
                    Kelola pengajuan agenda wisata &amp; budaya, pantau kuota terjual, serta rincian pemesanan tiket pengunjung.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('mitra.dashboard') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container text-on-surface text-xs font-bold hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[17px]">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('mitra.event.create') }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-xs font-bold shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[17px]">add_circle</span>
                    <span>Ajukan Event Baru</span>
                </a>
            </div>
        </div>

        <!-- Flash Message -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-red-600 text-[20px]">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Kartu Statistik Event & Penjualan Tiket -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-on-surface-variant">Total Event</p>
                    <span class="material-symbols-outlined text-primary text-[20px]">festival</span>
                </div>
                <p class="text-2xl font-extrabold text-on-surface mt-1.5">{{ $stats['total'] ?? 0 }}</p>
                <p class="text-[11px] text-on-surface-variant mt-0.5">{{ $stats['approved'] ?? 0 }} tayang</p>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-on-surface-variant">Disetujui / Tayang</p>
                    <span class="material-symbols-outlined text-emerald-600 text-[20px]">verified</span>
                </div>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1.5">{{ $stats['approved'] ?? 0 }}</p>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Aktif dijual</p>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-on-surface-variant">Menunggu / Revisi</p>
                    <span class="material-symbols-outlined text-amber-600 text-[20px]">pending_actions</span>
                </div>
                <p class="text-2xl font-extrabold text-amber-600 mt-1.5">
                    {{ ($stats['pending'] ?? 0) + ($stats['rejected'] ?? 0) }}
                </p>
                <p class="text-[11px] text-on-surface-variant mt-0.5">
                    {{ $stats['pending'] ?? 0 }} pending • {{ $stats['rejected'] ?? 0 }} ditolak
                </p>
            </div>

            <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-on-surface-variant">Total Tiket Terjual</p>
                    <span class="material-symbols-outlined text-secondary text-[20px]">confirmation_number</span>
                </div>
                <p class="text-2xl font-extrabold text-primary mt-1.5">
                    {{ number_format($stats['tickets_sold'] ?? 0) }}
                </p>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Lembar e-tiket lunas</p>
            </div>

            <div class="col-span-2 lg:col-span-1 bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-surface-container/60">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-on-surface-variant">Total Pendapatan</p>
                    <span class="material-symbols-outlined text-emerald-600 text-[20px]">payments</span>
                </div>
                <p class="text-xl font-extrabold text-on-surface mt-1.5">
                    Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Dari seluruh event</p>
            </div>
        </div>

        <!-- Bar Filter Status & Pencarian -->
        @php
            $currentStatus = $status ?? 'all';
            $filterTabs = [
                'all'      => 'Semua (' . ($stats['total'] ?? 0) . ')',
                'approved' => 'Disetujui (' . ($stats['approved'] ?? 0) . ')',
                'pending'  => 'Menunggu (' . ($stats['pending'] ?? 0) . ')',
                'rejected' => 'Ditolak (' . ($stats['rejected'] ?? 0) . ')',
            ];
        @endphp
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @foreach($filterTabs as $tabKey => $tabLabel)
                    <a href="{{ route('mitra.event.index', ['status' => $tabKey, 'q' => $search ?? '']) }}"
                       class="px-4 py-2 rounded-full text-xs font-bold transition-colors {{ $currentStatus === $tabKey ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('mitra.event.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $currentStatus }}">
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-2 text-on-surface-variant text-[17px]">search</span>
                    <input type="text"
                           name="q"
                           value="{{ $search ?? '' }}"
                           placeholder="Cari judul atau lokasi event..."
                           class="h-9 pl-9 pr-3 rounded-xl bg-surface-container-lowest border border-surface-container-highest text-xs text-on-surface focus:outline-none focus:ring-2 focus:ring-primary w-56 sm:w-64">
                </div>
                @if(!empty($search))
                    <a href="{{ route('mitra.event.index', ['status' => $currentStatus]) }}"
                       class="px-3 py-2 rounded-xl bg-surface-container text-xs font-semibold text-on-surface-variant hover:text-on-surface">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Event Mitra -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container/60">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-container bg-surface-container-low text-xs font-bold text-on-surface-variant uppercase tracking-wider">
                            <th class="py-4 px-5">Event &amp; Lokasi</th>
                            <th class="py-4 px-4">Jadwal</th>
                            <th class="py-4 px-4">Harga &amp; Penjualan Tiket</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container text-sm">
                        @forelse($events as $item)
                        @php
                            $photosList = is_array($item->photos) && count($item->photos) > 0
                                ? $item->photos
                                : ($item->cover_path ? [$item->cover_path] : []);
                            $thumbPath  = $item->cover_path ?: ($photosList[0] ?? null);
                            $tierCount  = is_array($item->ticket_types) ? count($item->ticket_types) : 0;

                            if ($item->verification_status === 'approved') {
                                $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                $badgeIcon  = 'verified';
                                $badgeText  = 'Disetujui';
                            } elseif ($item->verification_status === 'rejected') {
                                $badgeClass = 'bg-red-50 text-red-700 border-red-200';
                                $badgeIcon  = 'cancel';
                                $badgeText  = 'Ditolak';
                            } else {
                                $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                $badgeIcon  = 'schedule';
                                $badgeText  = 'Menunggu';
                            }

                            $soldCount  = (int) ($item->sold_count ?? 0);
                            $totalQuota = $item->total_quota;
                            $pctSold    = ($totalQuota && $totalQuota > 0) ? min(100, round(($soldCount / $totalQuota) * 100)) : 0;
                        @endphp
                        <tr class="hover:bg-surface-container-low/60 transition-colors">
                            <!-- Kolom 1: Info Event -->
                            <td class="py-4 px-5">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-surface-container shrink-0 flex items-center justify-center border border-surface-container-highest">
                                        @if($thumbPath)
                                            <img src="{{ asset('storage/' . $thumbPath) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="material-symbols-outlined text-on-surface-variant text-[22px]">image</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('mitra.event.show', $item) }}"
                                           class="font-bold text-on-surface hover:text-primary transition-colors line-clamp-1">
                                            {{ $item->title }}
                                        </a>
                                        <p class="text-xs text-on-surface-variant flex items-center gap-1 mt-0.5 truncate max-w-xs">
                                            <span class="material-symbols-outlined text-[14px] text-primary">pin_drop</span>
                                            <span>{{ $item->location ?? '-' }}</span>
                                        </p>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                            @if(!empty($item->category))
                                                <span class="text-[10px] font-semibold bg-surface-container px-2 py-0.5 rounded text-on-surface-variant">
                                                    {{ $item->category }}
                                                </span>
                                            @endif
                                            @if($tierCount > 1)
                                                <span class="text-[10px] font-bold text-secondary bg-secondary/10 px-2 py-0.5 rounded">
                                                    {{ $tierCount }} Jenis Tiket
                                                </span>
                                            @endif
                                            @if(count($photosList) > 0)
                                                <span class="text-[10px] font-bold text-primary bg-primary/10 px-2 py-0.5 rounded">
                                                    {{ count($photosList) }} Foto Galeri
                                                </span>
                                            @endif
                                        </div>
                                        @if($item->verification_status === 'rejected' && $item->rejection_reason)
                                            <p class="text-[11px] text-red-600 mt-1.5 bg-red-50 px-2 py-1 rounded border border-red-100">
                                                <strong>Catatan Admin:</strong> {{ $item->rejection_reason }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Kolom 2: Jadwal -->
                            <td class="py-4 px-4 whitespace-nowrap text-xs">
                                <p class="font-bold text-on-surface">
                                    {{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->translatedFormat('d M Y') : '-' }}
                                </p>
                                @if($item->end_date && $item->end_date != $item->start_date)
                                    <p class="text-on-surface-variant mt-0.5">
                                        s/d {{ \Carbon\Carbon::parse($item->end_date)->translatedFormat('d M Y') }}
                                    </p>
                                @endif
                            </td>

                            <!-- Kolom 3: Tiket Terjual, Kuota & Pendapatan -->
                            <td class="py-4 px-4 min-w-[210px] text-xs">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="font-extrabold text-on-surface">
                                        @if(($item->price ?? 0) > 0)
                                            {{ $tierCount > 1 ? 'Mulai ' : '' }}Rp {{ number_format($item->price, 0, ',', '.') }}
                                        @else
                                            Gratis
                                        @endif
                                    </span>
                                    <span class="font-bold text-primary">
                                        Terjual: {{ number_format($soldCount) }}{{ !is_null($totalQuota) ? ' / ' . number_format($totalQuota) : ' tiket' }}
                                    </span>
                                </div>

                                @if(!is_null($totalQuota) && $totalQuota > 0)
                                    <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                                        <div class="h-full rounded-full {{ $pctSold >= 90 ? 'bg-red-500' : 'bg-emerald-600' }}"
                                             style="width: {{ $pctSold }}%"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-on-surface-variant mt-1">
                                        <span>Sisa: <strong>{{ number_format($item->remaining_quota ?? 0) }}</strong></span>
                                        <span>{{ $pctSold }}% terisi</span>
                                    </div>
                                @else
                                    <p class="text-[11px] text-on-surface-variant">Kuota tidak dibatasi</p>
                                @endif

                                @if(($item->event_revenue ?? 0) > 0)
                                    <p class="text-[11px] font-bold text-emerald-700 mt-1">
                                        Pendapatan: Rp {{ number_format($item->event_revenue, 0, ',', '.') }}
                                    </p>
                                @endif
                            </td>

                            <!-- Kolom 4: Status -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                    <span class="material-symbols-outlined text-[14px]">{{ $badgeIcon }}</span>
                                    <span>{{ $badgeText }}</span>
                                </span>
                            </td>

                            <!-- Kolom 5: Aksi -->
                            <td class="py-4 px-5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('mitra.event.show', $item) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary/10 hover:bg-primary hover:text-on-primary text-primary text-xs font-bold transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">confirmation_number</span>
                                        <span>Detail Tiket</span>
                                    </a>

                                    <a href="{{ route('mitra.event.edit', $item) }}"
                                       title="Edit Event"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">edit</span>
                                        <span>Edit</span>
                                    </a>

                                    @if(in_array($item->verification_status, ['pending', 'rejected']))
                                        <form action="{{ route('mitra.event.destroy', $item) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus pengajuan event ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Event"
                                                    class="inline-flex items-center p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition-colors cursor-pointer">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                            </button>
                                        </form>
                                    @elseif(!empty($item->public_slug))
                                        <a href="{{ route('event.show', $item->public_slug) }}"
                                           target="_blank"
                                           title="Lihat Halaman Publik"
                                           class="inline-flex items-center p-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-14 text-center text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-[40px] text-outline mb-2">event_busy</span>
                                <p class="font-semibold text-on-surface">Belum ada event yang ditemukan</p>
                                <p class="text-xs mt-1">Klik tombol "Ajukan Event Baru" untuk membuat agenda event pertama Anda.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($events->hasPages())
                <div class="p-4 border-t border-surface-container">
                    {{ $events->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
