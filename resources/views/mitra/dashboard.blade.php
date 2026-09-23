@extends('layouts.app')

@section('title', 'Dasbor Mitra')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}<main class="relative pt-16 bg-surface flex-1 w-full px-space-lg py-space-lg"><div class="flex flex-col w-full gap-space-lg">
<!-- Header & Live Operational Switchboard -->
<section class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
<div class="absolute -right-12 -top-16 w-80 h-80 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
<div class="absolute right-48 -bottom-20 w-64 h-64 rounded-full bg-secondary-fixed/40 blur-2xl pointer-events-none"></div>
<div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<div class="flex flex-wrap items-center gap-space-xs mb-1">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-caps text-label-caps uppercase tracking-wider">
<span class="material-symbols-outlined text-[15px] text-secondary">verified_user</span>
            Mitra Terverifikasi Pemkot Padang &amp; LPPOM MUI
          </span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md">
            ID Mitra: #PDG-KUL-049
          </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Dasbor Pengelola Mitra — RM Selamat
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          Pantau reservasi hidang, ketersediaan menu andalan, dan performa gerai secara real-time.
        </p>
</div>
<!-- Controls & Quick Actions -->
<div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-space-sm">
<!-- Live Status Interactive Pill -->
<div class="flex items-center gap-space-sm px-3.5 py-2 rounded-xl bg-surface-container-low transition-all" id="outlet-status-pill">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-[#15803D] animate-pulse" id="status-indicator"></span>
<div class="flex flex-col">
<span class="font-label-lg text-label-md text-on-surface" id="status-title">Gerai Buka &amp; Siap Hidang</span>
<span class="font-body-sm text-label-caps text-on-surface-variant" id="status-subtitle">Menerima Reservasi Meja</span>
</div>
</div>
<button aria-label="Alih status operasional gerai" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full bg-primary transition-colors duration-200 ease-in-out focus:outline-none" id="status-toggle-btn" onclick="toggleOutletStatus()" type="button">
<span class="translate-x-6 pointer-events-none inline-block h-5 w-5 transform rounded-full bg-on-primary shadow-md transition duration-200 ease-in-out my-0.5 mx-0.5" id="status-toggle-thumb"></span>
</button>
</div>
<!-- Quick Action Buttons -->
<div class="flex flex-wrap items-center gap-space-xs">
<button class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-md transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px] text-primary">download</span>
<span>Unduh Rekap</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-secondary-container text-on-secondary-fixed font-label-lg text-label-md hover:brightness-95 transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
<span>Reservasi Hari Ini</span>
</button>
<button class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-lg text-label-md hover:bg-primary-container transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span>+ Tambah Menu</span>
</button>
</div>
</div>
</div>
</section>
<!-- 4 KPI Stat Cards (Bento Metric Strip) -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md">
<!-- Card 1: Total Reservasi -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Reservasi Masuk</span>
<span class="font-headline-lg text-headline-lg text-on-surface mt-1">28 <span class="text-headline-sm font-normal text-on-surface-variant">Sesi</span></span>
</div>
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">table_restaurant</span>
</div>
</div>
<div class="mt-4 flex items-center justify-between pt-2">
<span class="inline-flex items-center text-label-md font-label-md text-[#15803D]">
<span class="material-symbols-outlined text-[16px] mr-0.5">trending_up</span> +14% vs kemarin
        </span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps">
          4 Butuh Respons
        </span>
</div>
</div>
<!-- Card 2: Estimasi Omzet -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Estimasi Omzet Bulan Ini</span>
<span class="font-headline-lg text-headline-md text-on-surface mt-1">Rp 42.850.000</span>
</div>
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
</div>
</div>
<div class="mt-4 flex items-center justify-between pt-2">
<span class="inline-flex items-center text-label-md font-label-md text-[#15803D]">
<span class="material-symbols-outlined text-[16px] mr-0.5">north_east</span> +18.5% MoM
        </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">
          0% Komisi Pemkot
        </span>
