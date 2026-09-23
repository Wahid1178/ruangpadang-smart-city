@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-16 bg-surface"><div class="flex flex-col w-full">
<div class="px-space-lg py-space-md flex flex-col gap-space-lg max-w-340 mx-auto w-full">
<!-- Header Banner / Operational Breadcrumb -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md bg-surface-container-lowest p-space-md rounded-xl shadow-sm relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary"></div>
<div class="flex flex-col gap-space-xs pl-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-caps uppercase tracking-wider">
<span class="flex h-2 w-2 rounded-full bg-secondary-container"></span>
<span>Pusat Kendali Kota Padang</span>
<span>/</span>
<span class="text-primary font-bold">Diskominfo &amp; Disparbud</span>
</div>
<h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">
          Dasbor Pengawasan Kota &amp; Layanan Publik Smart City Padang
        </h1>
</div>
<div class="flex flex-wrap items-center gap-space-sm">
<div class="flex items-center gap-space-xs px-space-sm py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">
<span class="material-symbols-outlined text-[18px] text-primary" style="font-variation-settings: 'FILL' 1;">sensors</span>
<span>Realtime GIS Terhubung</span>
<span class="inline-block w-1.5 h-1.5 rounded-full bg-secondary"></span>
<span class="text-on-surface-variant font-body-sm">14:35 WIB</span>
</div>
<button class="flex items-center gap-space-xs px-space-sm py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-variant text-on-surface font-label-md text-label-md transition-all active:scale-95 shadow-sm" id="refreshDataBtn">
<span class="material-symbols-outlined text-[16px] transition-transform duration-500" id="syncIcon">sync</span>
<span>Sinkronkan</span>
</button>
</div>
</div>
<!-- Top Key Performance Metrics Grid (4 Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Card 1: Pengaduan SP4N -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative group">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Tiket Aduan Warga</span>
<div class="flex items-baseline gap-space-xs mt- space-xs">
<span class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight">1.284</span>
<span class="font-label-md text-label-md text-on-surface-variant">Laporan</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">mark_chat_unread</span>
</div>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-xs flex flex-col gap-1">
<div class="flex items-center justify-between font-label-caps text-label-caps">
<span class="text-on-surface">Target SLA &lt; 24 Jam</span>
<span class="font-bold text-primary">94.2%</span>
</div>
<div class="w-full bg-surface-container-high rounded-full h-1.5 overflow-hidden">
<div class="bg-primary h-1.5 rounded-full" style="width: 94.2%"></div>
</div>
<div class="flex items-center justify-between text-on-surface-variant font-body-sm text-[12px] pt-1">
<span>18 Di Lapangan</span>
<span class="font-bold text-error">5 Tiket Baru</span>
</div>
</div>
</div>
<!-- Card 2: Wisatawan & E-Tiket -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Wisatawan &amp; E-Tiket</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-xl text-headline-xl text-on-surface font-bold tracking-tight">14.820</span>
<span class="font-label-md text-label-md text-secondary font-bold">Wisatawan</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[22px]">confirmation_number</span>
</div>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-xs flex flex-col gap-1">
<div class="flex items-center justify-between font-label-caps text-label-caps text-on-surface">
<span>Omzet PAD E-Tiket</span>
<span class="font-bold text-secondary">Rp 382.500.000</span>
</div>
<div class="flex items-center gap-space-xs font-body-sm text-[12px] text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-secondary">festival</span>
<span class="truncate">Festival Siti Nurbaya &amp; Taplau</span>
</div>
</div>
</div>
<!-- Card 3: Mitra UMKM & Kuliner -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Mitra UMKM &amp; Kuliner</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-xl text-headline-xl text-on-surface font-bold tracking-tight">342</span>
<span class="font-label-md text-label-md text-on-surface-variant">Terdaftar</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[22px]">storefront</span>
</div>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-xs flex flex-col gap-1">
<div class="flex items-center justify-between font-label-caps text-label-caps">
<span class="text-on-surface">Sertifikasi Halal MUI/BPJPH</span>
<span class="font-bold text-on-surface">98% Lolos</span>
</div>
<div class="flex items-center justify-between font-body-sm text-[12px] text-on-surface-variant pt-1">
<span>12 Pengajuan Kurasi Baru</span>
<span class="px-1.5 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-caps text-[10px]">Perlu Tinjau</span>
</div>
</div>
</div>
<!-- Card 4: Indeks Kepuasan Masyarakat (IKM) -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Indeks Kepuasan Layanan (IKM)</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight">4.86</span>
<span class="font-label-md text-label-md text-on-surface-variant">/ 5.00</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-fixed-dim flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-lg p-space-xs flex flex-col gap-1">
<div class="flex items-center justify-between font-label-caps text-label-caps text-on-surface">
<span>Sentimen Pelayanan Publik</span>
<span class="text-secondary font-bold">Sangat Memuaskan</span>
</div>
<div class="flex items-center gap-space-xs font-body-sm text-[12px] text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">verified</span>
<span class="truncate">Evaluasi Respons PUPR, Dishub, DLH</span>
</div>
</div>
</div>
</div>
<!-- Main Content Dual-Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left / Central Column (Width ~68%) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Section A: Critical Citizen Complaint Queue -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div>
<div class="flex items-center gap-space-xs">
<span class="h-2 w-2 rounded-full bg-error animate-ping"></span>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-error">Prioritas Cepat</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface mt-1">Antrean Verifikasi Pengaduan Kritis (SP4N-Lapor)</h2>
</div>
<!-- Filter Pills -->
<div class="flex items-center gap-1 bg-surface-container p-1 rounded-lg self-start overflow-x-auto max-w-full">
<button class="filter-tab active px-space-sm py-1 rounded-md text-on-primary bg-primary font-label-md text-label-md transition-all" data-filter="all">Semua (23)</button>
<button class="filter-tab px-space-sm py-1 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" data-filter="pending">Disposisi (5)</button>
<button class="filter-tab px-space-sm py-1 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" data-filter="progress">Pengerjaan (18)</button>
<button class="filter-tab px-space-sm py-1 rounded-md text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" data-filter="late">Batas SLA (0)</button>
</div>
</div>
<!-- Complaints Table List -->
<div class="flex flex-col gap-space-xs" id="complaintsList">
<!-- Item 1 -->
<div class="complaint-card p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-sm shadow-sm" data-category="progress">
<div class="flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center text-primary shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]">light</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="font-label-caps text-label-caps text-primary font-bold">#RP-ADU-2025-0849</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-[11px]">Sedang Dikerjakan</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">• 18 mnt lalu</span>
</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Lampu PJU Padang &amp; Trotoar Ambles di Taplau Purus</span>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mt-1 text-on-surface-variant font-body-sm text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">person</span> Pelapor: Rahmad K.</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">corporate_fare</span> Dinas PUPR &amp; Dishub</span>
<span class="flex items-center gap-1 text-secondary font-medium"><span class="material-symbols-outlined text-[14px]">engineering</span> Tim Reaksi Cepat Lapangan</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs self-end md:self-center shrink-0">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1">
<span>Lihat Rincian</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</div>
</div>
<!-- Item 2 -->
<div class="complaint-card p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-sm shadow-sm" data-category="pending">
<div class="flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-error-container flex items-center justify-center text-on-error-container shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]">warning</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="font-label-caps text-label-caps text-primary font-bold">#RP-ADU-2025-0852</span>
<span class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-caps text-[11px] animate-pulse">Prioritas Darurat</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">• 6 mnt lalu</span>
</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Pohon Tumbang Hambat Akses Jl. Nipah Batang Arau</span>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mt-1 text-on-surface-variant font-body-sm text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">person</span> Pelapor: Syaiful B.</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">corporate_fare</span> DLH &amp; BPBD Kota</span>
<span class="flex items-center gap-1 text-error font-medium"><span class="material-symbols-outlined text-[14px]">timer</span> Menunggu Disposisi Awal</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs self-end md:self-center shrink-0">
<button class="px-space-md py-1.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md transition-colors flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-[16px]">forward_to_inbox</span>
<span>Disposisi Sekarang</span>
</button>
</div>
</div>
<!-- Item 3 -->
<div class="complaint-card p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-sm shadow-sm" data-category="progress">
<div class="flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center text-on-surface shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]">delete_sweep</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="font-label-caps text-label-caps text-primary font-bold">#RP-ADU-2025-0847</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface font-label-caps text-[11px]">Selesai Uji Fungsi</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">• 42 mnt lalu</span>
</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Penumpukan Sampah Pasca Festival di Muaro Lasak</span>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mt-1 text-on-surface-variant font-body-sm text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">person</span> Pelapor: Rina W.</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">corporate_fare</span> DLH Padang</span>
<span class="flex items-center gap-1 text-on-surface-variant"><span class="material-symbols-outlined text-[14px]">check_circle</span> Armada 04 Telah Mengangkut</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs self-end md:self-center shrink-0">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors flex items-center gap-1">
<span>Verifikasi Selesai</span>
</button>
</div>
</div>
<!-- Item 4 -->
<div class="complaint-card p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-sm shadow-sm" data-category="progress">
<div class="flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center text-secondary shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="font-label-caps text-label-caps text-primary font-bold">#RP-ADU-2025-0841</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-[11px]">Selesai Ditangani</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">• 1 jam lalu</span>
</div>
<span class="font-title-md text-title-md text-on-surface mt-1">Kendala Scan Tiket QR Gate 1 Siti Nurbaya</span>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mt-1 text-on-surface-variant font-body-sm text-[12px]">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">person</span> Pelapor: Wisatawan Asal Riau</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">corporate_fare</span> Disparbud Kota</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">wifi</span> Jaringan Backup Diaktifkan</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs self-end md:self-center shrink-0">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors">
                  Detail
                </button>
</div>
</div>
</div>
</div>
<!-- Section B: OPD Performance & Workload Distribution -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div>
<span class="font-label-caps text-label-caps uppercase tracking-wider text-on-surface-variant">Efisiensi Birokrasi Teknis</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface mt-1">Distribusi Performa &amp; Beban Disposisi OPD Teknis</h2>
</div>
<div class="flex items-center gap-space-sm font-label-caps text-label-caps text-on-surface-variant">
<span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-primary"></span>Tingkat Tuntas</span>
<span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-secondary-container"></span>Target Waktu SLA</span>
</div>
</div>
<!-- Visual Bar Chart & Progress Indicators -->
<div class="flex flex-col gap-space-md">
<!-- Dinas PUPR -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-surface">Dinas PUPR Kota Padang</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-[10px]">Infrastruktur &amp; Jalan</span>
</div>
<div class="flex items-center gap-space-md text-right">
<span class="font-body-sm text-[12px] text-on-surface-variant">Rata-rata: <strong class="text-on-surface">14 Jam</strong></span>
<span class="font-label-lg text-label-lg text-primary font-bold">88%</span>
</div>
</div>
<div class="w-full bg-surface-container-low rounded-full h-3 overflow-hidden p-0.5">
<div class="bg-primary h-full rounded-full transition-all duration-700" style="width: 88%"></div>
</div>
</div>
<!-- Dinas Lingkungan Hidup (DLH) -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-surface">Dinas Lingkungan Hidup (DLH)</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-[10px]">Kebersihan &amp; RTH</span>
</div>
<div class="flex items-center gap-space-md text-right">
<span class="font-body-sm text-[12px] text-on-surface-variant">Rata-rata: <strong class="text-on-surface">6 Jam</strong></span>
<span class="font-label-lg text-label-lg text-secondary font-bold">95%</span>
</div>
</div>
<div class="w-full bg-surface-container-low rounded-full h-3 overflow-hidden p-0.5">
<div class="bg-secondary-container h-full rounded-full transition-all duration-700" style="width: 95%"></div>
</div>
</div>
<!-- Dinas Perhubungan (Dishub) -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-surface">Dinas Perhubungan (Dishub)</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-[10px]">Lalin &amp; Parkir</span>
</div>
<div class="flex items-center gap-space-md text-right">
<span class="font-body-sm text-[12px] text-on-surface-variant">Rata-rata: <strong class="text-on-surface">11 Jam</strong></span>
<span class="font-label-lg text-label-lg text-primary font-bold">91%</span>
</div>
</div>
<div class="w-full bg-surface-container-low rounded-full h-3 overflow-hidden p-0.5">
<div class="bg-primary h-full rounded-full transition-all duration-700" style="width: 91%"></div>
</div>
</div>
<!-- Dinas Pariwisata & Kebudayaan -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-surface">Dinas Pariwisata &amp; Kebudayaan</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-[10px]">Destinasi &amp; Event</span>
</div>
<div class="flex items-center gap-space-md text-right">
<span class="font-body-sm text-[12px] text-on-surface-variant">Rata-rata: <strong class="text-on-surface">4 Jam</strong></span>
<span class="font-label-lg text-label-lg text-secondary font-bold">98%</span>
</div>
</div>
<div class="w-full bg-surface-container-low rounded-full h-3 overflow-hidden p-0.5">
<div class="bg-secondary-container h-full rounded-full transition-all duration-700" style="width: 98%"></div>
</div>
</div>
<!-- Satpol PP & Damkar -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-surface">Satpol PP &amp; Pemadam Kebakaran</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-[10px]">Ketertiban &amp; Evakuasi</span>
</div>
<div class="flex items-center gap-space-md text-right">
<span class="font-body-sm text-[12px] text-on-surface-variant">Tanggap Darurat: <strong class="text-on-surface">&lt; 15 Mnt</strong></span>
<span class="font-label-lg text-label-lg text-primary font-bold">100%</span>
</div>
</div>
<div class="w-full bg-surface-container-low rounded-full h-3 overflow-hidden p-0.5">
<div class="bg-primary h-full rounded-full transition-all duration-700" style="width: 100%"></div>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column (Width ~32%) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Section C: UMKM Partnership Approvals -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[20px] text-secondary">verified_user</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Kemitraan UMKM Baru</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps">3 Menunggu</span>
</div>
<div class="flex flex-col gap-space-sm" id="umkmApprovalList">
<!-- Item 1: Dendeng Batokok -->
<div class="bg-surface-container-low p-space-sm rounded-xl flex flex-col gap-space-xs shadow-sm hover:shadow transition-shadow" id="umkm-item-1">
<div class="flex items-start justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">RM Dendeng Batokok Lubuk Begalung</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Kuliner Minang Tradisional</span>
</div>
<span class="px-1.5 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-secondary">Halal Mandiri</span>
</div>
<div class="flex flex-wrap gap-1 font-body-sm text-[11px] text-on-surface-variant">
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">NIB Valid</span>
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">NPWP Badan</span>
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">Foto Gerai 4/4</span>
</div>
<div class="flex items-center gap-space-xs mt-1 pt-space-xs">
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary py-1.5 rounded-lg font-label-md text-label-md transition-colors shadow-sm" onclick="approveMitra('umkm-item-1', 'RM Dendeng Batokok Lubuk Begalung')">
                  Setujui Mitra
                </button>
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors" onclick="rejectMitra('umkm-item-1')">
                  Revisi
                </button>
</div>
</div>
<!-- Item 2: Keripik Balado -->
<div class="bg-surface-container-low p-space-sm rounded-xl flex flex-col gap-space-xs shadow-sm hover:shadow transition-shadow" id="umkm-item-2">
<div class="flex items-start justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">Keripik Balado Sentra Baru</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Oleh-Oleh &amp; Cinderamata</span>
</div>
<span class="px-1.5 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-primary font-bold">Lokasi Wisata</span>
</div>
<div class="flex flex-wrap gap-1 font-body-sm text-[11px] text-on-surface-variant">
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">P-IRT Kemenkes</span>
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">Sertifikat Halal MUI</span>
</div>
<div class="flex items-center gap-space-xs mt-1 pt-space-xs">
<button class="flex-1 bg-primary hover:bg-primary-container text-on-primary py-1.5 rounded-lg font-label-md text-label-md transition-colors shadow-sm" onclick="approveMitra('umkm-item-2', 'Keripik Balado Sentra Baru')">
                  Setujui Mitra
                </button>
<button class="px-space-sm py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors" onclick="rejectMitra('umkm-item-2')">
                  Revisi
                </button>
</div>
</div>
<!-- Item 3: Sanggar Randai -->
<div class="bg-surface-container-low p-space-sm rounded-xl flex flex-col gap-space-xs shadow-sm hover:shadow transition-shadow" id="umkm-item-3">
<div class="flex items-start justify-between gap-space-xs">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface leading-tight">Sanggar Randai Pusako Minang</span>
<span class="font-label-caps text-label-caps text-on-surface-variant mt-0.5">Vendor Budaya KEN Festival</span>
</div>
<span class="px-1.5 py-0.5 bg-surface-container rounded font-label-caps text-[10px] text-secondary">Kesenian Daerah</span>
</div>
<div class="flex flex-wrap gap-1 font-body-sm text-[11px] text-on-surface-variant">
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">Profil Kelompok Seni</span>
<span class="bg-surface-container-highest px-1.5 py-0.5 rounded">Rekomendasi Disparbud</span>
</div>
<div class="flex items-center gap-space-xs mt-1 pt-space-xs">
<button class="w-full bg-surface-container-high hover:bg-surface-container-highest text-on-surface py-1.5 rounded-lg font-label-md text-label-md transition-colors flex items-center justify-center gap-1" onclick="reviewMitra('umkm-item-3')">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Review Dokumen Akreditasi</span>
</button>
</div>
</div>
</div>
</div>
<!-- Section D: Sensor Cuaca & Pemantauan CCTV Kawasan Wisata -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[20px] text-primary">videocam</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sensor Cuaca &amp; CCTV Wisata</h3>
</div>
<div class="flex items-center gap-1">
<span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
<span class="font-label-caps text-label-caps text-on-surface-variant">Live Feed</span>
</div>
</div>
<!-- CCTV Feeds & Weather Panels -->
<div class="flex flex-col gap-space-md">
<!-- Site 1: Pantai Taplau -->
<div class="rounded-xl overflow-hidden bg-surface-container-low shadow-sm">
<div class="relative h-28 w-full bg-surface-container-highest">
<img class="w-full h-full object-cover" data-alt="A vivid sunny landscape of Pantai Taplau beach in Padang West Sumatra with gentle ocean waves, coastline promenade, tropical palm trees, and warm daylight under soft Minang skies" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-I7W9Jrbng8oJluXLO8w-S4vNmTsJ_F3WfOszJLGDuSbV1tS7QppL50hChCjFEu6qVPdC4pBaTloJ9MBfgOXbqxaa7QzgbrrD1CvSHapj1q3-RPzrkyaB1W37Atpa-xwfXrjwQAkc4g2SfEQdRGLW6f9Yz0cyQdh7I7KbXDfy-6eUfTZw0Mj80KwIOMXn7mjpM0Lz9g2DP6VUGyLEkzDZjnFetDEu8g16krvpaCYbU4Bv9brskN_hKw"/>
<div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/20 to-transparent"></div>
<div class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/60 backdrop-blur-md text-on-primary font-label-caps text-[10px] flex items-center gap-1">
<span class="inline-block w-1.5 h-1.5 rounded-full bg-error animate-ping"></span>
<span>CAM-01 • Pantai Padang Taplau</span>
</div>
<div class="absolute bottom-2 left-2 right-2 flex items-center justify-between text-on-primary">
<span class="font-title-md text-[13px] font-semibold drop-shadow">Pantai Taplau &amp; Danau Cimpago</span>
<span class="px-1.5 py-0.5 rounded bg-secondary text-on-secondary font-label-caps text-[10px]">12/12 Kamera Aktif</span>
</div>
</div>
<div class="p-space-sm flex items-center justify-between text-on-surface font-body-sm text-[12px]">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary">wb_sunny</span>
<span>Cerah Berawan <strong>29°C</strong></span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-primary">waves</span>
<span>Gelombang 0.8m (Aman)</span>
</div>
</div>
</div>
<!-- Site 2: Batang Arau & Siti Nurbaya -->
<div class="rounded-xl overflow-hidden bg-surface-container-low shadow-sm">
<div class="relative h-28 w-full bg-surface-container-highest">
<img class="w-full h-full object-cover" data-alt="Panoramic scenic view of the Batang Arau river in Padang with historic heritage buildings, colorful docked fishing boats, and the iconic Siti Nurbaya bridge during bright daytime" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-Lq0A8EmtirLBRfWeJzoRtANlqyLxf_Dg7ES2J3WFUP9haYbkEFFkd0pdOiO1IG7YUH-ZdbMXtZVpAOIwA9A3wgkQO6CSH8w4Syx5OBXiMMqetNcUsFjkuU0Z3ABbMNXWFtLZDuyxJi97jnYgqF02DyfgOUYSVfoEoXywB_hH1_aVAwK34AOusVXGW7v3HP3CmXDu3ExEC68PgSRLBHlRsk5x-ZJ82oWFJ8l4VQir4ABx-fD3Cfu6jg"/>
<div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/20 to-transparent"></div>
<div class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/60 backdrop-blur-md text-on-primary font-label-caps text-[10px] flex items-center gap-1">
<span class="inline-block w-1.5 h-1.5 rounded-full bg-secondary"></span>
<span>CAM-04 • Kawasan Muaro Batang Arau</span>
</div>
<div class="absolute bottom-2 left-2 right-2 flex items-center justify-between text-on-primary">
<span class="font-title-md text-[13px] font-semibold drop-shadow">Batang Arau &amp; Jembatan Siti Nurbaya</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-caps text-[10px]">Kepadatan 65%</span>
</div>
</div>
<div class="p-space-sm flex items-center justify-between text-on-surface font-body-sm text-[12px]">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">water</span>
<span>Debit Sungai: <strong>Normal</strong></span>
</div>
<div class="flex items-center gap-1 text-secondary font-medium">
<span class="material-symbols-outlined text-[16px]">group</span>
<span>Tingkat Kepadatan: Sedang</span>
</div>
</div>
</div>
</div>
</div>
<!-- Section E: Administrator Audit Trail & System Log -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Log Aktivitas &amp; Audit</h3>
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">history</span>
</div>
<div class="flex flex-col gap-space-sm relative">
<div class="absolute left-2 top-2 bottom-2 w-0.5 bg-surface-container"></div>
<!-- Log 1 -->
<div class="flex items-start gap-space-sm relative pl-6">
<span class="absolute left-1 top-1.5 h-2.5 w-2.5 rounded-full bg-primary ring-4 ring-surface-container-lowest"></span>
<div class="flex flex-col">
<span class="font-title-md text-[13px] text-on-surface leading-tight">Admin Diskominfo menerbitkan SPK perbaikan kabel PJU #RP-ADU-0849</span>
<span class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">10 Menit yang lalu • Petugas ID #ADM-04</span>
</div>
</div>
<!-- Log 2 -->
<div class="flex items-start gap-space-sm relative pl-6">
<span class="absolute left-1 top-1.5 h-2.5 w-2.5 rounded-full bg-secondary ring-4 ring-surface-container-lowest"></span>
<div class="flex flex-col">
<span class="font-title-md text-[13px] text-on-surface leading-tight">Sistem otomatis menyinkronkan 450 transaksi e-tiket QRIS Bank Nagari</span>
<span class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">35 Menit yang lalu • Otomasi Gateway Bapenda</span>
</div>
</div>
<!-- Log 3 -->
<div class="flex items-start gap-space-sm relative pl-6">
<span class="absolute left-1 top-1.5 h-2.5 w-2.5 rounded-full bg-surface-container-highest ring-4 ring-surface-container-lowest"></span>
<div class="flex flex-col">
<span class="font-title-md text-[13px] text-on-surface leading-tight">Penambahan data kurasi destinasi 'Bukit Nobita Sunset Point'</span>
<span class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">1 Jam yang lalu • Kurator Disparbud</span>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Bottom Quick Action Drawer (Municipal Operations) -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-md mb-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">broadcast_on_home</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface">Siaran Notifikasi Darurat Padang Siaga (112 Broadcast)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kirim peringatan cuaca BMKG maritim, status rekayasa lalin, atau agenda festival langsung ke aplikasi RuangPadang warga.</span>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0 w-full md:w-auto">
<button class="flex-1 md:flex-initial px-space-md py-2 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-colors">
          Lihat Riwayat Siaran
        </button>
<button class="flex-1 md:flex-initial px-space-md py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md transition-all shadow-sm flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-[16px]">campaign</span>
<span>Buat Pengumuman Kota</span>
</button>
</div>
</div>
</div>
</div>
<script>
  // Filter tab interactions for complaints table
  const filterTabs = document.querySelectorAll('.filter-tab');
  const complaintCards = document.querySelectorAll('.complaint-card');

  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      filterTabs.forEach(t => {
        t.classList.remove('bg-primary', 'text-on-primary');
        t.classList.add('text-on-surface-variant');
      });
      tab.classList.add('bg-primary', 'text-on-primary');
      tab.classList.remove('text-on-surface-variant');

      const filter = tab.getAttribute('data-filter');
      complaintCards.forEach(card => {
        if (filter === 'all' || card.getAttribute('data-category') === filter) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });

  // Action helper for approving UMKM partner
  function approveMitra(elementId, name) {
    const el = document.getElementById(elementId);
    if (!el) return;
    el.innerHTML = `
      <div class="p-2 bg-surface-container rounded-lg flex items-center justify-between text-secondary">
        <span class="font-label-md text-label-md flex items-center gap-1">
          <span class="material-symbols-outlined text-[18px]">check_circle</span>
          <span>Mitra Terverifikasi: ${name}</span>
        </span>
        <span class="font-label-caps text-[10px] text-on-surface-variant">Tersimpan ke Direktori</span>
      </div>
    `;
  }

  // Action helper for rejecting/revising UMKM partner
  function rejectMitra(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;
    el.innerHTML = `
      <div class="p-2 bg-surface-container rounded-lg flex items-center justify-between text-on-surface-variant">
        <span class="font-label-md text-label-md flex items-center gap-1">
          <span class="material-symbols-outlined text-[18px] text-error">assignment_return</span>
          <span>Permintaan revisi kelengkapan dokumen telah dikirim ke WhatsApp/Email pelaku usaha.</span>
        </span>
      </div>
    `;
  }

  // Action helper for reviewing document
  function reviewMitra(elementId) {
    alert('Membuka pratinjau SK Kepengurusan Sanggar Minang & Akreditasi Dinas Kebudayaan...');
  }

  // Refresh Sync Button micro-animation
  const refreshBtn = document.getElementById('refreshDataBtn');
  const syncIcon = document.getElementById('syncIcon');
  if (refreshBtn && syncIcon) {
    refreshBtn.addEventListener('click', () => {
      syncIcon.classList.add('rotate-180');
      setTimeout(() => {
        syncIcon.classList.remove('rotate-180');
      }, 500);
    });
  }
</script></main></div></body>
@endsection
