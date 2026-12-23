@extends('layouts.dashboard')

@section('title', 'Direktori OPD & Integrasi Instansi')

@section('content')
<div class="flex flex-col w-full">
<div class="w-full px-space-lg py-space-lg flex flex-col gap-space-lg">
<!-- Breadcrumb & Top Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<nav class="flex items-center gap-2 text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<span>Super Admin</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span>Tata Kelola Pemerintahan</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-bold">Direktori OPD &amp; Dinas Terpadu</span>
</nav>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Direktori OPD &amp; Integrasi Layanan Lintas Instansi Pemkot Padang
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-4xl">
          Pusat koordinasi dinas teknis, monitoring SLA penanganan aspirasi warga, integrasi API sistem kepemerintahan, dan kontak pejabat penghubung (Liaison Officer) siaga 24/7.
        </p>
</div>
<!-- Header Action CTAs -->
<div class="flex items-center gap-space-sm self-start md:self-auto shrink-0">
<button class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface-container-low text-on-surface hover:bg-surface-container font-label-lg text-label-lg rounded-lg shadow-sm transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Unduh Rekap Kinerja OPD (Bulan Ini)</span>
</button>
<button class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg rounded-lg shadow-md transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span>+ Tambah Satuan Kerja / Unit</span>
</button>
</div>
</div>
<!-- Top Key Performance Metrics -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Metric 1: Total OPD -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute right-0 top-0 w-24 h-24 bg-primary/5 rounded-bl-full pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total Terintegrasi</span>
<span class="p-2 rounded-lg bg-primary/10 text-primary">
<span class="material-symbols-outlined text-[20px]">account_balance</span>
</span>
</div>
<div class="mt-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">34 Instansi</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">11 Dinas Utama • 11 Kecamatan • 8 Badan • 4 BUMD</p>
</div>
<div class="mt-3 pt-2 bg-surface-container-low rounded-lg px-2.5 py-1.5 flex items-center justify-between text-on-surface-variant">
<span class="font-label-caps text-label-caps">Cakupan Birokrasi</span>
<span class="font-label-caps text-label-caps font-bold text-primary">100% Terdaftar</span>
</div>
</div>
<!-- Metric 2: SLA Response Rate -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute right-0 top-0 w-24 h-24 bg-secondary/10 rounded-bl-full pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Rata-Rata SLA Pemkot</span>
<span class="p-2 rounded-lg bg-secondary-fixed text-on-secondary-fixed">
<span class="material-symbols-outlined text-[20px]">timer</span>
</span>
</div>
<div class="mt-2">
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">92.4%</span>
<span class="font-label-caps text-label-caps text-secondary font-bold">+1.8% mo/mo</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tercepat: Dispar (4.5 jam respon SP4N)</p>
</div>
<div class="mt-3 pt-2 bg-surface-container-low rounded-lg px-2.5 py-1.5 flex items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-full h-1.5">
<div class="bg-secondary rounded-full h-1.5" style="width: 92.4%"></div>
</div>
<span class="font-label-caps text-label-caps text-on-surface font-semibold">Tinggi</span>
</div>
</div>
<!-- Metric 3: API Gateway Connectivity -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute right-0 top-0 w-24 h-24 bg-surface-container rounded-bl-full pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Sinkronisasi API Smart City</span>
<span class="p-2 rounded-lg bg-surface-container-high text-on-surface">
<span class="material-symbols-outlined text-[20px]">hub</span>
</span>
</div>
<div class="mt-2">
<div class="flex items-baseline gap-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">33/34</span>
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded bg-surface-container-high text-on-surface font-semibold">Sistem Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">1 Maintenance: Bapenda PBB-P2 host sync</p>
</div>
<div class="mt-3 pt-2 bg-surface-container-low rounded-lg px-2.5 py-1.5 flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">Command Center Node</span>
<span class="font-label-caps text-label-caps text-primary font-semibold flex items-center gap-1">
<span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span> 99.9% Uptime
          </span>
