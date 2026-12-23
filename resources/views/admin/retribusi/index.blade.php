@extends('layouts.dashboard')

@section('title', 'Monitoring Retribusi & E-Ticketing')

@section('content')
<div class="flex flex-col w-full gap-space-lg">
<!-- BREADCRUMBS -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span class="hover:text-primary transition-colors cursor-pointer">Super Admin</span>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Bapenda &amp; Disparbud</span>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<span class="text-primary font-headline-sm text-label-md">Monitoring Retribusi &amp; E-Ticketing PAD</span>
</nav>
<!-- DASHBOARD HEADER -->

<div class="flex flex-col gap-space-xs max-w-3xl">
<div class="flex items-center gap-space-xs">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-caps font-label-caps bg-secondary-fixed text-on-secondary-fixed uppercase tracking-wider">
          Live Gateway Host Bank Nagari
        </span>
<span class="inline-flex items-center px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container-high text-on-surface-variant">
          Pembaruan Otomatis: 15s
        </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
        Monitoring Retribusi Wisata &amp; E-Ticketing PAD Kota Padang
      </h1>
<p class="font-body-md text-body-md text-on-surface-variant">
        Pusat Rekonsiliasi Realtime Pendapatan Tiket Event Budaya, Destinasi Wisata Cagar Budaya, &amp; Pajak Restoran Daerah Terpadu Bapenda.
      </p>
</div>
<!-- FILTER & ACTIONS -->
<div class="flex flex-col sm:flex-row sm:items-center gap-space-sm flex-shrink-0">
<div class="relative">
<select class="appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md pl-3.5 pr-8 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer shadow-sm">
<option>Hari Ini (Live)</option>
<option selected="">Bulan Ini (Oktober 2025)</option>
<option>Kuartal 3 2025</option>
<option>Year-to-Date (YTD 2025)</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
</div>
<div class="flex items-center gap-space-xs">
<button class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-all font-label-md text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px] text-primary">account_balance_wallet</span>
<span>Audit Nagari</span>
</button>
<button class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-all font-label-md text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Ekspor BPK &amp; Bapenda</span>
</button>
</div>
</div>

<!-- 5 KARTU METRIK UTAMA PAD -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md">
<!-- Card 1: Total Penerimaan -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute -right-3 -top-3 w-16 h-16 bg-primary-container/10 rounded-full blur-xl pointer-events-none"></div>
<div class="flex items-center justify-between gap-space-xs mb-space-sm">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Total PAD Wisata</span>
<span class="material-symbols-outlined text-primary-container text-[20px]">payments</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-tight">Rp 2.845.600.000</div>
<div class="flex items-center gap-1 mt-1 text-label-md font-label-md text-on-surface-variant">
<span class="inline-flex items-center text-primary-container font-headline-sm">
<span class="material-symbols-outlined text-[16px]">arrow_upward</span>104.2%
          </span>
<span>dari target bulanan</span>
</div>
</div>
<div class="w-full bg-surface-container-highest h-1 rounded-full mt-3 overflow-hidden">
<div class="bg-primary-container h-full rounded-full" style="width: 100%;"></div>
</div>
</div>
<!-- Card 2: E-Tiket Event Budaya -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between gap-space-xs mb-space-sm">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Tiket Event Budaya</span>
<span class="material-symbols-outlined text-secondary text-[20px]">festival</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-tight">Rp 1.120.450.000</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 truncate">
          Siti Nurbaya &amp; Dragon Boat
        </p>
</div>
<div class="flex items-center gap-1.5 mt-2">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-secondary-fixed text-on-secondary-fixed">
          39.4% Porsi PAD
        </span>
</div>
</div>
<!-- Card 3: Tiket Masuk Destinasi -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between gap-space-xs mb-space-sm">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Retribusi Destinasi</span>
<span class="material-symbols-outlined text-primary text-[20px]">landscape</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-tight">Rp 845.200.000</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 truncate">
          Air Manis &amp; Puncak G. Padang
        </p>
