@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Top Utility Context & Breadcrumbs -->
<section class="w-full bg-surface-container-low/70 backdrop-blur-sm py-space-sm shadow-sm">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" data-path="laporan-warga" href="#">Laporan Warga</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="text-on-surface">Lacak Status Aduan</span>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="font-bold text-primary tracking-wide">#RP-ADU-2025-0849</span>
</nav>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="inline-block w-2 h-2 rounded-full bg-secondary animate-ping"></span>
<span>Sinkronisasi Terbuka: Transparansi Sipil Kota Padang</span>
</div>
</div>
</section>
<!-- Quick Tracking Search & Status Bar -->
<section class="w-full bg-surface-container-lowest shadow-sm">
<div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-space-md">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<form class="flex-1 max-w-2xl flex flex-col sm:flex-row items-stretch gap-space-xs" onsubmit="event.preventDefault();">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-low text-on-surface font-label-lg text-label-lg rounded-lg focus:outline-none focus:bg-surface-container transition-all" placeholder="Masukkan nomor tiket atau No. Handphone..." type="text" value="RP-ADU-2025-0849"/>
</div>
<button class="h-11 px-6 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg hover:bg-primary transition-all flex items-center justify-center gap-space-xs shadow-sm active:scale-[0.98]" type="submit">
<span class="material-symbols-outlined text-[18px]">manage_search</span>
<span>Cari Tiket</span>
</button>
</form>
<!-- Live Status Flag -->
<div class="flex items-center gap-space-sm bg-surface-container-low px-4 py-2 rounded-xl">
<div class="relative flex items-center justify-center">
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<span class="absolute w-3 h-3 rounded-full bg-secondary animate-ping opacity-75"></span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase text-on-secondary-container tracking-wider">Status Pemrosesan</span>
<span class="font-title-md text-title-md text-on-surface font-bold">Dalam Pengerjaan (In Progress)</span>
</div>
</div>
</div>
</div>
</section>
<!-- Main Container -->
<main class="w-full max-w-[1280px] mx-auto px-6 lg:px-margin py-space-lg flex flex-col gap-space-lg">
<!-- Primary Hero Card: Report Abstract & Dynamic Stepper -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-6 lg:p-space-lg flex flex-col gap-space-lg relative overflow-hidden">
<!-- Decorative Gonjong Subtle Watermark -->
<div class="absolute -right-12 -top-12 opacity-5 pointer-events-none text-primary">
<svg fill="currentColor" height="220" viewbox="0 0 200 200" width="220">
<path d="M100 0 L140 70 L200 80 L150 120 L160 180 L100 150 L40 180 L50 120 L0 80 L60 70 Z"></path>
</svg>
</div>
<!-- Top Row Header & Quick Tags -->
<div class="flex flex-col lg:flex-row lg:items-start justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-4xl">
<div class="flex flex-wrap items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps uppercase tracking-wider">
              Prioritas Tinggi
            </span>
<span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase tracking-wider">
              Infrastruktur Publik
            </span>
<span class="text-on-surface-variant font-body-sm text-body-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
              ID Tiket Terdaftar Resmi
            </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold leading-tight pt-1">
            Perbaikan Lampu PJU &amp; Trotoar Ambles di Kawasan Wisata Pantai Padang (Taplau Dekat Monumen Merpati Perdamaian)
          </h1>
<p class="font-body-md text-body-md text-on-surface-variant">
            Aduan kerusakan trotoar tepi pantai akibat abrasi air pasang dan penerangan jalan umum (PJU) padam yang membahayakan kenyamanan wisatawan malam hari.
          </p>