</div>
</div>
<!-- Metric 4: Active Liaison Officers -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute right-0 top-0 w-24 h-24 bg-primary-fixed/30 rounded-bl-full pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Pejabat Penghubung (LO)</span>
<span class="p-2 rounded-lg bg-primary-fixed text-on-primary-fixed">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</span>
</div>
<div class="mt-2">
<span class="font-headline-lg text-headline-lg text-on-surface tracking-tight">68 ASN Siaga</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">2 Personel per OPD Terverifikasi Kepegawaian</p>
</div>
<div class="mt-3 pt-2 bg-surface-container-low rounded-lg px-2.5 py-1.5 flex items-center justify-between">
<span class="font-label-caps text-label-caps text-on-surface-variant">Kanal Darurat</span>
<span class="font-label-caps text-label-caps font-bold text-secondary">WhatsApp &amp; SIPD Terhubung</span>
</div>
</div>
</div>
<!-- Search & Filter Controls -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col lg:flex-row items-center justify-between gap-space-md">
<!-- Search Input with Clear Button -->
<div class="relative w-full lg:max-w-xl">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-10 pr-10 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all" id="opdSearchInput" placeholder="Cari nama dinas, singkatan, kepala dinas, atau tupoksi layanan..." type="text"/>
<button class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface" onclick="document.getElementById('opdSearchInput').value='';" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<!-- Sort Select & View Toggle -->
<div class="flex items-center gap-space-sm w-full lg:w-auto justify-end">
<div class="flex items-center gap-2 bg-surface-container-low px-3 py-2 rounded-lg">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Urutkan:</span>
<select class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer">
<option>Kepatuhan SLA Tertinggi</option>
<option>Beban Aduan Terbanyak</option>
<option>Alfabetis (A - Z)</option>
<option>Uptime API Terbaik</option>
</select>
</div>
<button class="p-2 bg-primary-container text-on-primary rounded-lg" title="Tampilan Kotak (Grid)" type="button">
<span class="material-symbols-outlined text-[20px]">grid_view</span>
</button>
<button class="p-2 bg-surface-container-low text-on-surface-variant hover:bg-surface-container rounded-lg" title="Tampilan Daftar (List)" type="button">
<span class="material-symbols-outlined text-[20px]">view_list</span>
</button>
</div>
</div>
<!-- Cluster Filter Pills -->
<div class="flex items-center gap-2 overflow-x-auto pb-1">
<button class="px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary font-label-md text-label-md flex items-center gap-2 shrink-0" type="button">
<span>Semua Instansi</span>
<span class="px-1.5 py-0.2 rounded-full bg-secondary-container text-on-secondary-container text-[10px] font-bold">34</span>
</button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label-md text-label-md shrink-0" type="button">
          Infrastruktur &amp; Lingkungan
        </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label-md text-label-md shrink-0" type="button">
          Pariwisata &amp; UMKM
        </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label-md text-label-md shrink-0" type="button">
          Keuangan &amp; Pendapatan Daerah
        </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label-md text-label-md shrink-0" type="button">
          Kependudukan &amp; Sosial
        </button>
<button class="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-label-md text-label-md shrink-0" type="button">
          Keamanan &amp; Ketertiban Umum
        </button>