</div>
<div class="flex items-center gap-1.5 mt-2">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container text-on-surface-variant">
          6 Gate Aktif
        </span>
</div>
</div>
<!-- Card 4: Pajak Restoran PB1 10% -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between gap-space-xs mb-space-sm">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Pajak Restoran PB1</span>
<span class="material-symbols-outlined text-outline text-[20px]">restaurant</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-tight">Rp 879.950.000</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 truncate">
          Integrasi POS &amp; Kasir QRIS
        </p>
</div>
<div class="flex items-center gap-1.5 mt-2">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container-high text-on-surface">
          142 Merchant Aktif
        </span>
</div>
</div>
<!-- Card 5: Adopsi Non-Tunai -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between gap-space-xs mb-space-sm">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Adopsi Non-Tunai</span>
<span class="material-symbols-outlined text-primary-container text-[20px]">qr_code_2</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-tight">94.6%</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 truncate">
          Bank Nagari QRIS &amp; VA Resmi
        </p>
</div>
<div class="flex items-center gap-1 mt-2 text-label-caps font-label-caps text-primary-container">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
        Zero Cash Leakage Policy
      </div>
</div>
</section>
<!-- MAIN TWO-COLUMN DASHBOARD SECTION -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- LEFT 8 COLUMNS: Capaian Target & Live Feed E-Ticketing -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- KOMPARASI CAPAIAN TARGET PAD PER DESTINASI & EVENT -->
<section class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs pb-space-sm border-b border-surface-container-high">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Capaian Target PAD Berdasarkan Sektor</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Realtime progress penerimaan terhadap RKPD Disparbud TA 2025</p>
</div>
<div class="flex items-center gap-2">
<span class="flex items-center gap-1 font-label-caps text-label-caps text-on-surface-variant">
<span class="w-2.5 h-2.5 rounded-sm bg-primary-container"></span> Realisasi
            </span>
<span class="flex items-center gap-1 font-label-caps text-label-caps text-on-surface-variant">
<span class="w-2.5 h-2.5 rounded-sm bg-surface-container-highest"></span> Sisa Target
            </span>
</div>
</div>
<div class="flex flex-col gap-space-md">
<!-- Item 1: Festival Siti Nurbaya -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between text-label-md font-label-md">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Festival Siti Nurbaya 2025</span>
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-secondary-fixed text-on-secondary-fixed font-bold">115.0% Melampaui</span>
</div>
<div class="text-right">
<span class="text-on-surface font-title-md">Rp 920.000.000</span>
<span class="text-on-surface-variant font-body-sm"> / Rp 800 Jt</span>
</div>
</div>
<div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden flex">
<div class="bg-primary-container h-full rounded-full transition-all duration-500" style="width: 100%;"></div>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm text-on-surface-variant">
<span>Gate: Kawasan Batang Arau &amp; Plaza Muaro</span>
<span class="text-primary-container font-medium">+Rp 120 Jt Surplus Penerimaan</span>
</div>
</div>
<!-- Item 2: Pantai Air Manis & Malin Kundang -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between text-label-md font-label-md">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Pantai Air Manis &amp; Batu Malin Kundang</span>
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container text-on-surface font-bold">107.0%</span>
</div>
<div class="text-right">
<span class="text-on-surface font-title-md">Rp 535.000.000</span>
<span class="text-on-surface-variant font-body-sm"> / Rp 500 Jt</span>
</div>
</div>
<div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full transition-all duration-500" style="width: 100%;"></div>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm text-on-surface-variant">
<span>Pos Retribusi Otomatis Gerbang Timur &amp; Barat</span>
<span>42.800 Wisatawan Tiket Terverifikasi</span>
</div>
</div>
<!-- Item 3: Puncak Gunung Padang & Jembatan Siti Nurbaya -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between text-label-md font-label-md">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Gunung Padang &amp; Jembatan Siti Nurbaya</span>
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container-low text-on-surface-variant">88.5% On Track</span>
</div>
<div class="text-right">
<span class="text-on-surface font-title-md">Rp 310.000.000</span>
<span class="text-on-surface-variant font-body-sm"> / Rp 350 Jt</span>
</div>
</div>
<div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full transition-all duration-500" style="width: 88.5%;"></div>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm text-on-surface-variant">
<span>Turnstile Gate Cagar Budaya Makam Siti Nurbaya</span>
<span>Kurang Rp 40.000.000 untuk target</span>
</div>
</div>
<!-- Item 4: Padang International Dragon Boat 2025 -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between text-label-md font-label-md">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface">Padang International Dragon Boat 2025</span>
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-secondary-fixed-dim/40 text-on-secondary-fixed">50.0% Early Bird</span>
</div>
<div class="text-right">
<span class="text-on-surface font-title-md">Rp 200.000.000</span>
<span class="text-on-surface-variant font-body-sm"> / Rp 400 Jt</span>
</div>
</div>
<div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden">
<div class="bg-secondary h-full rounded-full transition-all duration-500" style="width: 50%;"></div>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm text-on-surface-variant">
<span>Tribun VIP &amp; Hospitality Package (Banjir Kanal GOR H. Agus Salim)</span>
<span>Penjualan reguler H-14 sedang dibuka</span>
</div>
</div>
</div>
</section>
<!-- FEED TRANSAKSI & VALIDASI GATE E-TICKETING TERKINI -->
<section class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div>
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Feed Validasi E-Ticketing &amp; Retribusi Live</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Log transaksi terenkripsi masuk secara instan via Turnstile QRIS Bank Nagari</p>
</div>
<div class="flex items-center gap-space-xs">
<button class="px-3 py-1.5 rounded-md bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md inline-flex items-center gap-1 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">filter_list</span> Filter Gate
            </button>
