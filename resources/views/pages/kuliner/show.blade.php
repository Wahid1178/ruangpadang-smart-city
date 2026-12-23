@extends('layouts.app')

@section('title', ($kuliner->business_name ?? 'Detail Kuliner') . ' - Kuliner Khas Minang')

@section('content')

@php
    $gambar = $kuliner->logo_path
        ? asset('storage/' . $kuliner->logo_path)
        : ($kuliner->photo_path
            ? asset('storage/' . $kuliner->photo_path)
            : asset('images/placeholder-kuliner.jpg'));

    $alamat = $kuliner->alamat ?? $kuliner->kecamatan ?? '-';
    $jamOperasional = ($kuliner->jam_buka && $kuliner->jam_tutup)
        ? $kuliner->jam_buka . ' - ' . $kuliner->jam_tutup
        : 'Belum diisi';
    $kontak = $kuliner->phone ?? $kuliner->no_hp ?? $kuliner->whatsapp ?? $kuliner->no_whatsapp ?? null;
    $waNumber = $kontak ? preg_replace('/[^0-9]/', '', $kontak) : null;
    // Pastikan format internasional (contoh: 628xxx)
    if ($waNumber && str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
@endphp

<!-- Breadcrumb & Header -->
<section class="w-full bg-surface-container-low/60 border-b border-surface-container">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6 pb-5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-4">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[16px]">home</span>
                <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('kuliner.index') }}">Kuliner Khas</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-surface font-bold truncate max-w-[220px]">{{ $kuliner->business_name }}</span>
        </nav>

        <!-- Badge -->
        <div class="flex flex-wrap items-center gap-2 mb-3">
            @if($kuliner->is_halal_certified ?? false)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-label-caps text-label-caps uppercase shadow-sm">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                Halal Terverifikasi
            </span>
            @endif
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary font-label-caps text-label-caps uppercase shadow-sm">
                <span class="material-symbols-outlined text-[14px]">storefront</span>
                Mitra Terverifikasi
            </span>
            @if($kuliner->kecamatan)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps uppercase">
                {{ $kuliner->kecamatan }}
            </span>
            @endif
        </div>

        <!-- Title & Actions -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="max-w-3xl">
                <h1 class="font-headline-xl text-headline-xl text-primary font-extrabold tracking-tight leading-tight">
                    {{ $kuliner->business_name }}
                </h1>
                @if($kuliner->owner_name)
                <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                    Pemilik: <span class="font-medium text-on-surface">{{ $kuliner->owner_name }}</span>
                </p>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg shadow-sm transition-all"
                        onclick="navigator.share ? navigator.share({title: '{{ $kuliner->business_name }}', url: window.location.href}) : navigator.clipboard.writeText(window.location.href)">
                    <span class="material-symbols-outlined text-[18px]">share</span>
                    <span>Bagikan</span>
                </button>
                <a href="#reservasi"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg shadow-md transition-all">
                    <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                    <span>Reservasi Meja</span>
                </a>
            </div>
        </div>

        <!-- Metadata Bar -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-5 p-4 bg-surface-container-lowest rounded-xl shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-primary">location_on</span>
                </div>
                <div class="min-w-0">
                    <p class="font-label-lg text-label-lg font-bold text-on-surface truncate">{{ $kuliner->kecamatan ?? 'Lokasi' }}</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $alamat }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-emerald-800">schedule</span>
                </div>
                <div>
                    <p class="font-label-lg text-label-lg font-bold text-on-surface">Jam Operasional</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $jamOperasional }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-amber-900">payments</span>
                </div>
                <div>
                    <p class="font-label-lg text-label-lg font-bold text-on-surface">
                        {{ $kuliner->rentang_harga ?? ($kuliner->harga_min ? 'Rp ' . number_format($kuliner->harga_min, 0, ',', '.') : '-') }}
                    </p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Estimasi Harga</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-on-surface-variant">call</span>
                </div>
                <div class="min-w-0">
                    <p class="font-label-lg text-label-lg font-bold text-on-surface truncate">Kontak</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $kontak ?? 'Belum diisi' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="w-full py-8">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT COLUMN -->
            <div class="lg:col-span-8 flex flex-col gap-6">

                <!-- Foto Utama -->
                <div class="rounded-2xl overflow-hidden shadow-sm bg-surface-container aspect-[16/10]">
                    <img src="{{ $gambar }}"
                         alt="{{ $kuliner->business_name }}"
                         class="w-full h-full object-cover">
                </div>

                <!-- Tentang -->
                <div class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm">
                    <div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        <span>Tentang Usaha</span>
                    </div>
                    <h2 class="font-headline-md text-headline-md text-primary font-bold mb-4">
                        {{ $kuliner->business_name }}
                    </h2>
                    <div class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        @if($kuliner->description ?? $kuliner->deskripsi ?? null)
                            {!! nl2br(e($kuliner->description ?? $kuliner->deskripsi)) !!}
                        @else
                            <p>Informasi detail mengenai {{ $kuliner->business_name }} belum tersedia. Silakan hubungi langsung atau lakukan reservasi melalui formulir di samping.</p>
                        @endif
                    </div>
                </div>

                <!-- Menu Andalan (jika ada) -->
                @if($kuliner->menu_andalan ?? null)
                <div class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm">
                    <div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
                        <span class="material-symbols-outlined text-[16px]">restaurant_menu</span>
                        <span>Menu Andalan</span>
                    </div>
                    <h2 class="font-headline-md text-headline-md text-primary font-bold mb-4">Sajian Unggulan</h2>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $menus = is_string($kuliner->menu_andalan)
                                ? array_filter(array_map('trim', explode(',', $kuliner->menu_andalan)))
                                : (is_array($kuliner->menu_andalan) ? $kuliner->menu_andalan : []);
                        @endphp
                        @foreach($menus as $menu)
                            <span class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface text-sm font-medium">
                                {{ $menu }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Lokasi -->
                <div class="bg-surface-container-lowest p-6 md:p-8 rounded-2xl shadow-sm">
                    <div class="flex items-center gap-2 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-2">
                        <span class="material-symbols-outlined text-[16px]">map</span>
                        <span>Lokasi</span>
                    </div>
                    <h2 class="font-headline-md text-headline-md text-primary font-bold mb-4">Alamat & Rute</h2>

                    <div class="p-4 rounded-xl bg-surface-container-low flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined">restaurant</span>
                            </div>
                            <div>
                                <p class="font-label-lg text-label-lg font-bold text-on-surface">{{ $kuliner->business_name }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $alamat }}</p>
                            </div>
                        </div>
                        @if($kuliner->maps_url ?? $kuliner->google_maps ?? null)
                        <a href="{{ $kuliner->maps_url ?? $kuliner->google_maps }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold hover:opacity-90 transition shrink-0">
                            <span class="material-symbols-outlined text-[18px]">directions</span>
                            Buka di Google Maps
                        </a>
                        @else
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($alamat . ' ' . ($kuliner->kecamatan ?? '') . ' Padang') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold hover:opacity-90 transition shrink-0">
                            <span class="material-symbols-outlined text-[18px]">directions</span>
                            Cari di Google Maps
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Reservasi -->
            <div class="lg:col-span-4 flex flex-col gap-6 lg:sticky lg:top-24">
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-md border-t-4 border-primary" id="reservasi">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="font-label-caps text-label-caps uppercase text-emerald-800 font-bold">Reservasi</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-1">Pesan Meja</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-5">
                        Isi formulir di bawah untuk mengirim permintaan reservasi via WhatsApp.
                    </p>

                    <form class="flex flex-col gap-3.5" id="reservation-form" onsubmit="handleReservation(event)">
                        <div>
                            <label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-name">Nama Anda</label>
                            <input type="text" id="res-name" required
                                   class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30"
                                   placeholder="Nama lengkap">
                        </div>

                        <div>
                            <label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-date">Tanggal Kunjungan</label>
                            <input type="date" id="res-date" required
                                   class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30"
                                   min="{{ date('Y-m-d') }}">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-time">Jam</label>
                                <select id="res-time"
                                        class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30">
                                    <option value="11:00">11:00</option>
                                    <option value="12:00">12:00</option>
                                    <option value="13:00">13:00</option>
                                    <option value="17:00">17:00</option>
                                    <option value="18:00">18:00</option>
                                    <option value="19:00">19:00</option>
                                    <option value="20:00">20:00</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-pax">Jumlah Orang</label>
                                <select id="res-pax"
                                        class="w-full h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30">
                                    <option value="1-2">1 - 2 Orang</option>
                                    <option value="3-5" selected>3 - 5 Orang</option>
                                    <option value="6-10">6 - 10 Orang</option>
                                    <option value="11+">11+ Orang</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block font-label-md text-label-md font-bold text-on-surface mb-1" for="res-note">Catatan (opsional)</label>
                            <textarea id="res-note" rows="2"
                                      class="w-full px-3 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/30"
                                      placeholder="Contoh: meja dekat jendela, ada anak kecil, dll."></textarea>
                        </div>

                        <button type="submit"
                                class="w-full mt-2 py-3 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md transition-all">
                            <span class="material-symbols-outlined text-[20px]">chat</span>
                            <span>Kirim via WhatsApp</span>
                        </button>

                        @if($kontak)
                        <a href="tel:{{ $kontak }}"
                           class="w-full py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-bold flex items-center justify-center gap-2 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">call</span>
                            <span>Telepon: {{ $kontak }}</span>
                        </a>
                        @endif
                    </form>

                    <div class="hidden mt-3 p-3 rounded-lg bg-emerald-100 text-emerald-800 font-body-sm text-body-sm flex items-center gap-2" id="reservation-alert">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Mengarahkan ke WhatsApp...</span>
                    </div>
                </div>

                <!-- Info Singkat -->
                <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm">
                    <h3 class="font-title-md text-title-md font-bold text-on-surface mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">info</span>
                        Informasi
                    </h3>
                    <ul class="space-y-2 text-sm text-on-surface-variant">
                        <li class="flex justify-between">
                            <span>Status</span>
                            <span class="font-medium text-green-700">Terverifikasi</span>
                        </li>
                        @if($kuliner->verified_at)
                        <li class="flex justify-between">
                            <span>Terdaftar sejak</span>
                            <span class="font-medium">{{ $kuliner->verified_at->format('d M Y') }}</span>
                        </li>
                        @endif
                        @if($kuliner->is_halal_certified ?? false)
                        <li class="flex justify-between">
                            <span>Halal</span>
                            <span class="font-medium text-green-700">Ya</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Script Reservasi -->
<script>
function handleReservation(event) {
    event.preventDefault();

    const name  = document.getElementById('res-name').value.trim();
    const date  = document.getElementById('res-date').value;
    const time  = document.getElementById('res-time').value;
    const pax   = document.getElementById('res-pax').value;
    const note  = document.getElementById('res-note').value.trim();

    const businessName = @json($kuliner->business_name);
    const waTarget = @json($waNumber ?? '6281234567890'); // ganti default jika perlu

    let message = `Halo, saya ingin reservasi di *${businessName}*.\n\n`;
    message += `Nama: ${name}\n`;
    message += `Tanggal: ${date}\n`;
    message += `Jam: ${time}\n`;
    message += `Jumlah orang: ${pax}\n`;
    if (note) message += `Catatan: ${note}\n`;
    message += `\nTerima kasih.`;

    const alertBox = document.getElementById('reservation-alert');
    if (alertBox) {
        alertBox.classList.remove('hidden');
    }

    setTimeout(() => {
        const url = `https://wa.me/${waTarget}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');
    }, 600);
}
</script>

@endsection