</div>
</div>
<!-- Main Grid Content with Side Panel -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
<!-- OPD Cards Section (8 cols on XL) -->
<div class="xl:col-span-8 flex flex-col gap-space-md">
<!-- Section Subheader -->
<div class="flex items-center justify-between px-1">
<div class="flex items-center gap-2">
<span class="h-2 w-2 rounded-full bg-primary"></span>
<span class="font-title-md text-title-md text-on-surface font-semibold">Daftar Satuan Kerja Perangkat Daerah Aktif</span>
<span class="font-label-caps text-label-caps px-2 py-0.5 rounded bg-surface-container-high text-on-surface-variant">Menampilkan 6 dari 34</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant hidden sm:inline">Diperbarui realtime melalui API Diskominfo Padang</span>
</div>
<!-- OPD Card 1: Dinas Pariwisata -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/50 flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-[28px]">travel_explore</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Dinas Pariwisata Kota Padang (Dispar)</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">Kluster: Pariwisata &amp; Budaya</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
<span class="font-semibold text-on-surface">Yudi Indra Sani, S.STP, M.Si</span>
<span class="text-outline">•</span>
<span>Kepala Dinas</span>
</div>
</div>
</div>
<!-- Realtime API Status Pill -->
<div class="flex items-center gap-2 self-start bg-surface-container-low px-3 py-1.5 rounded-full shrink-0">
<span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
<span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">API RuangPadang Aktif</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">Uptime 100%</span>
</div>
</div>
<!-- Location and Contact Info Box -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm bg-surface-container-low p-space-md rounded-lg font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
<span class="text-on-surface">Gedung Bagindo Aziz Chan Youth Center, Lt. 2, Jl. Bagindo Aziz Chan No. 1</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0">chat</span>
<span class="font-semibold text-on-surface">WA LO:</span>
<span class="font-body-sm text-on-surface">0811-6677-889 (Rian Aditia, S.Kom)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">mail</span>
<span class="text-on-surface-variant">dispar@padang.go.id</span>
</div>
</div>
</div>
<!-- Modules and Performance Metrics -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Modul RuangPadang Terkelola:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Kurasi Destinasi Wisata</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Kharisma Event Nusantara (KEN)</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">E-Tiket PAD Retribusi</span>
</div>
</div>
<div class="flex items-center gap-space-md shrink-0 bg-surface-container-lowest p-2 rounded-lg">
<div class="flex flex-col text-right">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kinerja SLA SP4N</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">94.2%</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">68 Tiket Tuntas Bulan Ini</span>
</div>
<!-- Progress Ring Mini Chart -->
<svg class="w-12 h-12 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="94.2, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<!-- Bottom Card Actions -->
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat Detail Organisasi</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">history</span>
<span>Audit Log Akses</span>
</button>
</div>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim font-label-md text-label-md rounded-lg font-bold transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hubungi Liaison Officer</span>
</button>
</div>
</div>
<!-- OPD Card 2: Dinas Komunikasi dan Informatika -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary-container"></div>
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[28px]">cell_tower</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Dinas Komunikasi dan Informatika (Diskominfo)</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">Kluster: TIK &amp; Layanan Publik</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
<span class="font-semibold text-on-surface">Boby Firman, S.STP, M.Si</span>
<span class="text-outline">•</span>
<span>Kepala Dinas</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 self-start bg-surface-container-low px-3 py-1.5 rounded-full shrink-0">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
<span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">Core Engine Normal</span>
<span class="font-label-caps text-[10px] text-on-surface-variant">Latency 18ms</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm bg-surface-container-low p-space-md rounded-lg font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
<span class="text-on-surface">Kompleks Balaikota Padang, Jl. Bagindo Aziz Chan KM 14 Aie Pacah, Lt. 3</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary shrink-0">phone_in_talk</span>
<span class="font-semibold text-on-surface">Call Center 112:</span>
<span class="font-body-sm text-on-surface">0751-464080 (24 Jam Command Desk)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">mail</span>
<span class="text-on-surface-variant">diskominfo@padang.go.id</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Modul RuangPadang Terkelola:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Super Admin Backbone</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Metro Fiber Optic Network</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Keamanan Siber &amp; SSO ASN</span>
</div>
</div>
<div class="flex items-center gap-space-md shrink-0 bg-surface-container-lowest p-2 rounded-lg">
<div class="flex flex-col text-right">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kinerja SLA SP4N</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">98.8%</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">142 Tiket Tuntas</span>
</div>
<svg class="w-12 h-12 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="98.8, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat Detail Organisasi</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">lan</span>
<span>Topology Node Server</span>
</button>
</div>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">headset_mic</span>
<span>Hubungi Liaison Officer</span>
</button>
</div>
</div>
<!-- OPD Card 3: Dinas Pekerjaan Umum dan Penataan Ruang (PUPR) -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/40 flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-[28px]">construction</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Dinas Pekerjaan Umum &amp; Penataan Ruang (PUPR)</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">Kluster: Infrastruktur &amp; Lingkungan</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
<span class="font-semibold text-on-surface">Tri Hadiyanto, ST, MT</span>
<span class="text-outline">•</span>
<span>Kepala Dinas</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 self-start bg-surface-container-low px-3 py-1.5 rounded-full shrink-0">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
<span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">Geospasial GIS Aktif</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm bg-surface-container-low p-space-md rounded-lg font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
<span class="text-on-surface">Jl. Sudirman No. 15, Padang Barat (Depan Lapangan Imam Bonjol)</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0">chat</span>
<span class="font-semibold text-on-surface">WA LO:</span>
<span class="font-body-sm text-on-surface">0812-7011-904 (Ilham Ramadhani, ST)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">mail</span>
<span class="text-on-surface-variant">pupr@padang.go.id</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Modul RuangPadang Terkelola:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Infrastruktur Jalan Kota</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Pedestrian Cagar Budaya Kota Tua</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Drainase &amp; Pengendali Banjir</span>
</div>
</div>
<div class="flex items-center gap-space-md shrink-0 bg-surface-container-lowest p-2 rounded-lg">
<div class="flex flex-col text-right">
<div class="flex items-center gap-1 justify-end">
<span class="font-label-caps text-label-caps text-error font-bold">9 Overdue</span>
<span class="text-on-surface-variant font-label-caps text-[10px]">Eskalasi</span>
</div>
<span class="font-headline-sm text-headline-sm text-primary font-bold">81.0%</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">74 Aduan Masuk</span>
</div>
<svg class="w-12 h-12 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-secondary" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="81.0, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat Detail Organisasi</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">warning</span>
<span>Pantau 9 Tiket Overdue</span>
</button>
</div>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim font-label-md text-label-md rounded-lg font-bold transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hubungi Liaison Officer</span>
</button>
</div>
</div>
<!-- OPD Card 4: Dinas Lingkungan Hidup (DLH) -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface shrink-0">
<span class="material-symbols-outlined text-[28px]">nature_people</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Dinas Lingkungan Hidup (DLH Kota Padang)</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">Kluster: Lingkungan Hidup &amp; Kebersihan</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
<span class="font-semibold text-on-surface">Fadelan Fitra Masta, S.STP</span>
<span class="text-outline">•</span>
<span>Kepala Dinas</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 self-start bg-surface-container-low px-3 py-1.5 rounded-full shrink-0">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
<span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">28 Truk GPS Aktif</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm bg-surface-container-low p-space-md rounded-lg font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
<span class="text-on-surface">Jl. Rasuna Said No. 70, Padang</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0">chat</span>
<span class="font-semibold text-on-surface">WA LO:</span>
<span class="font-body-sm text-on-surface">0813-9099-1234 (Hendri Saputra)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">mail</span>
<span class="text-on-surface-variant">dlh@padang.go.id</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Modul RuangPadang Terkelola:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Kebersihan Pesisir Taplau</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Pengelolaan Sampah Muaro Lasak</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Ruang Terbuka Hijau (RTH) Imam Bonjol</span>
</div>
</div>
<div class="flex items-center gap-space-md shrink-0 bg-surface-container-lowest p-2 rounded-lg">
<div class="flex flex-col text-right">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kinerja SLA SP4N</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">96.0%</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">124 Tiket Tuntas</span>
</div>
<svg class="w-12 h-12 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="96.0, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat Detail Organisasi</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">local_shipping</span>
<span>Live Tracker Armada Truk</span>
</button>
</div>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim font-label-md text-label-md rounded-lg font-bold transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hubungi Liaison Officer</span>
</button>
</div>
</div>
<!-- OPD Card 5: Badan Pendapatan Daerah (Bapenda) -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/50 flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-[28px]">payments</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Badan Pendapatan Daerah (Bapenda Kota Padang)</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">Kluster: Keuangan &amp; Fiskal</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
<span class="font-semibold text-on-surface">Yosefriawan, SH</span>
<span class="text-outline">•</span>
<span>Kepala Badan</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 self-start bg-surface-container-low px-3 py-1.5 rounded-full shrink-0">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
<span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">Host Gateway Bank Nagari</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm bg-surface-container-low p-space-md rounded-lg font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
<span class="text-on-surface">Jl. M. Yamin No. 70, Belakang Olo, Kec. Padang Barat</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0">chat</span>
<span class="font-semibold text-on-surface">WA LO:</span>
<span class="font-body-sm text-on-surface">0812-6633-4411 (Ayu Lestari, SE)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">mail</span>
<span class="text-on-surface-variant">bapenda@padang.go.id</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Modul RuangPadang Terkelola:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">E-PAD Retribusi Wisata</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Pajak Restoran PB1 10%</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Rekonsiliasi Pajak Hotel &amp; Hiburan</span>
</div>
</div>
<div class="flex items-center gap-space-md shrink-0 bg-surface-container-lowest p-2 rounded-lg">
<div class="flex flex-col text-right">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kinerja SLA SP4N</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">95.5%</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">52 Tiket Verifikasi</span>
</div>
<svg class="w-12 h-12 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="95.5, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat Detail Organisasi</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">receipt_long</span>
<span>Ledger Integrasi Bank</span>
</button>
</div>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim font-label-md text-label-md rounded-lg font-bold transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hubungi Liaison Officer</span>
</button>
</div>
</div>
<!-- OPD Card 6: Satuan Polisi Pamong Praja (Satpol PP) -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface shrink-0">
<span class="material-symbols-outlined text-[28px]">local_police</span>
</div>
<div class="flex flex-col">
<div class="flex flex-wrap items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Satuan Polisi Pamong Praja (Satpol PP Pariwisata)</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-caps text-label-caps">Kluster: Ketertiban &amp; Keamanan</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
<span class="font-semibold text-on-surface">Chandra Eka Putra, S.IP, M.Si</span>
<span class="text-outline">•</span>
<span>Kepala Satpol PP</span>
</div>
</div>
</div>
<div class="flex items-center gap-2 self-start bg-surface-container-low px-3 py-1.5 rounded-full shrink-0">
<span class="h-2 w-2 rounded-full bg-secondary"></span>
<span class="font-label-caps text-label-caps text-on-surface font-bold uppercase">Patroli Wilayah Aktif</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm bg-surface-container-low p-space-md rounded-lg font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
<span class="text-on-surface">Jl. Tan Malaka No. 3C, Padang Barat</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0">chat</span>
<span class="font-semibold text-on-surface">Piket Regu LO:</span>
<span class="font-body-sm text-on-surface">0811-9988-7711 (M. Fadli, S.Sos)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">mail</span>
<span class="text-on-surface-variant">satpolpp@padang.go.id</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Modul RuangPadang Terkelola:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Penertiban PKL Kawasan Pantai</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Pengawasan Tarif Parkir Pantai Padang</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-caps text-label-caps">Pos Siaga Wisatawan</span>
</div>
</div>
<div class="flex items-center gap-space-md shrink-0 bg-surface-container-lowest p-2 rounded-lg">
<div class="flex flex-col text-right">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kinerja SLA SP4N</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">98.0%</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">45 Penindakan Lapangan</span>
</div>
<svg class="w-12 h-12 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="98.0, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat Detail Organisasi</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">assignment_turned_in</span>
<span>Laporan Penegakan Perda</span>
</button>
</div>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim font-label-md text-label-md rounded-lg font-bold transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">call</span>
<span>Hubungi Liaison Officer</span>
</button>
</div>
</div>
<!-- Pagination Bar -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md p-space-md bg-surface-container-lowest rounded-xl shadow-sm">
<span class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan halaman 1 dari 6 (Total 34 Satker Dinas, Badan, &amp; BUMD)</span>
<div class="flex items-center gap-1.5">
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container disabled:opacity-40" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md" type="button">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container" type="button">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container" type="button">3</button>
<span class="px-1 text-outline">...</span>
<button class="w-8 h-8 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container" type="button">6</button>
<button class="p-2 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Right Side Drawer / Governance Panel (4 cols on XL) -->
<div class="xl:col-span-4 flex flex-col gap-space-lg">
<!-- Live Command Center Rakor Card -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">event_upcoming</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Rakor Teknis Mingguan</h3>
</div>
<span class="px-2 py-0.5 rounded bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps">Rabu Depan</span>
</div>
<!-- Featured photo placeholder: Balaikota / Command Center room -->
<div class="relative w-full h-36 rounded-lg overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Modern government command center in Padang Indonesia with city administrators viewing large curved video walls with real-time operational data, warm executive lighting and Minangkabau architectural interior touches." src="{{ asset('images/logo-ruangpadang.png') }}"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-3">
<span class="text-white font-title-md text-sm font-semibold">Ruang Command Center Aie Pacah Lt. 3</span>
<span class="text-white/80 font-body-sm text-[12px]">Pukul 09:00 WIB • Dipimpin Sekda Kota Padang</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Evaluasi integrasi API 11 OPD penopang pariwisata menyambut Festival Muaro Padang 2025 dan audit jalur aduan darurat 112.
          </p>
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center justify-between p-2 rounded bg-surface-container-low font-body-sm text-[12px]">
<span class="text-on-surface font-medium">1. Sinkronisasi Data Reklame (Bapenda &amp; PUPR)</span>
<span class="font-label-caps text-secondary font-bold">Agenda 1</span>
</div>
<div class="flex items-center justify-between p-2 rounded bg-surface-container-low font-body-sm text-[12px]">
<span class="text-on-surface font-medium">2. Penertiban Titik Parkir Liar (Dishub &amp; Pol PP)</span>
<span class="font-label-caps text-secondary font-bold">Agenda 2</span>
</div>
</div>
<button class="w-full py-2 bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md rounded-lg text-center transition-colors" type="button">
            Unduh Notula &amp; Lembar Kerja Rakor
          </button>