<button class="px-3 py-1.5 rounded-md bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md inline-flex items-center gap-1 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">refresh</span> Refresh
            </button>
</div>
</div>
<!-- TABEL DATA RETRIBUSI REALTIME -->
<div class="w-full overflow-x-auto rounded-lg">
<table class="w-full text-left border-collapse min-w-[760px]">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
<th class="py-3 px-3">Kode Transaksi</th>
<th class="py-3 px-3">Waktu</th>
<th class="py-3 px-3">Objek / Event</th>
<th class="py-3 px-3">Kategori</th>
<th class="py-3 px-3 text-center">Jml</th>
<th class="py-3 px-3 text-right">Total Retribusi</th>
<th class="py-3 px-3">Metode Gateway</th>
<th class="py-3 px-3 text-center">Status Gate</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/70 transition-colors">
<td class="py-3.5 px-3 font-title-md text-primary-container">#RP-BOOK-94021</td>
<td class="py-3.5 px-3 text-on-surface-variant whitespace-nowrap">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-outline text-[14px]">schedule</span>
<span>3 Menit lalu</span>
</div>
</td>
<td class="py-3.5 px-3 font-title-md max-w-[200px] truncate">
                  Festival Siti Nurbaya 2025
                </td>
<td class="py-3.5 px-3">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-secondary-fixed text-on-secondary-fixed">
                    VIP Grand Cultural Pass
                  </span>
</td>
<td class="py-3.5 px-3 text-center font-title-md">2 Tiket</td>
<td class="py-3.5 px-3 text-right font-title-md text-on-surface">Rp 50.000</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md">QRIS Nagari</span>
</div>
</td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-caps font-label-caps bg-surface-container-highest text-on-surface font-semibold">
<span class="material-symbols-outlined text-[14px] text-primary">login</span>
                    Gate 2 Masuk
                  </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/70 transition-colors">
<td class="py-3.5 px-3 font-title-md text-primary-container">#RP-BOOK-94018</td>
<td class="py-3.5 px-3 text-on-surface-variant whitespace-nowrap">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-outline text-[14px]">schedule</span>
<span>8 Menit lalu</span>
</div>
</td>
<td class="py-3.5 px-3 font-title-md max-w-[200px] truncate">
                  Pantai Air Manis &amp; Batu Malin Kundang
                </td>
<td class="py-3.5 px-3">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container-high text-on-surface-variant">
                    Wisatawan Domestik
                  </span>
