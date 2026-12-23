@extends('layouts.dashboard')

@section('title', 'Detail Event Mitra - Panel Admin')

@section('content')
@php
    use Illuminate\Support\Str;

    $approveMethods = optional(\Illuminate\Support\Facades\Route::getRoutes()->getByName('admin.event.approve'))->methods() ?? ['POST'];
    $approveSpoof   = in_array('PATCH', $approveMethods) ? 'PATCH' : (in_array('PUT', $approveMethods) ? 'PUT' : null);

    $rejectMethods  = optional(\Illuminate\Support\Facades\Route::getRoutes()->getByName('admin.event.reject'))->methods() ?? ['POST'];
    $rejectSpoof    = in_array('PATCH', $rejectMethods) ? 'PATCH' : (in_array('PUT', $rejectMethods) ? 'PUT' : null);

    $resolveImg = function ($path) {
        if (empty($path) || !is_string($path)) return null;
        $clean = trim($path);
        if ($clean === '') return null;
        if (Str::startsWith($clean, ['http://', 'https://'])) return $clean;
        return asset('storage/' . ltrim($clean, '/'));
    };

    $rawPhotos = is_array($event->photos)
        ? $event->photos
        : (is_string($event->photos) ? (json_decode($event->photos, true) ?: []) : []);

    $allGalleryUrls = collect();
    if ($coverUrl = $resolveImg($event->cover_path)) {
        $allGalleryUrls->push($coverUrl);
    }
    foreach ($rawPhotos as $p) {
        if ($u = $resolveImg($p)) {
            $allGalleryUrls->push($u);
        }
    }
    $allGalleryUrls = $allGalleryUrls->unique()->values();

    $status = $event->verification_status;
    $badgeClass = match($status) {
        'approved'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
        'rejected'  => 'bg-red-50 text-red-700 border-red-200',
        default     => 'bg-gray-100 text-gray-700 border-gray-200',
    };
    $label = match($status) {
        'approved'  => 'Disetujui',
        'pending'   => 'Menunggu Review',
        'rejected'  => 'Ditolak',
        default     => ucfirst($status ?? '-'),
    };
@endphp

@if(is_numeric($event->latitude) && is_numeric($event->longitude))
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endif