</div>
<!-- Standar Pelayanan Minimal (SPM) Chart Card -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">analytics</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Indeks Kepatuhan SPM</h3>
</div>
<span class="font-label-caps text-label-caps text-secondary font-bold">Triwulan I 2025</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Tingkat pemenuhan Standar Pelayanan Minimal (SPM) Kementerian Dalam Negeri oleh perangkat daerah Pemkot Padang:
          </p>
<!-- SVG Bar Chart Breakdown -->
<div class="flex flex-col gap-3 py-1">
<!-- Diskominfo -->
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-caps text-label-caps text-on-surface">
<span>Diskominfo (Keterbukaan Informasi)</span>
<span class="font-bold">98.5%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 98.5%"></div>
</div>
</div>
<!-- DLH -->
<div class="flex justify-between font-label-caps text-label-caps text-on-surface">
<span>DLH (Pengelolaan Lingkungan)</span>
<span class="font-bold">96.0%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 96.0%"></div>
</div>
<!-- Pariwisata -->
<div class="flex justify-between font-label-caps text-label-caps text-on-surface">
<span>Dispar (Pelayanan Wisatawan &amp; CHSE)</span>
<span class="font-bold">94.2%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 94.2%"></div>
</div>
<!-- PUPR -->
<div class="flex justify-between font-label-caps text-label-caps text-on-surface">
<span>PUPR (Infrastruktur Jalan &amp; Air)</span>
<span class="font-bold">81.0%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-secondary h-full rounded-full" style="width: 81.0%"></div>
</div>
</div>
<div class="p-3 bg-surface-container-low rounded-lg flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[20px]">verified</span>
<div class="flex flex-col font-body-sm text-[12px]">
<span class="font-semibold text-on-surface">Nilai Rata-rata Pemkot: 92.4 (A Sangat Baik)</span>
<span class="text-on-surface-variant">Evaluasi berkala setiap 30 hari kalender</span>
</div>
</div>
</div>
<!-- Instruksi Walikota & Prosedur Eskalasi Card -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">policy</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Prosedur Eskalasi Tiket Macet</h3>
</div>
<div class="p-3 bg-primary-fixed/20 rounded-lg flex flex-col gap-1">
<span class="font-label-caps text-label-caps text-primary font-bold uppercase tracking-wider">Instruksi Walikota No. 04/2024</span>
<p class="font-body-sm text-[12px] text-on-surface">
              Percepatan Penanganan Keluhan Publik Melalui Sistem Terpadu RuangPadang &amp; SP4N Lapor.
            </p>