</td>
<td class="py-3.5 px-3 text-center font-title-md">4 Org + Parkir</td>
<td class="py-3.5 px-3 text-right font-title-md text-on-surface">Rp 45.000</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-outline"></span>
<span class="font-label-md text-label-md">QRIS Tapcash</span>
</div>
</td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-caps font-label-caps bg-surface-container-high text-on-surface">
<span class="material-symbols-outlined text-[14px] text-outline">verified_user</span>
                    Terverifikasi
                  </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/70 transition-colors">
<td class="py-3.5 px-3 font-title-md text-primary-container">#RP-BOOK-94012</td>
<td class="py-3.5 px-3 text-on-surface-variant whitespace-nowrap">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-outline text-[14px]">schedule</span>
<span>15 Menit lalu</span>
</div>
</td>
<td class="py-3.5 px-3 font-title-md max-w-[200px] truncate">
                  Trekking Puncak Gunung Padang
                </td>
<td class="py-3.5 px-3">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-surface-container-high text-on-surface-variant">
                    Tiket Edukasi Alam
                  </span>
</td>
<td class="py-3.5 px-3 text-center font-title-md">3 Tiket</td>
<td class="py-3.5 px-3 text-right font-title-md text-on-surface">Rp 30.000</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md">QRIS Nagari</span>
</div>
</td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-caps font-label-caps bg-surface-container-highest text-on-surface font-semibold">
<span class="material-symbols-outlined text-[14px] text-primary">sensor_door</span>
                    Turnstile OK
                  </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/70 transition-colors">
<td class="py-3.5 px-3 font-title-md text-primary-container">#RP-BOOK-94005</td>
<td class="py-3.5 px-3 text-on-surface-variant whitespace-nowrap">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-outline text-[14px]">schedule</span>
<span>22 Menit lalu</span>
</div>
</td>
<td class="py-3.5 px-3 font-title-md max-w-[200px] truncate">
                  RM Selamat (PB1 Restoran 10%)
                </td>
<td class="py-3.5 px-3">
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-primary-fixed text-on-primary-fixed">
                    Pajak Meja Kasir
                  </span>
</td>
<td class="py-3.5 px-3 text-center font-title-md">1 Struk</td>
<td class="py-3.5 px-3 text-right font-title-md text-on-surface">Rp 148.000</td>
<td class="py-3.5 px-3">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-primary-container"></span>
<span class="font-label-md text-label-md">Auto E-PAD</span>
</div>
</td>
<td class="py-3.5 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-caps font-label-caps bg-surface-container-highest text-on-surface font-semibold">
<span class="material-symbols-outlined text-[14px] text-primary">sync</span>
                    Kasda Sinkron
                  </span>
</td>
</tr>
</tbody>
</table>
</div>
<div class="flex items-center justify-between pt-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span>Menampilkan 4 dari 1.842 transaksi hari ini</span>
<a class="text-primary-container font-label-md text-label-md hover:underline inline-flex items-center gap-1" href="#">
            Lihat Rekonsiliasi Buku Kas Umum (BKU) <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</section>
</div>
<!-- RIGHT 4 COLUMNS: SIDEBAR PENGAWASAN & AUDIT BAPENDA -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- STATUS KAS DAERAH BANK NAGARI -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary-container font-bold">
<span class="material-symbols-outlined text-[20px]">account_balance</span>
</span>
<div>
<h3 class="font-headline-sm text-title-md text-on-surface">Kas Daerah Bank Nagari</h3>
<p class="font-label-caps text-label-caps text-on-surface-variant">H+0 Settlement Terkunci</p>
</div>
</div>
<span class="px-2 py-0.5 rounded-full text-label-caps font-label-caps bg-secondary-fixed text-on-secondary-fixed">
            Live Host
          </span>