</div>
</div>
<!-- Card 3: Occupancy Rate -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Keterisian Meja (Peak)</span>
<span class="font-headline-lg text-headline-lg text-on-surface mt-1">84%</span>
</div>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<!-- Mini Donut Meter -->
<svg class="w-7 h-7 transform -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container-highest" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="84, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
</div>
</div>
<div class="mt-4 flex items-center justify-between text-body-sm font-body-sm text-on-surface-variant pt-2">
<span class="truncate">Ruang AC: <b class="text-error font-label-md">Penuh</b></span>
<span class="truncate">Non-AC: <b class="text-[#15803D] font-label-md">6 Meja Siap</b></span>
</div>
</div>
<!-- Card 4: Kepuasan Pengunjung -->
<div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Kepuasan Pengunjung</span>
<div class="flex items-baseline gap-1 mt-1">
<span class="font-headline-lg text-headline-lg text-on-surface">4.9</span>
<span class="material-symbols-outlined text-secondary text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">stars</span>
</div>
</div>
<div class="mt-4 flex items-center justify-between pt-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">Dari 1.420 ulasan</span>
<span class="px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps">
          98% Puas
        </span>
</div>
</div>
</section>
<!-- Two-Column Main Layout: Live Booking Manager (Col 1) + Live Stock & Feeds (Col 2) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT / MAIN COL (8 cols): Table Reservasi Masuk Perlu Konfirmasi -->
<section class="lg:col-span-8 flex flex-col gap-space-md">
<div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-space-md">
<!-- Table Header & Filter Tabs -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-xs">
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
<h2 class="font-title-md text-headline-sm text-on-surface">Reservasi Masuk Perlu Konfirmasi</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Kelola penempatan meja hidang dan permintaan khusus rombongan tamu
            </p>
</div>
<!-- Filter Pills -->
<div class="flex items-center gap-1 p-1 rounded-xl bg-surface-container-low overflow-x-auto">
<button class="tab-filter-btn px-3 py-1 rounded-lg text-label-md font-label-md bg-surface-container-lowest text-on-surface shadow-xs" type="button">
              Semua (12)
            </button>
<button class="tab-filter-btn px-3 py-1 rounded-lg text-label-md font-label-md text-on-surface-variant hover:text-on-surface" type="button">
              Menunggu (4)
            </button>
<button class="tab-filter-btn px-3 py-1 rounded-lg text-label-md font-label-md text-on-surface-variant hover:text-on-surface" type="button">
              Terkonfirmasi (6)
            </button>
<button class="tab-filter-btn px-3 py-1 rounded-lg text-label-md font-label-md text-on-surface-variant hover:text-on-surface" type="button">
              Selesai (2)
            </button>
</div>
</div>
<!-- Table Container -->
<div class="overflow-x-auto">
<table class="w-full text-left font-body-sm text-body-sm">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<th class="py-3 px-4 rounded-l-lg">ID &amp; Tamu</th>
<th class="py-3 px-3">Jadwal Sesi</th>
<th class="py-3 px-3">Pax &amp; Ruangan</th>
<th class="py-3 px-3">Catatan Khusus</th>
<th class="py-3 px-3">Status</th>
<th class="py-3 px-4 text-right rounded-r-lg">Aksi Cepat</th>
</tr>
</thead>
<tbody class="divide-y-0">
<!-- Row 1: Menunggu Respons -->
<tr class="bg-surface-container-lowest hover:bg-surface-container-low/60 transition-colors">
<td class="py-3.5 px-4 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-primary font-bold">#RP-RES-8821</span>
<span class="font-title-md text-body-md text-on-surface mt-0.5">Drs. H. Bagindo Fahmi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">WA: +62 812-6631-9002</span>
</div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Hari ini (Siang)</span>
<span class="font-headline-sm text-title-md text-primary">12:30 WIB</span>
</div>
</td>
<td class="py-3.5 px-3 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">6 Orang (Pax)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ruang AC Utama</span>
<span class="font-label-caps text-label-caps text-secondary uppercase mt-0.5">Sistem Hidang</span>
</div>
</td>
<td class="py-3.5 px-3 align-top max-w-[200px]">
<div class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm line-clamp-2">
                    “Minta sambal lado mudo dipisah &amp; rendang darek disajikan hangat fresh.”
                  </div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#FEF9E7] text-[#B45309] font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-[#B45309]"></span>
                    Menunggu
                  </span>