</div>
<!-- SLA Mini Monitor -->
<div class="flex lg:flex-col items-center lg:items-end justify-between gap-2 p-4 bg-surface-container-low rounded-xl min-w-[220px]">
<div class="flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-[20px]">timer</span>
<span class="font-label-caps text-label-caps uppercase font-bold">Target SLA Respon</span>
</div>
<div class="text-right">
<span class="font-headline-sm text-headline-sm font-bold text-primary">06:15:32</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tersisa dari batas 24 Jam</p>
</div>
</div>
</div>
<!-- Key Metadata Info Bar -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-surface-container rounded-xl">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tanggal Laporan</span>
<span class="font-title-md text-title-md text-on-surface font-semibold">14 Feb 2025, 08:30 WIB</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kategori Wilayah</span>
<span class="font-title-md text-title-md text-on-surface font-semibold">Kecamatan Padang Barat</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Dinas Terkait (PIC)</span>
<span class="font-title-md text-title-md text-on-surface font-semibold">Dinas PUPR &amp; Dishub Padang</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Pelapor</span>
<span class="font-title-md text-title-md text-on-surface font-semibold flex items-center gap-1">
            Rahmad K.
            <span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
</span>
</div>
</div>
<!-- Horizontal 4-Stage Stepper -->
<div class="w-full pt-2">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 relative">
<!-- Step 1 -->
<div class="flex flex-col gap-2 p-3 rounded-lg bg-surface-container-low transition-all">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-label-md">
<span class="material-symbols-outlined text-[16px]">check</span>
</span>
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Tahap 1 • Selesai</span>
</div>
<p class="font-title-md text-title-md text-on-surface font-semibold">Verifikasi Admin</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Laporan tervalidasi via sistem AI</span>
</div>
<!-- Step 2 -->
<div class="flex flex-col gap-2 p-3 rounded-lg bg-surface-container-low transition-all">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-label-md">
<span class="material-symbols-outlined text-[16px]">check</span>
</span>
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Tahap 2 • Selesai</span>
</div>
<p class="font-title-md text-title-md text-on-surface font-semibold">Disposisi Instansi</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Surat tugas dikirim ke Dinas PUPR</span>
</div>
<!-- Step 3 (Active) -->
<div class="flex flex-col gap-2 p-3 rounded-lg bg-primary-fixed text-on-primary-fixed shadow-sm transform lg:-translate-y-1 transition-all">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-label-md">
<span class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span>
</span>
<span class="font-label-caps text-label-caps text-primary font-bold uppercase">Tahap 3 • Sedang Berjalan</span>
</div>
</div>
<p class="font-title-md text-title-md text-on-primary-fixed font-bold">Penanganan Lapangan</p>
<span class="font-body-sm text-body-sm text-on-primary-fixed-variant">Alat berat &amp; teknisi bekerja di lokasi</span>
</div>
<!-- Step 4 -->
<div class="flex flex-col gap-2 p-3 rounded-lg bg-surface-container-low opacity-60">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold text-label-md">
                4
              </span>
<span class="font-label-caps text-label-caps text-on-surface-variant font-bold uppercase">Tahap 4 • Menunggu</span>
</div>
<p class="font-title-md text-title-md text-on-surface font-semibold">Tuntas &amp; Uji Fungsi</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Konfirmasi perbaikan dari pelapor</span>
</div>
</div>
</div>
</div>
<!-- 2 Columns Body Section: 8 cols (Timeline + Evidence) & 4 cols (Map + Technician + Feedback) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Column (8 cols): Progress History & Visual Evidence -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Interactive Progress Timeline Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">history_toggle_off</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Kronologi &amp; Riwayat Tindak Lanjut</h2>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md">
              4 Catatan Status
            </span>
</div>
<div class="relative pl-6 space-y-6 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-surface-container-highest">
<!-- Log Item 4 (Most Recent) -->
<div class="relative flex flex-col gap-1">
<span class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[14px]">construction</span>
</span>
<div class="flex flex-wrap items-center justify-between gap-2">
<span class="font-title-md text-title-md font-bold text-primary">Tindakan Lapangan Sedang Berlangsung</span>
<span class="font-label-md text-label-md text-on-surface-variant">14 Feb 2025, 13:45 WIB</span>
</div>
<p class="font-body-md text-body-md text-on-surface">
                Tim UPTD Pemeliharaan Jalan &amp; Jembatan tiba di lokasi Taplau bersama 1 unit kendaraan crane Dishub dan material paving stone. Saat ini dilakukan penstabilan fondasi trotoar yang amblas dan penggantian modul panel lampu PJU.
              </p>