</div>
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-space-xs">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Rekening Penampung Kasda</span>
<div class="flex items-center justify-between">
<span class="font-title-md text-title-md text-on-surface tracking-wide">0100.0210.0001-9</span>
<button class="text-primary-container hover:text-primary p-1 rounded hover:bg-surface-container transition-colors" title="Salin No. Rekening" type="button">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">a.n Bapenda Kota Padang (Penerimaan PAD Wisata)</span>
</div>
<div class="flex flex-col gap-2">
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Penyaluran Otomatis Hari Ini:</span>
<span class="font-title-md text-on-surface">Rp 128.450.000</span>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Status Kliring BI-FAST / Nagari:</span>
<span class="text-primary font-medium">100% Berhasil (0 Pending)</span>
</div>
<div class="flex justify-between items-center text-body-sm font-body-sm">
<span class="text-on-surface-variant">Waktu Rekonsiliasi Terakhir:</span>
<span class="text-on-surface">14:32:05 WIB</span>
</div>
</div>
</div>
<!-- TURNSTILE & HARDWARE GATE GATEWAY KONTROL -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-title-md text-on-surface">Gate &amp; Turnstile Destinasi</h3>
<span class="font-label-caps text-label-caps text-on-surface-variant">6/6 Online</span>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Gate Item 1 -->
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
<div>
<p class="font-title-md text-label-lg text-on-surface">Gate 1 &amp; 2 Pantai Air Manis</p>
<p class="font-body-sm text-label-md text-on-surface-variant">RFID / QR Dynamic Scanner</p>
</div>
</div>
<span class="font-label-caps text-label-caps text-primary-container">99.9% Uptime</span>
</div>
<!-- Gate Item 2 -->
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
<div>
<p class="font-title-md text-label-lg text-on-surface">Turnstile Puncak Siti Nurbaya</p>
<p class="font-body-sm text-label-md text-on-surface-variant">Solar Cellular Gateway</p>
</div>
</div>
<span class="font-label-caps text-label-caps text-primary-container">Normal</span>
</div>
<!-- Gate Item 3 -->
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5">
<span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
<div>
<p class="font-title-md text-label-lg text-on-surface">Gate Dermaga Muaro Padang</p>
<p class="font-body-sm text-label-md text-on-surface-variant">Barrier Gate E-Ticketing</p>
</div>
</div>
<span class="font-label-caps text-label-caps text-primary-container">Normal</span>
</div>
</div>
<!-- AI AUDIT ANOMALI KEBOCORAN RETRIBUSI -->
<div class="p-space-md bg-surface-container-low rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary-container text-[20px]">shield</span>
<span class="font-title-md text-title-md text-on-surface">Audit AI Anti-Kebocoran</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Sistem mendeteksi <strong>0 Indikasi Kebocoran</strong> atau duplikasi tiket fisik. Seluruh kupon terdaftar pada ledger dinamis Bapenda.
          </p>
<div class="flex items-center gap-2 mt-1 text-label-caps font-label-caps text-primary">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Algoritma Turnstile Validation Berjalan Optimal</span>
</div>
</div>
</div>
<!-- AKSI PENGIRIMAN LAPORAN PIMPINAN (WALIKOTA) -->
<div class="bg-primary-container text-on-primary p-space-lg rounded-xl shadow-md flex flex-col gap-space-sm relative overflow-hidden">
<div class="absolute -right-6 -bottom-6 w-32 h-32 bg-primary/20 rounded-full blur-2xl pointer-events-none"></div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-fixed text-[24px]">send</span>
<span class="font-headline-sm text-title-md text-on-primary">Disposisi &amp; Pelaporan Pimpinan</span>
</div>
<p class="font-body-sm text-body-sm text-on-primary/80">
          Kirimkan ringkasan analitik penerimaan PAD harian otomatis ke WhatsApp Walikota, Sekretaris Daerah, dan Kepala Bapenda Kota Padang.
        </p>
<button class="w-full mt-2 py-3 px-4 rounded-lg bg-surface-container-lowest text-primary-container hover:bg-surface-container transition-all font-title-md text-label-lg shadow-sm flex items-center justify-center gap-2" type="button">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>Kirim Ringkasan ke Walikota (WA)</span>
</button>
</div>
</aside>
</div>
</div></div>

    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
@endsection