</td>
<td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-all shadow-xs flex items-center gap-1" onclick="confirmReservation(this, '#RP-RES-8821', 'Drs. H. Bagindo Fahmi')" title="Konfirmasi &amp; Kirim WA" type="button">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Konfirmasi</span>
</button>
<button class="p-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-error-container hover:text-error transition-all" title="Tolak atau Ubah Jam" type="button">
<span class="material-symbols-outlined text-[18px]">event_busy</span>
</button>
</div>
</td>
</tr>
<!-- Row 2: Rombongan VIP Pemda -->
<tr class="bg-surface-container-low/30 hover:bg-surface-container-low transition-colors">
<td class="py-3.5 px-4 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-primary font-bold">#RP-RES-8820</span>
<span class="font-title-md text-body-md text-on-surface mt-0.5">Ibu Maya Arifin (Protokoler)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">WA: +62 811-7098-1120</span>
</div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Hari ini (Malam)</span>
<span class="font-headline-sm text-title-md text-primary">19:00 WIB</span>
</div>
</td>
<td class="py-3.5 px-3 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">12 Pax (VIP)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ruang Minang Asri</span>
<span class="font-label-caps text-label-caps text-secondary uppercase mt-0.5">Sistem Hidang Lengkap</span>
</div>
</td>
<td class="py-3.5 px-3 align-top max-w-[200px]">
<div class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm line-clamp-2">
                    “Tamu rombongan dinas luar kota. Siapkan gulai kepala kakap 3 porsi besar.”
                  </div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#FEF9E7] text-[#B45309] font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-[#B45309]"></span>
                    Menunggu
                  </span>
</td>
<td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-all shadow-xs flex items-center gap-1" onclick="confirmReservation(this, '#RP-RES-8820', 'Ibu Maya Arifin')" type="button">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Konfirmasi</span>
</button>
<button class="p-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-error-container hover:text-error transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">event_busy</span>
</button>
</div>
</td>
</tr>
<!-- Row 3: Terkonfirmasi -->
<tr class="bg-surface-container-lowest hover:bg-surface-container-low/60 transition-colors">
<td class="py-3.5 px-4 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-outline font-bold">#RP-RES-8819</span>
<span class="font-title-md text-body-md text-on-surface mt-0.5">Kevin Sanjaya &amp; Keluarga</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">WA: +62 821-3344-9988</span>
</div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Hari ini (Siang)</span>
<span class="font-headline-sm text-title-md text-on-surface">13:15 WIB</span>
</div>
</td>
<td class="py-3.5 px-3 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">4 Pax</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Classic Hall (Meja 08)</span>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase mt-0.5">A La Carte / Hidang</span>
</div>
</td>
<td class="py-3.5 px-3 align-top max-w-[200px]">
<div class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm truncate">
                    “Ulang tahun nenek, mohon meja dekat jendela.”
                  </div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                    Terkonfirmasi
                  </span>
</td>
<td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-all flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Detail Meja</span>
</button>
</div>
</td>
</tr>
<!-- Row 4: Terkonfirmasi Pasangan -->
<tr class="bg-surface-container-low/30 hover:bg-surface-container-low transition-colors">
<td class="py-3.5 px-4 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-outline font-bold">#RP-RES-8818</span>
<span class="font-title-md text-body-md text-on-surface mt-0.5">Rian Kurnia &amp; Partner</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">WA: +62 853-9080-2211</span>
</div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Hari ini (Malam)</span>
<span class="font-headline-sm text-title-md text-on-surface">20:00 WIB</span>
</div>
</td>
<td class="py-3.5 px-3 align-top">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">2 Pax (Meja Berdua)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Balkon Gazebo</span>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase mt-0.5">Reservasi Santai</span>
</div>
</td>
<td class="py-3.5 px-3 align-top max-w-[200px]">
<div class="p-2 rounded-lg bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm truncate">
                    “Tamu dari Bandung ingin icip Dendeng Batokok.”
                  </div>