<div class="mt-2 p-3 bg-surface-container-low rounded-lg text-on-surface font-body-sm text-body-sm flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">info</span>
<span>Petugas di lapangan mengamankan perimeter jalur pedestrian dengan traffic cone untuk keselamatan pejalan kaki.</span>
</div>
</div>
<!-- Log Item 3 -->
<div class="relative flex flex-col gap-1">
<span class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-secondary text-on-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[14px]">send</span>
</span>
<div class="flex flex-wrap items-center justify-between gap-2">
<span class="font-title-md text-title-md font-semibold text-on-surface">Disposisi Kerja Diterbitkan (Sistem SP4N-Lapor Padang)</span>
<span class="font-label-md text-label-md text-on-surface-variant">14 Feb 2025, 10:00 WIB</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
                Surat Perintah Tugas Lapangan bernomor SPT/849/PUPR-PJ/II/2025 dialokasikan kepada Regu Reaksi Cepat 3 Kecamatan Padang Barat dengan koordinator lapangan Ir. Yulrizal, M.T.
              </p>
</div>
<!-- Log Item 2 -->
<div class="relative flex flex-col gap-1">
<span class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-[14px]">fact_check</span>
</span>
<div class="flex flex-wrap items-center justify-between gap-2">
<span class="font-title-md text-title-md font-semibold text-on-surface">Verifikasi Admin Dinas Kominfo</span>
<span class="font-label-md text-label-md text-on-surface-variant">14 Feb 2025, 09:15 WIB</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
                Laporan dinyatakan valid. Titik koordinat disinkronisasi ke GIS Smart City Kota Padang dan diklasifikasikan sebagai Jalur Utama Wisata Prioritas A-1.
              </p>
</div>
<!-- Log Item 1 -->
<div class="relative flex flex-col gap-1">
<span class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center">
<span class="material-symbols-outlined text-[14px]">check</span>
</span>
<div class="flex flex-wrap items-center justify-between gap-2">
<span class="font-title-md text-title-md font-semibold text-on-surface">Laporan Diterima dari Warga</span>
<span class="font-label-md text-label-md text-on-surface-variant">14 Feb 2025, 08:30 WIB</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
                Laporan dibuat oleh pelapor melalui aplikasi web RuangPadang dengan menyertakan dokumentasi foto dan geolokasi akurat.
              </p>
</div>
</div>
</div>
<!-- Section: Foto Bukti Komparasi Lapangan -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Bukti Komparasi Lapangan</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dokumentasi transparansi proses perbaikan dari aduan hingga hasil akhir.</p>
</div>
<span class="text-secondary font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[18px]">verified</span>
              Metadata GPS Teruji
            </span>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<!-- Photo 1: Before -->
<div class="flex flex-col gap-2">
<div class="relative rounded-lg overflow-hidden bg-surface-container group h-52">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A detailed photo of damaged and subsided sidewalk along Padang Beach Taplau near the Peace Dove Monument. Cracked paving slabs, exposed seaside sand foundation, and a leaning rusty street light pole under bright morning overcast sky. Realistic documentary municipal report style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCOA6Xo4F35mLQoAFeH00lCIdHApDvbDoL_CGpjjLUmpMJEs4yR05jF5EltvQKWdeDo4slgOuSx-eWDSjvaz5tlo-IVF0urrHTTegxJnKuWjwxELsZMcusLIJkOoCbmBot9_lnjOmQCU5nytajTPFQfPzfFlBgMSp5kpi8mmxVagNF-4M5i4Vgq-K1Vz5A6a9rXxaWpxL74jiD39FZFmV9p39BcGrF2UxNji13yCa3JhomL6EaTRVLv6g"/>
<span class="absolute top-2 left-2 px-2 py-1 rounded bg-error/90 text-on-error font-label-caps text-label-caps uppercase font-bold">
                  Aduan Awal (Before)
                </span>