<div class="max-w-6xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.event.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#7a1c1c] transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Daftar Event</span>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 mt-1.5">{{ $event->title }}</h1>
            <p class="text-xs text-gray-500 mt-1">
                Diajukan oleh:
                <span class="font-bold text-gray-800">
                    {{ $event->mitra->name ?? $event->mitra->nama ?? 'Mitra' }}
                </span>
            </p>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold border self-start sm:self-center {{ $badgeClass }}">
            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
            {{ $label }}
        </span>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-red-600 text-[20px]">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- Kolom Kiri: Galeri Foto & Detail Event --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Sampul Utama & Galeri Multi-Foto Mitra --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                @if($allGalleryUrls->count() > 0)
                    <div class="relative w-full h-72 sm:h-80 bg-gray-100 group">
                        <img id="admin-preview-main-img"
                             src="{{ $allGalleryUrls->first() }}"
                             alt="{{ $event->title }}"
                             class="w-full h-full object-cover">

                        <button type="button"
                                onclick="window.openAdminLightbox(window.adminCurrentImgIdx || 0)"
                                class="absolute bottom-3 right-3 px-3 py-1.5 rounded-lg bg-black/70 hover:bg-black/85 text-white text-xs font-bold inline-flex items-center gap-1.5 backdrop-blur-xs transition cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">fullscreen</span>
                            <span>Lihat Ukuran Penuh ({{ $allGalleryUrls->count() }} Foto)</span>
                        </button>
                    </div>

                    @if($allGalleryUrls->count() > 1)
                        <div class="p-4 bg-gray-50/80 border-t border-gray-100">
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2.5">
                                Semua Foto yang Diunggah Mitra ({{ $allGalleryUrls->count() }})
                            </p>
                            <div class="grid grid-cols-4 sm:grid-cols-6 gap-2.5">
                                @foreach($allGalleryUrls as $idx => $imgUrl)
                                    <button type="button"
                                            onclick="window.setAdminPreviewPhoto({{ $idx }})"
                                            data-admin-thumb="{{ $idx }}"
                                            class="admin-thumb-item relative aspect-[4/3] rounded-xl overflow-hidden border-2 transition cursor-pointer {{ $idx === 0 ? 'border-[#7a1c1c] ring-2 ring-[#7a1c1c]/20' : 'border-transparent opacity-75 hover:opacity-100' }}">
                                        <img src="{{ $imgUrl }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                                        @if($idx === 0)
                                            <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-black/70 text-white text-[9px] font-bold">Sampul</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @else
                    <div class="w-full h-64 bg-gray-50 flex flex-col items-center justify-center text-gray-400 gap-1">
                        <span class="material-symbols-outlined text-[32px]">image_not_supported</span>
                        <span class="text-xs font-semibold">Mitra belum mengunggah foto sampul</span>
                    </div>
                @endif
            </div>

            {{-- Informasi Event --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                <h2 class="text-base font-extrabold text-gray-900 pb-3 border-b border-gray-100">Informasi Event</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-3.5 rounded-xl bg-gray-50/80">
                        <p class="text-xs text-gray-500">Tanggal Mulai</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') : '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-gray-50/80">
                        <p class="text-xs text-gray-500">Tanggal Selesai</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->translatedFormat('d M Y') : '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-gray-50/80">
                        <p class="text-xs text-gray-500">Lokasi / Venue</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $event->location ?? $event->venue_name ?? '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-gray-50/80">
                        <p class="text-xs text-gray-500">Kuota Tiket / Voucher</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $event->quota ?? '-' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-gray-50/80">
                        <p class="text-xs text-gray-500">Harga / Nilai Subsidi</p>
                        <p class="font-bold text-gray-900 mt-0.5">
                            {{ $event->price !== null ? ($event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis') : '-' }}
                        </p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-gray-50/80">
                        <p class="text-xs text-gray-500">Jam Operasional</p>
                        <p class="font-bold text-gray-900 mt-0.5">
                            @if($event->daily_start_time || $event->daily_end_time)
                                {{ substr((string) $event->daily_start_time, 0, 5) ?: '-' }} - {{ substr((string) $event->daily_end_time, 0, 5) ?: '-' }} WIB
                            @else
                                Menyesuaikan
                            @endif
                        </p>
                    </div>
                </div>

                @if($event->description)
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi Acara</p>
                        <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                            {{ $event->description }}
                        </div>
                    </div>
                @endif

                {{-- Verifikasi Titik Koordinat Peta --}}
                @if(is_numeric($event->latitude) && is_numeric($event->longitude))
                    <div class="pt-4 border-t border-gray-100 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Titik Koordinat Lokasi</p>
                            <span class="text-xs font-mono text-gray-600">{{ $event->latitude }}, {{ $event->longitude }}</span>
                        </div>
                        <div id="admin-venue-map" class="w-full h-52 rounded-xl overflow-hidden border border-gray-200 z-0"></div>
                    </div>
                @endif

                @if($event->verification_status === 'rejected' && $event->rejection_reason)
                    <div class="pt-4 border-t border-gray-100">
                        <div class="p-4 rounded-xl bg-red-50 border border-red-200">
                            <p class="text-xs font-extrabold text-red-800 mb-1">Alasan Ditolak</p>
                            <p class="text-sm text-red-700">{{ $event->rejection_reason }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Aksi & Info Mitra --}}
        <div class="space-y-6">

            {{-- Tombol Aksi --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-3">
                <h2 class="text-base font-extrabold text-gray-900 mb-2">Aksi Verifikasi</h2>

                @if($event->verification_status === 'pending')
                    <form action="{{ route('admin.event.approve', $event) }}" method="POST"
                          onsubmit="return confirm('Setujui dan publikasikan event ini ke halaman wisatawan?')">
                        @csrf
                        @if($approveSpoof)
                            @method($approveSpoof)
                        @endif
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            <span>Setujui &amp; Publikasikan</span>
                        </button>
                    </form>

                    <form action="{{ route('admin.event.reject', $event) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menolak pengajuan event ini?')"
                          class="pt-2 border-t border-gray-100 space-y-2.5">
                        @csrf
                        @if($rejectSpoof)
                            @method($rejectSpoof)
                        @endif
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Alasan penolakan (opsional)</label>
                            <textarea name="rejection_reason" rows="2"
                                      class="w-full px-3 py-2 rounded-xl bg-gray-50 border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                                      placeholder="Tuliskan alasan penolakan..."></textarea>
                        </div>
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            <span>Tolak Event</span>
                        </button>
                    </form>
                @elseif($event->verification_status === 'approved')
                    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold text-center">
                        Event ini sudah disetujui dan tayang.
                    </div>
                @elseif($event->verification_status === 'rejected')
                    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold text-center">
                        Event ini telah ditolak.
                    </div>
                @endif

                <form action="{{ route('admin.event.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus event ini secara permanen?')"
                      class="pt-2 border-t border-gray-100">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                        <span>Hapus Event Permanen</span>
                    </button>
                </form>
            </div>

            {{-- Info Mitra --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-base font-extrabold text-gray-900 mb-3">Informasi Mitra</h2>

                @if($event->mitra)
                    <div class="space-y-2.5 text-sm">
                        <div>
                            <p class="text-xs text-gray-500">Nama Mitra</p>
                            <p class="font-bold text-gray-900">{{ $event->mitra->name ?? $event->mitra->nama ?? '-' }}</p>
                        </div>
                        @if($event->mitra->email ?? false)
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="font-medium text-gray-800">{{ $event->mitra->email }}</p>
                            </div>
                        @endif
                        @if($event->mitra->phone ?? $event->mitra->no_hp ?? false)
                            <div>
                                <p class="text-xs text-gray-500">Telepon</p>
                                <p class="font-medium text-gray-800">{{ $event->mitra->phone ?? $event->mitra->no_hp }}</p>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-xs text-gray-500">Data mitra tidak ditemukan.</p>
                @endif
            </div>

            {{-- Meta --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-xs space-y-2.5">
                <h2 class="text-base font-extrabold text-gray-900 mb-2">Metadata Sistem</h2>
                <div>
                    <p class="text-gray-500">ID Event</p>
                    <p class="font-bold text-gray-800">#{{ $event->id }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Slug</p>
                    <p class="font-medium text-gray-800 break-all">{{ $event->slug ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Diajukan pada</p>
                    <p class="font-medium text-gray-800">{{ $event->created_at?->format('d M Y H:i') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Terakhir diubah</p>
                    <p class="font-medium text-gray-800">{{ $event->updated_at?->format('d M Y H:i') ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Lightbox Fullscreen Foto Mitra --}}
@if($allGalleryUrls->count() > 0)
<div id="admin-lightbox-modal" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-xs flex flex-col justify-between p-4 sm:p-6">
    <div class="flex items-center justify-between text-white">
        <span id="admin-lb-counter" class="text-xs font-bold px-3 py-1 rounded-full bg-white/15">1 / {{ $allGalleryUrls->count() }}</span>
        <button type="button" onclick="window.closeAdminLightbox()" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 flex items-center justify-center cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
    </div>
    <div class="flex-1 flex items-center justify-center my-4 min-h-0 relative">
        @if($allGalleryUrls->count() > 1)
            <button type="button" onclick="window.openAdminLightbox((window.adminCurrentImgIdx || 0) - 1)" class="absolute left-2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center cursor-pointer">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
        @endif
        <img id="admin-lb-img" src="{{ $allGalleryUrls->first() }}" alt="{{ $event->title }}" class="max-h-[78vh] max-w-full rounded-xl object-contain">
        @if($allGalleryUrls->count() > 1)
            <button type="button" onclick="window.openAdminLightbox((window.adminCurrentImgIdx || 0) + 1)" class="absolute right-2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center cursor-pointer">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        @endif
    </div>
</div>
@endif

@if(is_numeric($event->latitude) && is_numeric($event->longitude))
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
    const galleryUrls = @json($allGalleryUrls->values());
    window.adminCurrentImgIdx = 0;

    window.setAdminPreviewPhoto = (idx) => {
        if (!galleryUrls.length) return;
        const safe = ((idx % galleryUrls.length) + galleryUrls.length) % galleryUrls.length;
        window.adminCurrentImgIdx = safe;
        const mainImg = document.getElementById('admin-preview-main-img');
        if (mainImg) mainImg.src = galleryUrls[safe];

        document.querySelectorAll('.admin-thumb-item').forEach((btn, i) => {
            btn.className = i === safe
                ? 'admin-thumb-item relative aspect-[4/3] rounded-xl overflow-hidden border-2 transition cursor-pointer border-[#7a1c1c] ring-2 ring-[#7a1c1c]/20'
                : 'admin-thumb-item relative aspect-[4/3] rounded-xl overflow-hidden border-2 transition cursor-pointer border-transparent opacity-75 hover:opacity-100';
        });
    };

    window.openAdminLightbox = (idx) => {
        const modal = document.getElementById('admin-lightbox-modal');
        if (!modal || !galleryUrls.length) return;
        const safe = ((idx % galleryUrls.length) + galleryUrls.length) % galleryUrls.length;
        window.adminCurrentImgIdx = safe;
        document.getElementById('admin-lb-img').src = galleryUrls[safe];
        document.getElementById('admin-lb-counter').textContent = `${safe + 1} / ${galleryUrls.length}`;
        modal.classList.remove('hidden');
    };

    window.closeAdminLightbox = () => {
        const modal = document.getElementById('admin-lightbox-modal');
        if (modal) modal.classList.add('hidden');
    };

    @if(is_numeric($event->latitude) && is_numeric($event->longitude))
    const lat = {{ (float) $event->latitude }};
    const lng = {{ (float) $event->longitude }};
    const adminMap = L.map('admin-venue-map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(adminMap);
    L.marker([lat, lng]).addTo(adminMap).bindPopup(@json($event->title)).openPopup();
    @endif
});
</script>
@endsection