</td>
<td class="py-3.5 px-3 align-top whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                    Terkonfirmasi
                  </span>
</td>
<td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1.5">
<button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-all flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Detail</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination & Realtime Status Foot -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-xs pt-space-xs">
<div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">sync</span>
<span>Diperbarui otomatis tiap 30 detik (Sinkron dengan Sistem Reservasi RuangPadang)</span>
</div>
<a class="font-label-lg text-label-md text-primary hover:underline flex items-center gap-1" href="#">
<span>Buka Kalender Meja Selengkapnya</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Quick Operational Insights Bento Bar -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Dining Room Distribution Status -->
<div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">meeting_room</span>
<h3 class="font-title-md text-title-md text-on-surface">Kondisi Zona Makan (Live)</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">Total 24 Meja</span>
</div>
<div class="space-y-2.5">
<!-- Room 1 -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface font-medium">Ruang VIP AC Utama (8 Meja)</span>
<span class="text-error font-label-md">100% Terisi (8/8)</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full w-full"></div>
</div>
</div>
<!-- Room 2 -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface font-medium">Classic Balairung (12 Meja)</span>
<span class="text-on-surface-variant font-label-md">50% Terisi (6/12)</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-secondary-container h-full rounded-full w-1/2"></div>
</div>
</div>
<!-- Room 3 -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface font-medium">Balkon Terbuka Gazebo (4 Meja)</span>
<span class="text-on-surface-variant font-label-md">75% Terisi (3/4)</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-secondary h-full rounded-full w-3/4"></div>
</div>
</div>
</div>
</div>
<!-- Kitchen Prep Readiness Card -->
<div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">skillet</span>
<h3 class="font-title-md text-title-md text-on-surface">Kesiapan Dapur Siang Ini</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps">Optimal</span>
</div>
<div class="p-3 rounded-lg bg-surface-container-low flex items-center gap-3">
<div class="w-12 h-12 rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Tumpukan piring saji masakan Padang diatur rapi di etalase khas RM Selamat Padang dengan pencahayaan hangat alami dan rempah tradisional Minangkabau" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-CLmyALVm4ZDGMlw8b6_C8m4R3YvrGK7COcj0b6FSMcFuSKLx16I4J58RMY3hHId8OZaF4WQENL5zcXXrevmc6raZIONsPJBexBNnTd3EGZVxu8qdgYelSVsJG4AVwC9U_SoUstQJWG9irNC3sy8A69wCX18khYG0-TNWgQ9Q26seF9OGAK6PjRs1e7FnTynDlm8p6HrXFvxxYltssDwkPSncaKuzuLhIEPqXUHS0yDFge9F7rtWlDw"/>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-md text-on-surface">22 Piring Saji Sedang Dihidang</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Estimasi waktu saji reservasi masuk: ~6 Menit</span>
</div>
</div>
<div class="flex items-center justify-between pt-1">
<span class="font-body-sm text-body-sm text-on-surface-variant">Kepala Koki: Mak Etek Sutan Basa</span>
<span class="font-label-md text-label-md text-primary">Shift 1 (08.00 - 16.00)</span>
</div>
</div>
</div>
</section>
<!-- RIGHT / SIDEBAR WIDGETS (4 cols) -->
<section class="lg:col-span-4 flex flex-col gap-space-md">
<!-- Widget 1: Live Menu Stock Control -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between pb-1">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">inventory_2</span>
<h3 class="font-title-md text-title-md text-on-surface">Ketersediaan Menu Pusaka</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps">Live Stock</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Matikan toggle jika persediaan habis di gerai agar tamu tidak memesan saat booking.
        </p>