<div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-2.5 text-white flex flex-col">
<span class="text-[11px] font-mono leading-tight">GPS: -0.94125, 100.35411</span>
<span class="text-[10px] text-surface-container-high opacity-90">14 Feb 2025 • 08:24 WIB</span>
</div>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Kondisi Trotoar Rusak</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Paving amblas sedalam 18 cm dekat tiang penerangan.</span>
</div>
</div>
<!-- Photo 2: In Progress -->
<div class="flex flex-col gap-2">
<div class="relative rounded-lg overflow-hidden bg-surface-container group h-52">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Indonesian municipal public works technicians wearing orange and yellow safety vests and hard hats operating on a seaside promenade in Padang. They are repairing pavement base, mixing cement, and adjusting a street lamp pole next to a utility repair truck on a sunny afternoon." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDiyGxr7HvTUB-quZSTCUdyybGGJJLhAXS_uT1RTgn70by2nVhhGj8mxKHywbPFcJmvrPj09259GZRsJLAgQS7I-f06ObeqZQhxfZxL6-AbL20hChydiwG679MX9mkDCcBYGu0VsCsfkJVO62eiztaglsFiaf0lkc8tGw2F1KlS1LMAp6e5HysblGVPvkHDEiSEgwYk3SCK9sFF9ncCT4Zlu5IoETSHhmgrerUAQcuM_f9VT7U7kIGinw"/>
<span class="absolute top-2 left-2 px-2 py-1 rounded bg-primary-container text-on-primary font-label-caps text-label-caps uppercase font-bold">
                  Tindak Lanjut (In Progress)
                </span>
<div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-2.5 text-white flex flex-col">
<span class="text-[11px] font-mono leading-tight">Regu 3 UPTD PUPR Padang</span>
<span class="text-[10px] text-surface-container-high opacity-90">14 Feb 2025 • 14:10 WIB</span>
</div>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Pengecoran &amp; Dudukan Lampu</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pemadatan pondasi batu kali dan penyambungan instalasi.</span>
</div>
</div>
<!-- Photo 3: Awaiting Result -->
<div class="flex flex-col gap-2">
<div class="h-52 rounded-lg bg-surface-container-low flex flex-col items-center justify-center p-4 text-center">
<span class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant mb-2">
<span class="material-symbols-outlined text-[24px]">hourglass_top</span>
</span>
<span class="font-title-md text-title-md text-on-surface font-semibold">Menunggu Selesai</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                  Foto serah terima hasil perbaikan akan otomatis dimuat setelah uji fungsi tim Dishub.
                </span>
<span class="mt-3 px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-caps text-label-caps uppercase">
                  Estimasi: Hari Ini 18:00 WIB
                </span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Verifikasi Tuntas (After)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Akan dipublikasikan ke portal publik secara otomatis.</span>
</div>
</div>
</div>
</div>
<!-- Section: Warga Notes & Public Interaction -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Catatan Partisipasi Warga</h2>
<span class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[18px]">forum</span>
              3 Tanggapan Publik
            </span>
</div>
<div class="space-y-4">
<!-- Comment 1 -->
<div class="p-4 bg-surface-container-low rounded-lg flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-label-sm">
                    HS
                  </div>
<span class="font-title-md text-title-md text-on-surface font-semibold">Hendra Syahputra</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant text-[11px]">Warga Purus</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">14 Feb, 09:40 WIB</span>
</div>
<p class="font-body-md text-body-md text-on-surface">
                Terima kasih sudah ditanggapi cepat oleh dinas. Sebagai pedagang di dekat monumen, lampu padam kemarin memang membuat pengunjung enggan lewat area itu karena gelap gulita.
              </p>
</div>
<!-- Comment 2 -->
<div class="p-4 bg-surface-container-low rounded-lg flex flex-col gap-2">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-label-sm">
                    FD
                  </div>
<span class="font-title-md text-title-md text-on-surface font-semibold">Fani Deswita</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant text-[11px]">Pelari Pagi Taplau</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">14 Feb, 11:15 WIB</span>
</div>
<p class="font-body-md text-body-md text-on-surface">
                Tolong kabel di tiang yang sempat terkelupas dipastikan tertutup isolator kedap air ya pak, mengingat angin laut di pantai Padang cukup kencang dan basah garam.
              </p>
</div>
</div>
<!-- Add quick contextual feedback banner -->
<div class="p-4 rounded-lg bg-surface-container flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[24px]">campaign</span>
<span class="font-body-md text-body-md text-on-surface">Punya informasi tambahan mengenai lokasi ini?</span>
</div>
<button class="px-4 py-2 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm hover:bg-surface transition-all" onclick="alert('Fitur formulir tambahan catatan telah dibuka. Silakan masukkan nomor verifikasi SMS Anda.');" type="button">
              Beri Info Tambahan
            </button>
