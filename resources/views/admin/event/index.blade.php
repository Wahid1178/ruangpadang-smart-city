@extends('layouts.dashboard')

@section('title', 'Event & E-Tiket - Panel Admin')

@section('content')
@php
    $approveMethods = optional(\Illuminate\Support\Facades\Route::getRoutes()->getByName('admin.event.approve'))->methods() ?? ['POST'];
    $approveSpoof   = in_array('PATCH', $approveMethods) ? 'PATCH' : (in_array('PUT', $approveMethods) ? 'PUT' : null);

    $rejectMethods  = optional(\Illuminate\Support\Facades\Route::getRoutes()->getByName('admin.event.reject'))->methods() ?? ['POST'];
    $rejectSpoof    = in_array('PATCH', $rejectMethods) ? 'PATCH' : (in_array('PUT', $rejectMethods) ? 'PUT' : null);

    $currentStatus = $status ?? 'all';
    $searchQuery   = request('q');
@endphp

<div class="w-full space-y-6">

    <!-- Top Bar: Pencarian & Tambah Agenda -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.event.index') }}" class="flex-1 max-w-xl">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3.5 top-2.5 text-gray-400 text-[20px]">search</span>
                <input type="text"
                       name="q"
                       value="{{ $searchQuery }}"
                       placeholder="Cari judul event, lokasi, atau nama mitra..."
                       class="w-full h-11 pl-11 pr-10 rounded-xl bg-white border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#7a1c1c]" />
                @if($searchQuery)
                    <a href="{{ route('admin.event.index', ['status' => $currentStatus]) }}"
                       title="Hapus pencarian"
                       class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-700">
                        <span class="material-symbols-outlined text-[19px]">close</span>
                    </a>
                @endif
            </div>
        </form>

        <div class="flex items-center gap-3">
            @if(Route::has('admin.event.create'))
            <a href="{{ route('admin.event.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#7a1c1c] hover:bg-[#5e1414] text-white text-sm font-bold shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span>Buat Agenda</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Filter Tabs (Mempertahankan Kata Kunci Pencarian) -->
    <div class="flex flex-wrap items-center gap-2">
        @php
            $tabs = [
                'all'      => 'Semua',
                'pending'  => 'Menunggu',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
            ];
        @endphp

        @foreach($tabs as $key => $label)
        <a href="{{ route('admin.event.index', array_filter(['status' => $key, 'q' => $searchQuery])) }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-colors {{ $currentStatus === $key ? 'bg-[#7a1c1c] text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            {{ $label }}
        </a>
        @endforeach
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

    <!-- Statistik Ringkas (Klik untuk Filter Cepat) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.event.index', array_filter(['status' => 'all', 'q' => $searchQuery])) }}"
           class="bg-white p-5 rounded-2xl border {{ $currentStatus === 'all' ? 'border-[#7a1c1c]/40 ring-1 ring-[#7a1c1c]/20' : 'border-gray-100' }} shadow-sm hover:border-gray-300 transition">
            <p class="text-xs font-semibold text-gray-500">Total Event</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $stats['total'] ?? 0 }}</p>
        </a>
        <a href="{{ route('admin.event.index', array_filter(['status' => 'approved', 'q' => $searchQuery])) }}"
           class="bg-white p-5 rounded-2xl border {{ $currentStatus === 'approved' ? 'border-emerald-400 ring-1 ring-emerald-200' : 'border-gray-100' }} shadow-sm hover:border-emerald-200 transition">
            <p class="text-xs font-semibold text-gray-500">Disetujui</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved'] ?? 0 }}</p>
        </a>
        <a href="{{ route('admin.event.index', array_filter(['status' => 'pending', 'q' => $searchQuery])) }}"
           class="bg-white p-5 rounded-2xl border {{ $currentStatus === 'pending' ? 'border-amber-400 ring-1 ring-amber-200' : 'border-gray-100' }} shadow-sm hover:border-amber-200 transition">
            <p class="text-xs font-semibold text-gray-500">Menunggu</p>
            <p class="text-2xl font-extrabold text-amber-500 mt-1">{{ $stats['pending'] ?? 0 }}</p>
        </a>
        <a href="{{ route('admin.event.index', array_filter(['status' => 'rejected', 'q' => $searchQuery])) }}"
           class="bg-white p-5 rounded-2xl border {{ $currentStatus === 'rejected' ? 'border-red-400 ring-1 ring-red-200' : 'border-gray-100' }} shadow-sm hover:border-red-200 transition">
            <p class="text-xs font-semibold text-gray-500">Ditolak</p>
            <p class="text-2xl font-extrabold text-red-600 mt-1">{{ $stats['rejected'] ?? 0 }}</p>
        </a>
    </div>

    <!-- Tabel Daftar Pengajuan Event -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/70 text-xs font-bold text-gray-600 uppercase tracking-wider">
                        <th class="py-4 px-5">Event &amp; Mitra</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-5 text-right">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($events as $item)
                    @php
                        $photosArr = is_array($item->photos)
                            ? $item->photos
                            : (is_string($item->photos) ? (json_decode($item->photos, true) ?: []) : []);
                        $thumbPath = $item->cover_path ?? ($photosArr[0] ?? null);
                        $totalPhotosCount = count(array_unique(array_filter(array_merge([$item->cover_path], $photosArr))));

                        if ($item->verification_status === 'approved') {
                            $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                            $badgeLabel = 'Disetujui';
                        } elseif ($item->verification_status === 'rejected') {
                            $badgeClass = 'bg-red-50 text-red-700 border-red-200';
                            $badgeLabel = 'Ditolak';
                        } else {
                            $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                            $badgeLabel = 'Menunggu';
                        }
                    @endphp
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <!-- Kolom Event -->
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3.5">
                                <div class="relative w-14 h-14 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shrink-0 flex items-center justify-center">
                                    @if($thumbPath)
                                        <img src="{{ asset('storage/' . ltrim($thumbPath, '/')) }}"
                                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                             alt="{{ $item->title }}"
                                             class="w-full h-full object-cover">
                                        <span style="display:none;" class="text-[10px] font-bold text-gray-400">No Img</span>
                                    @else
                                        <span class="text-[10px] font-bold text-gray-400">No Img</span>
                                    @endif

                                    @if($totalPhotosCount > 1)
                                        <span class="absolute bottom-0.5 right-0.5 px-1.5 py-0.2 rounded bg-black/75 text-white text-[9px] font-bold">
                                            +{{ $totalPhotosCount - 1 }}
                                        </span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.event.show', $item) }}"
                                       class="font-bold text-gray-900 hover:text-[#7a1c1c] transition-colors block truncate max-w-xs sm:max-w-md">
                                        {{ $item->title }}
                                    </a>
                                    <p class="text-xs text-gray-500 truncate max-w-xs sm:max-w-md mt-0.5">
                                        {{ $item->location ?? '-' }}
                                    </p>
                                    @if($item->mitra)
                                        <p class="text-[11px] text-gray-400 mt-0.5 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[13px]">storefront</span>
                                            <span>{{ $item->mitra->name ?? $item->mitra->nama ?? 'Mitra' }}</span>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Kolom Tanggal -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <p class="font-semibold text-gray-800 text-xs">
                                {{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->translatedFormat('d M Y') : '-' }}
                            </p>
                            @if($item->end_date && $item->end_date != $item->start_date)
                            <p class="text-[11px] text-gray-500">
                                s/d {{ \Carbon\Carbon::parse($item->end_date)->translatedFormat('d M Y') }}
                            </p>
                            @endif
                        </td>

                        <!-- Kolom Status -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                {{ $badgeLabel }}
                            </span>
                        </td>

                        <!-- Kolom Aksi Verifikasi -->
                        <td class="py-4 px-5 whitespace-nowrap text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('admin.event.show', $item) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold transition-colors">
                                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                                    <span>Tinjau</span>
                                </a>

                                @if($item->verification_status === 'pending')
                                    @if(Route::has('admin.event.approve'))
                                    <form action="{{ route('admin.event.approve', $item) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Setujui dan publikasikan event ini ke halaman wisatawan?')">
                                        @csrf
                                        @if($approveSpoof)
                                            @method($approveSpoof)
                                        @endif
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                            <span>Setujui</span>
                                        </button>
                                    </form>
                                    @endif

                                    @if(Route::has('admin.event.reject'))
                                    <button type="button"
                                            onclick="window.openRejectModal('{{ route('admin.event.reject', $item) }}', '{{ addslashes($item->title) }}')"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-sm transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[15px]">cancel</span>
                                        <span>Tolak</span>
                                    </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-gray-500 text-sm">
                            Belum ada pengajuan event pada kategori ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $events->withQueryString()->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Tolak Pengajuan Event -->