<!-- Stock Item List -->
<div class="flex flex-col divide-y-0 gap-2 mt-1">
<!-- Item 1: Ayam Pop -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Sepiring ayam pop putih bersih khas Minang dengan sambal lado tomat merah menyala dalam mangkuk kecil di restoran tradisional Padang" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBc_Lbf9TjlOp12_P2fhqSIDAR8lmWS25X9fGNwCch4SEhD-cycOjhSxEw0SGPXYkEXnF5TAELSbiGQGOD2dbquCmP32THh3K7uNCpCAzgXlUUwWhlFsevNo8PkbUqRuZx1PKLoSaq-Xst_5xMMSIXY0YIrAC6LC9Xej3vJ_z1SovFY8Hal4s7tjYxkjYMYtUa7DaQUwKTPPYVSsJYYpw1dWQ4ARtZXnvsCx764C0p9yllpBBXWzy_YCw"/>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-label-lg text-on-surface truncate">Ayam Pop Spesial</span>
<span class="font-body-sm text-body-sm text-[#15803D]">Tersedia • 45 Porsi</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" onchange="toggleMenuStock(this, 'Ayam Pop Spesial')" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<!-- Item 2: Rendang Darek -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Rendang daging sapi hitam pekat khas Darek Payakumbuh berlumur bumbu rempah kelapa berminyak berkilau diatas piring keramik tradisional" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCL7MGbewbCO9vZCnqnfplA4mUiSilXOt7geAQc2tUFBdRQfVHUEJQBCABV6ktdLkqpRdaLL7lCRhzpWqyQOEmRKcoouyAXcI9_D3HYAwLuGACzJwGeTghdgnXSqzXSL64y4cU_KJpKqw0Zfuge4wS35kkrpcdqnDuPN0d5PzQ-93TMXSrYia3GTB4KerLYWpz5ILebiE5KFPP6ifqYeMps_2xAoXPT2zMHKe4WbR4HOgUToG0fbLeLNg"/>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-label-lg text-on-surface truncate">Rendang Darek Asli</span>
<span class="font-body-sm text-body-sm text-[#15803D]">Tersedia • 20 Porsi</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" onchange="toggleMenuStock(this, 'Rendang Darek Asli')" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<!-- Item 3: Gulai Kepala Kakap (Stok Menipis) -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Gulai kepala ikan kakap merah besar berkuah santan kental kuning keemasan kaya belimbing wuluh dan daun ruku-ruku khas pesisir Padang" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAmN4UU9hkJPL4vBu3JQcttx0BArotP7whXhhYmqTBc3bckQ-s5jXN7DJdMINKHQegQWaPfgJoNvhN5nwxcPwRFyZ4dAjm6jmJ2G5vpBu7xPvlkBAr8-u63HX6_wkfjCzFXJPCvjTFKfDAZybpycx7mLBWAfieXhGh1zWB2D1d1xVrMUiYmX4kP4miybzADBKciOWXGqY23WRF2-aYSeueKqT0-9s3O5WXOlSX--3LsP6yt8kJ-yJEZ9w"/>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-label-lg text-on-surface truncate">Gulai Kepala Kakap</span>
<span class="font-body-sm text-body-sm text-error font-medium">Stok Menipis • Sisa 4 Porsi</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" onchange="toggleMenuStock(this, 'Gulai Kepala Kakap')" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<!-- Item 4: Dendeng Batokok -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Dendeng batokok daging pipih bakar dengan lumuran cabai hijau kasar lado mudo dan minyak kelapa wangi khas Minangkabau" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDw6Lds8211n5VUt7SqoESSoO3HumhBiY3kdjy7jReOtjsT-_fiZ8L5SC3A38xKZp-TIfVHbIh9DiOIwxdXkka6GcoZO360gGVzOACw-VcP7PVe_q5rnNqIUfC8p57C3LUHDIXkfWyPkfBOZY5o6nnKeAml_vQpGqkYFk9Xvpl1tJIa2wzjWTM_F0sTsjpUBuzYDfa7-PIFMaQO_9SKSHdBoTcoN7lRn_Vp4ngirrGOXv3ULPj9_R-X_w"/>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-label-lg text-on-surface truncate">Dendeng Batokok Lado Hijau</span>
<span class="font-body-sm text-body-sm text-[#15803D]">Tersedia • 32 Porsi</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" onchange="toggleMenuStock(this, 'Dendeng Batokok Lado Hijau')" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<!-- Item 5: Es Tebak -->
<div class="p-2.5 rounded-lg bg-surface-container-low flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-10 h-10 rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Semangkuk es tebak segar khas Padang dengan cendol putih tepung beras, tapai singkong, kolang kaling, es serut dan sirup merah merekah" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUt8x7-W6Os9Z9HjzwpXyH8iMUu5DMDcJMfYxfWbae_rJnKmjFgS8R2rdi1GFqxQxuAMwgunjs8fSYmY52TRFppRDNs0PGaOe7XgVM_FQaPUVz9ypCGl1wJrHEA2zpMKAgCUcdHuEy0gwrLnh7FK6qHtgMOM4uh3Om4vR9bylmEOG1DNCSETLrMosugL4aufS-9MW8Q6opNIrbxS0kpQsmhOS7xHvTp5sbcGv0Z-YqGyu-LSdoIiToBg"/>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-label-lg text-on-surface truncate">Es Tebak Sirup Merah</span>
<span class="font-body-sm text-body-sm text-[#15803D]">Tersedia • Siap Sajir</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" onchange="toggleMenuStock(this, 'Es Tebak Sirup Merah')" type="checkbox"/>
<div class="w-9 h-5 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
</div>
<button class="w-full mt-2 py-2 rounded-lg bg-surface-container text-on-surface font-label-lg text-label-md hover:bg-surface-container-high transition-all flex items-center justify-center gap-1" type="button">
<span>Kelola Semua 48 Menu</span>
<span class="material-symbols-outlined text-[16px]">menu_book</span>
</button>
</div>
<!-- Widget 2: Ulasan Pengunjung Terbaru (Feed Preview) -->
<div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">rate_review</span>
<h3 class="font-title-md text-title-md text-on-surface">Ulasan Pengunjung Terbaru</h3>
</div>
<span class="material-symbols-outlined text-outline text-[18px]">more_horiz</span>
</div>
<!-- Single Review Item Card -->
<div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center font-bold text-label-caps">
                AD
              </div>