</div>
<!-- Stepper Diagram -->
<div class="flex flex-col gap-space-md relative pl-6 border-l-2 border-primary/20 ml-2 py-1">
<!-- Step 1 -->
<div class="relative flex flex-col gap-0.5">
<span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-primary-container text-white flex items-center justify-center text-[9px] font-bold">1</span>
<span class="font-title-md text-sm font-semibold text-on-surface">SLA 0 - 6 Jam</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Disposisi otomatis ke Liaison Officer OPD teknis terkait.</span>
</div>
<!-- Step 2 -->
<div class="relative flex flex-col gap-0.5">
<span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-secondary text-white flex items-center justify-center text-[9px] font-bold">2</span>
<span class="font-title-md text-sm font-semibold text-on-surface">SLA 24 Jam Tanpa Progres</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Notifikasi SMS/WA peringatan otomatis ke Kepala Dinas.</span>
</div>
<!-- Step 3 -->
<div class="relative flex flex-col gap-0.5">
<span class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full bg-primary text-white flex items-center justify-center text-[9px] font-bold">3</span>
<span class="font-title-md text-sm font-semibold text-on-surface">SLA &gt; 48 Jam (Kritis)</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Tiket dialihkan ke Tim Reaksi Cepat Inspektorat &amp; Sekda Kota.</span>
</div>
</div>
<a class="inline-flex items-center justify-center gap-1.5 py-2 text-primary font-label-md text-label-md hover:underline" href="#">
<span>Buka SOP Lengkap &amp; Regulasi Hukum</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<!-- Helpdesk Diskominfo Support -->
<div class="bg-surface-container-low p-space-md rounded-xl flex items-center gap-space-md">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[20px]">help_center</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-sm font-semibold text-on-surface">Butuh bantuan integrasi webhook?</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Tim Teknis Diskominfo Padang siap mendampingi proses bridging OPD.</span>
</div>
</div>
</div>
</div>
</div>
</div></div>

    <div class="mt-6">
        {{ $opds->links() }}
    </div>
@endsection