<div id="admin-reject-modal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-100 space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-gray-900">Tolak Pengajuan Event</h3>
                <p id="reject-modal-event-title" class="text-xs text-gray-500 mt-0.5 line-clamp-1"></p>
            </div>
            <button type="button" onclick="window.closeRejectModal()" class="text-gray-400 hover:text-gray-700 cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="admin-reject-form" method="POST" action="" class="space-y-4">
            @csrf
            @if($rejectSpoof)
                @method($rejectSpoof)
            @endif
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Alasan Penolakan (opsional)</label>
                <textarea name="rejection_reason" rows="3"
                          placeholder="Contoh: Poster kurang jelas atau lokasi venue belum lengkap..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="window.closeRejectModal()"
                        class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-sm cursor-pointer">
                    Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    window.openRejectModal = (actionUrl, title) => {
        const modal = document.getElementById('admin-reject-modal');
        const form  = document.getElementById('admin-reject-form');
        const label = document.getElementById('reject-modal-event-title');
        if (!modal || !form) return;
        form.action = actionUrl;
        if (label) label.textContent = title;
        modal.classList.remove('hidden');
    };
    window.closeRejectModal = () => {
        const modal = document.getElementById('admin-reject-modal');
        if (modal) modal.classList.add('hidden');
    };
</script>
@endsection