<div class="flex flex-col">
<span class="font-title-md text-label-md text-on-surface">Angga Darmawan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Wisatawan Jakarta • Kemarin</span>
</div>
</div>
<div class="flex items-center text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface italic leading-relaxed">
            “Ayam pop RM Selamat luar biasa empuk dan sambalado petainya juara! Sistem booking meja lewat RuangPadang sangat lancar tanpa antre panjang.”
          </p>
<div class="flex items-center justify-between pt-1 text-body-sm text-body-sm">
<span class="text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span>
              Booking Terverifikasi
            </span>
<button class="text-primary font-label-md text-label-md hover:underline" type="button">
              Balas Ulasan
            </button>
</div>
</div>
</div>
<!-- Widget 3: Layanan Pemkot Padang & Bantuan Siaga -->
<div class="rounded-xl bg-primary p-space-md text-on-primary shadow-sm flex flex-col gap-space-sm relative overflow-hidden">
<div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-primary-container/60 blur-xl pointer-events-none"></div>
<div class="flex items-start justify-between relative z-10">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-fixed text-[24px]">verified</span>
<span class="font-label-caps text-label-caps text-primary-fixed uppercase tracking-wider">Program Dinas Kota</span>
</div>
<span class="px-2 py-0.5 rounded-full bg-primary-container text-primary-fixed font-label-caps text-label-caps">2025</span>
</div>
<div class="relative z-10">
<h4 class="font-title-md text-headline-sm text-on-primary leading-snug">
            Fasilitasi Sertifikasi Halal Gratis 2025
          </h4>