</div>
</div>
</div>
<!-- Right Column (4 cols): Detailed Location Map, Field Unit, and Action Cards -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Detailed Location Card with Static Map Container -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[20px]">fmd_good</span>
              Titik Lokasi Pengaduan
            </h3>
<span class="font-label-caps text-label-caps uppercase text-secondary font-bold">Padang Barat</span>
</div>
<!-- Interactive-feel Map Container -->
<div class="w-full h-48 bg-cover bg-center rounded-lg shadow-inner relative overflow-hidden flex items-end justify-between p-3" data-location="Pantai Padang Taplau, Jl. Samudera, Kota Padang, Sumatera Barat" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBbYWVv7I63UYN2ZYy5jdLQ3Ud96YQvY3BNh0sVzTPcGD4Tru9ttS6DB1nwwwc5gxn_YA_YNzHCK9MciX3kl_izwSZpgCjPbC7uVdusgsB6L2WGCKOf1u18fi4DW5CHUfr_NUEBB9gv6R3TcQbh16p50WlHsJYPSZ9SftGnjZpeKllOdG9rmnEM0uxKeFxTZ_71NrslnBFFvBgouN8vIbU35QNHgLEdxpgvQA8OfiN2fV8xmis-hNnA7Q')">
<div class="bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1.5 rounded-lg shadow-sm flex items-center gap-2 text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span>Monumen Merpati Perdamaian</span>
</div>
<a class="bg-surface-container-lowest/95 p-1.5 rounded-lg text-primary shadow hover:bg-surface transition-colors" href="https://maps.google.com" rel="noopener noreferrer" target="_blank" title="Buka di Google Maps">
<span class="material-symbols-outlined text-[20px]">open_in_new</span>
</a>
</div>
<!-- Location Meta -->
<div class="space-y-2">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-on-surface-variant text-[18px] mt-0.5">near_me</span>
<p class="font-body-sm text-body-sm text-on-surface leading-relaxed">
                Jl. Samudera No. 42, Kelurahan Purus, Kecamatan Padang Barat, Kota Padang (Tepat di seberang Plaza Kuliner Pantai Cimpago).
              </p>
</div>
<div class="flex items-center justify-between pt-2 text-on-surface-variant font-label-caps text-label-caps">
<span>LAT: -0.94125° S</span>
<span>LONG: 100.35411° E</span>
<span>ELEV: 3m DPL</span>
</div>
</div>
</div>
<!-- Field Unit & Technician Profile Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h3 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[20px]">engineering</span>
              Penanggung Jawab Teknis
            </h3>
<span class="px-2 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase">
              UPTD Wilayah I
            </span>
</div>
<div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg">
<div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-headline-sm">
              Y
            </div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-bold">Ir. Yulrizal, M.T.</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kasi Drainase &amp; Jalan PUPR Padang</span>
<span class="font-label-caps text-label-caps text-secondary font-bold">NIP. 19780412 200501 1 008</span>
</div>
</div>
<div class="space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex justify-between">
<span>Regu Lapangan:</span>
<span class="font-bold text-on-surface">Regu Reaksi Cepat 3</span>
</div>
<div class="flex justify-between">
<span>Armada Diterjunkan:</span>
<span class="font-bold text-on-surface">1 Crane PJU &amp; 1 Dumptruck</span>
</div>
<div class="flex justify-between">
<span>Standar Layanan:</span>
<span class="font-bold text-secondary">SPM 24 Jam Non-Bencana</span>
</div>
</div>
<div class="pt-2">
<div class="w-full bg-surface-container rounded-full h-2 overflow-hidden">
<div class="bg-secondary h-full rounded-full w-3/4 transition-all duration-500"></div>
</div>
<div class="flex justify-between items-center pt-1 font-label-caps text-label-caps text-on-surface-variant">
<span>Progres Pengerjaan Fisik</span>
<span class="font-bold text-secondary">75%</span>
</div>
</div>
</div>
<!-- Citizen Backing & Share Module -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
<h3 class="font-title-md text-title-md text-on-surface font-bold">Dukungan &amp; Penyebaran</h3>
<div class="flex items-center justify-between p-3 bg-secondary-fixed/30 rounded-lg">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[24px]">thumb_up</span>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-bold">48 Warga</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Mendukung penyelesaian tiket ini</span>
</div>
</div>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-secondary font-label-md text-label-md shadow-sm transition-all hover:bg-surface" onclick="this.classList.toggle('bg-secondary'); this.classList.toggle('text-white');" type="button">
              + Dukung
            </button>