<p class="font-body-sm text-body-sm text-primary-fixed mt-1 leading-relaxed">
            Dinas Koperasi &amp; UMKM Kota Padang membuka pendampingan pembaruan sertifikat halal berkala untuk mitra kuliner pusaka.
          </p>
</div>
<div class="pt-2 flex flex-col gap-2 relative z-10">
<a class="w-full py-2 px-3 rounded-lg bg-secondary-container text-on-secondary-fixed text-center font-label-lg text-label-md hover:brightness-95 transition-all shadow-sm" href="#">
            Daftar Sosialisasi di MPP
          </a>
<div class="flex items-center justify-between text-body-sm text-primary-fixed pt-1">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">call</span>
              Padang Siaga: <b>112</b>
</span>
<a class="hover:underline text-on-primary flex items-center gap-1 font-label-md text-label-md" href="#">
<span>CS Mitra WA</span>
<span class="material-symbols-outlined text-[14px]">open_in_new</span>
</a>
</div>
</div>
</div>
</section>
</div>
</div>
<script>
  // Live toggle for outlet status switch
  function toggleOutletStatus() {
    const thumb = document.getElementById('status-toggle-thumb');
    const btn = document.getElementById('status-toggle-btn');
    const indicator = document.getElementById('status-indicator');
    const title = document.getElementById('status-title');
    const sub = document.getElementById('status-subtitle');

    const isOpen = thumb.classList.contains('translate-x-6');

    if (isOpen) {
      // Switch to Closed / Tutup Sementara
      thumb.classList.remove('translate-x-6');
      thumb.classList.add('translate-x-0');
      btn.classList.remove('bg-primary');
      btn.classList.add('bg-outline');
      indicator.classList.remove('bg-[#15803D]');
      indicator.classList.add('bg-error');
      indicator.classList.remove('animate-pulse');
      title.innerText = 'Gerai Tutup Sementara';
      sub.innerText = 'Tidak Menerima Reservasi Baru';
    } else {
      // Switch back to Open
      thumb.classList.remove('translate-x-0');
      thumb.classList.add('translate-x-6');
      btn.classList.remove('bg-outline');
      btn.classList.add('bg-primary');
      indicator.classList.add('bg-[#15803D]');
      indicator.classList.remove('bg-error');
      indicator.classList.add('animate-pulse');
      title.innerText = 'Gerai Buka & Siap Hidang';
      sub.innerText = 'Menerima Reservasi Meja';
    }
  }

  // Confirm booking quick-action
  function confirmReservation(btnEl, bookingId, guestName) {
    const parentRow = btnEl.closest('tr');
    const statusCell = parentRow.querySelector('td:nth-child(5)');

    // Animate change
    statusCell.innerHTML = `
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps font-bold">
        <span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
        Terkonfirmasi
      </span>
    `;

    btnEl.parentElement.innerHTML = `
      <span class="font-body-sm text-body-sm text-[#15803D] flex items-center justify-end gap-1">
        <span class="material-symbols-outlined text-[16px]">done_all</span> Terkirim WA
      </span>
    `;
  }

  // Stock toggle notification
  function toggleMenuStock(checkbox, menuName) {
    const statusText = checkbox.checked ? 'diaktifkan (Tersedia)' : 'dinonaktifkan (Habis)';
    console.log(`Menu [${menuName}] stok ${statusText}`);
  }

  // Filter tabs visual interactive state
  document.querySelectorAll('.tab-filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.tab-filter-btn').forEach(b => {
        b.classList.remove('bg-surface-container-lowest', 'text-on-surface', 'shadow-xs');
        b.classList.add('text-on-surface-variant');
      });
      this.classList.add('bg-surface-container-lowest', 'text-on-surface', 'shadow-xs');
      this.classList.remove('text-on-surface-variant');
    });
  });
</script></main></div></body>

@endsection