</div>
<!-- Share Actions -->
<div class="flex flex-col gap-2">
<span class="font-label-caps text-label-caps uppercase text-on-surface-variant">Bagikan Tautan Transparansi</span>
<div class="grid grid-cols-3 gap-2">
<button class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-label-md font-label-md transition-colors gap-1" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan tiket berhasil disalin!');" type="button">
<span class="material-symbols-outlined text-[20px]">content_copy</span>
<span>Salin</span>
</button>
<a class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-label-md font-label-md transition-colors gap-1" href="https://api.whatsapp.com/send?text=Lacak%20Laporan%20RuangPadang%20RP-ADU-2025-0849" target="_blank">
<span class="material-symbols-outlined text-[20px] text-secondary">chat</span>
<span>WhatsApp</span>
</a>
<a class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-label-md font-label-md transition-colors gap-1" href="https://twitter.com/intent/tweet?text=Memantau%20progres%20laporan%20di%20RuangPadang%20%23RP-ADU-2025-0849" target="_blank">
<span class="material-symbols-outlined text-[20px]">share</span>
<span>X / Twitter</span>
</a>
</div>
</div>
<!-- Satisfaction Rating Locked Notice -->
<div class="p-3 bg-surface-container rounded-lg flex items-center gap-2 opacity-75">
<span class="material-symbols-outlined text-outline text-[20px]">lock</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">
              Formulir Penilaian Kepuasan Terbuka setelah status tiket dinyatakan <strong>Selesai (Resolved)</strong>.
            </span>
</div>
</div>
</div>
</div>
<!-- Educational Banner & Emergency 112 Section -->
<div class="w-full bg-primary text-on-primary rounded-xl shadow-md p-6 lg:p-space-lg flex flex-col lg:flex-row items-center justify-between gap-space-lg relative overflow-hidden">
<div class="flex items-start gap-4 z-10 max-w-2xl">
<div class="w-12 h-12 rounded-xl bg-on-primary/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px] text-secondary-fixed">emergency</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary-fixed">Tanggap Darurat Terintegrasi</span>
<span class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-caps text-[10px] uppercase font-bold">24 Jam Bebas Pulsa</span>
</div>
<h3 class="font-headline-md text-headline-md font-bold text-white">Menemui Kejadian Kritis yang Mengancam Jiwa?</h3>
<p class="font-body-md text-body-md text-white/80">
            Untuk pohon tumbang darurat, gelombang pasang ekstrem di pantai, atau tiang listrik roboh membahayakan, segera hubungi <strong>Padang Siaga 112</strong> untuk penanganan medis dan armada darurat seketika.
          </p>
</div>
</div>
<div class="flex flex-col sm:flex-row items-center gap-3 w-full lg:w-auto z-10">
<a class="w-full sm:w-auto px-6 py-3 rounded-lg bg-secondary-fixed text-on-secondary-fixed font-title-md text-title-md font-bold hover:bg-secondary-fixed-dim transition-all text-center flex items-center justify-center gap-2 shadow" href="tel:112">
<span class="material-symbols-outlined text-[20px]">call</span>
<span>Panggil 112 Sekarang</span>
</a>
<a class="w-full sm:w-auto px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 text-white font-title-md text-title-md font-semibold transition-all text-center flex items-center justify-center gap-2" data-path="laporan-warga" href="#">
<span>Buat Aduan Baru</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<!-- Abstract Pattern Overlay -->
<div class="absolute right-0 top-0 bottom-0 w-1/3 bg-gradient-to-l from-black/20 to-transparent pointer-events-none"></div>
</div>
</main>
</div></main>
@endsection
