@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- PASTE ISI UTAMA DARI code.html DI SINI --}}
<main class="w-full pt-20 bg-surface flex-1"><div class="flex flex-col w-full">
<!-- Inner Page Container with Grid Structure -->
<div class="max-w-[1280px] w-full mx-auto px-gutter py-space-xl flex flex-col gap-space-xl">
<!-- Breadcrumb & Status Overline -->
<section class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="beranda" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface-variant">Akun Saya</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-semibold">Profil &amp; Aktivitas Saya</span>
</nav>
<div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container font-label-caps text-label-caps text-secondary font-bold self-start sm:self-auto">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
<span>PADANG SINGLE IDENTITY HUB (PSI-HUB)</span>
</div>
</section>
<!-- User Header Hero Card -->
<section class="w-full bg-surface-container-lowest rounded-xl shadow-md p-space-lg md:p-space-xl relative overflow-hidden">
<!-- Decorative Minangkabau Gonjong Arch Accents (Background Subtle Vector Pattern) -->
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-gradient-to-br from-primary/5 via-secondary/5 to-transparent pointer-events-none blur-2xl"></div>
<div class="absolute -left-12 -bottom-12 w-64 h-64 rounded-full bg-primary/5 pointer-events-none blur-3xl"></div>
<div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-xl">
<!-- Avatar & Basic Identity Metadata -->
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-lg">
<!-- Avatar Frame with Verified Emblem -->
<div class="relative shrink-0">
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden bg-surface-container shadow-inner">
<img class="w-full h-full object-cover" data-alt="Portrait photography of Rahmad Kurniawan, an Indonesian man in his early thirties with a friendly and confident expression, dressed in a tasteful modern batik-patterned shirt with deep maroon and gold tones, bathed in warm natural golden hour light with gentle office or Balai Kota architectural bokeh in the background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYpWBVMR-B3urlReEQ4dudHXN4WyouMmuVMWb_hf4ecoAzSCiXh9_dHAX2yHQIp5yR75c0LK7EiURWQ1EJVZ4IrLQaVnTZermSwXsbPY1dvzAB_10TLUocqlY-nCPuZ__BmOUmNj42V69JRrneMCSCOoJwl9rwHWj7yksiYgyGYLnfeXHPWS-RD96gH094NrD5jYkLlIX1aSkVPYcxMU08B6gXzKmHe09w1eJLUCVqTCmVxShE-t8Z_Q"/>
</div>
<div class="absolute -bottom-2 -right-2 bg-primary text-on-primary rounded-full p-1.5 shadow-md flex items-center justify-center ring-4 ring-surface-container-lowest" title="Warga Terverifikasi IKD Kemendagri">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">verified</span>
</div>
</div>
<!-- Name, Identifiers, Contact -->
<div class="flex flex-col gap-space-xs">
<div class="flex flex-wrap items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Rahmad Kurniawan</h1>
<span class="font-label-md text-label-md px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-semibold">ID: PSI-88219</span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-sm text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">badge</span>
<span>NIK: 137104******12</span>
</span>
<span class="hidden sm:inline text-outline-variant">•</span>
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">mail</span>
<span>rahmad.kurniawan@gmail.com</span>
</span>
<span class="hidden sm:inline text-outline-variant">•</span>
<span class="inline-flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-outline">chat</span>
<span>+62 812-7654-xxxx</span>
</span>
</div>
<!-- Verification Badges -->
<div class="flex flex-wrap items-center gap-space-xs pt-1">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps font-bold">
<span class="material-symbols-outlined text-[14px]">verified_user</span>
<span>Warga Terverifikasi IKD Kemendagri</span>
</span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#FEF9E7] text-[#B45309] font-label-caps text-label-caps font-bold">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">award_star</span>
<span>Wisatawan Peduli Padang</span>
</span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-caps text-label-caps font-semibold">
<span>Kec. Padang Barat</span>
</span>
</div>
</div>
</div>
<!-- Action CTA Buttons -->
<div class="flex items-center gap-space-sm self-stretch sm:self-auto justify-end">
<button class="inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-lg text-label-lg transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">lock_reset</span>
<span>Pengaturan Keamanan</span>
</button>
<button class="inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg transition-all shadow-md" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
<span>Edit Profil</span>
</button>
</div>
</div>
<!-- Quick Metrics Ribbon (Stat Blocks) -->
<div class="mt-space-lg pt-space-lg grid grid-cols-2 md:grid-cols-4 gap-space-md bg-surface-container-low rounded-xl p-space-md">
<!-- Metric 1 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[22px]">confirmation_number</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface leading-tight">3</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">E-Tiket Event Aktif</span>
</div>
</div>
<!-- Metric 2 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-10 h-10 rounded-lg bg-secondary/15 flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-[22px]">campaign</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface leading-tight">2</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Aduan SP4N (1 Berjalan)</span>
</div>
</div>
<!-- Metric 3 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary-container shrink-0">
<span class="material-symbols-outlined text-[22px]">restaurant</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface leading-tight">1</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Reservasi Minang</span>
</div>
</div>
<!-- Metric 4 -->
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-10 h-10 rounded-lg bg-tertiary/10 flex items-center justify-center text-tertiary shrink-0">
<span class="material-symbols-outlined text-[22px]">star</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface leading-tight">4</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Ulasan Budaya &amp; Wisata</span>
</div>
</div>
</div>
</section>
<!-- Main Navigation Tabs for Citizen & Tourist Activity -->
<div class="w-full overflow-x-auto pb-1">
<div class="flex items-center gap-space-sm min-w-max">
<button class="inline-flex items-center gap-2 px-space-md py-3 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">local_activity</span>
<span>E-Tiket &amp; Paspor Event</span>
<span class="px-1.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">3</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-3 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant font-label-lg text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">support_agent</span>
<span>Riwayat Pengaduan Warga</span>
<span class="px-1.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">2</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-3 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant font-label-lg text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">dining</span>
<span>Reservasi Kuliner Minang</span>
<span class="px-1.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">1</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-3 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant font-label-lg text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark</span>
<span>Destinasi Tersimpan</span>
<span class="px-1.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps">8</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-3 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant font-label-lg text-label-lg transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">rate_review</span>
<span>Ulasan &amp; Kontribusi Saya</span>
</button>
</div>
</div>
<!-- Main Workspace Split: Core Activity Content (8 cols) + Identity & Security Sidebar (4 cols) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- LEFT / MAIN CONTENT AREA (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-xl">
<!-- Countdown / Urgent Notice Banner for Upcoming Event -->
<div class="w-full bg-secondary-container rounded-xl p-space-md text-on-secondary-container shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-secondary/20 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px] text-secondary">notifications_active</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary font-bold">Jadwal Event Terdekat</span>
<p class="font-title-md text-title-md font-bold leading-snug">Festival Siti Nurbaya 2025 tersisa 2 hari lagi!</p>
<span class="font-body-sm text-body-sm text-on-secondary-container/90">Gate registrasi dibuka pukul 18:00 WIB di Pintu Masuk Gate 2 (Jembatan Siti Nurbaya).</span>
</div>
</div>
<a class="shrink-0 px-space-md py-2 rounded-lg bg-secondary text-on-secondary hover:bg-secondary/90 font-label-md text-label-md transition-all shadow-sm" href="#featured-ticket">
            Cek Barcode
          </a>
</div>
<!-- SECTION: ACTIVE TICKETS (Sorotan Paspor & E-Tiket) -->
<section class="flex flex-col gap-space-md" id="featured-ticket">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">qr_code_scanner</span>
<h2 class="font-headline-md text-headline-md text-on-surface">E-Tiket &amp; Tiket Masuk Aktif</h2>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tunjukkan kode QR di gate resmi</span>
</div>
<!-- Ticket Card 1: Featured VIP Cultural Pass -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-md overflow-hidden flex flex-col md:flex-row transition-all hover:shadow-xl">
<!-- Event Thumbnail with Badge -->
<div class="md:w-5/12 relative min-h-[220px] md:min-h-full">
<img class="w-full h-full object-cover" data-alt="Vibrant nighttime cultural photography of Festival Siti Nurbaya Padang along the illuminated Batang Arau river and Siti Nurbaya Bridge. Traditional Minangkabau dancers wearing golden Suntiang headpieces and crimson velvet garments performing under festive stage lighting with warm reflections on the water surface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7_jLzy31hQ43h0BL9Nnsdw0X7UgKmV6Sn330G1INbIQInoDsw85OiXtTKnOvY-S34vQd90xCf_Sk1ZbGJ80dqiUpcmXd7pz3OA2DdXTSJxoRwIY4iSvYSpR9DqmHotPmKbM3m54dQ5Cb1M3a-YObZLOodi25C8e2NZsMSpnQ3JJSnEO0KrxQx0kc1ze2k0Ath-9LVvztME4wYFWJVSNNN9OSQFH0okI_Uzj5D4dc7Nz4qq6ERtjND5A"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>
<div class="absolute top-space-sm left-space-sm flex flex-col gap-1">
<span class="px-2.5 py-1 rounded-full bg-primary text-on-primary font-label-caps text-label-caps font-bold">
                  VIP GRAND CULTURAL PASS
                </span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-on-surface font-label-caps text-label-caps font-semibold">
                  2 Orang
                </span>
</div>
<div class="absolute bottom-space-sm left-space-sm text-white">
<div class="font-headline-sm text-headline-sm font-bold leading-tight">Festival Siti Nurbaya 2025</div>
<div class="font-body-sm text-body-sm opacity-90">Kawasan Jembatan Siti Nurbaya &amp; Batang Arau</div>
</div>
</div>
<!-- Ticket Core Details & Interactive QR Column -->
<div class="md:w-7/12 p-space-lg flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="inline-flex items-center gap-1 text-[#15803D] bg-[#F0FDF4] px-2.5 py-1 rounded-full font-label-caps text-label-caps font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                    Siap Digunakan di Gate
                  </span>
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Booking ID: RP-SNF-2025-984217</span>
</div>
<!-- Event schedule meta -->
<div class="grid grid-cols-2 gap-space-sm py-space-xs">
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Waktu &amp; Tanggal</span>
<span class="font-title-md text-title-md font-bold text-on-surface">Jumat, 18 Juli 2025</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">19:30 - 23:00 WIB</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Akses &amp; Kursi</span>
<span class="font-title-md text-title-md font-bold text-on-surface">Tribun A (Baris 03)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pintu Masuk VIP Utara</span>
</div>
</div>
<!-- Interactive QR Visual Component -->
<div class="flex items-center gap-space-md p-space-sm rounded-lg bg-surface-container-low">
<!-- Scalable SVG QR code representation -->
<div class="w-20 h-20 bg-white p-1 rounded-md shadow-sm shrink-0 flex items-center justify-center">
<svg class="w-full h-full text-on-surface fill-current" viewbox="0 0 100 100">
<!-- Stylized crisp QR matrix -->
<rect height="30" rx="3" width="30" x="0" y="0"></rect>
<rect fill="white" height="18" width="18" x="6" y="6"></rect>
<rect height="10" width="10" x="10" y="10"></rect>
<rect height="30" rx="3" width="30" x="70" y="0"></rect>
<rect fill="white" height="18" width="18" x="76" y="6"></rect>
<rect height="10" width="10" x="80" y="10"></rect>
<rect height="30" rx="3" width="30" x="0" y="70"></rect>
<rect fill="white" height="18" width="18" x="6" y="76"></rect>
<rect height="10" width="10" x="10" y="80"></rect>
<rect height="16" width="8" x="36" y="10"></rect>
<rect height="8" width="12" x="48" y="6"></rect>
<rect height="8" width="28" x="36" y="34"></rect>
<rect height="8" width="20" x="72" y="38"></rect>
<rect height="24" width="10" x="42" y="50"></rect>
<rect height="12" width="18" x="60" y="56"></rect>
<rect height="10" width="14" x="36" y="82"></rect>
<rect height="16" width="28" x="58" y="76"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md font-bold text-on-surface">Validasi Satu Sentuhan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Perlihatkan kecerahan layar maksimal petugas di pos pemeriksaan Disbudpar Padang.</span>
</div>
</div>
</div>
<!-- Ticket Action Row -->
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<button class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-md py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Buka E-Tiket Lengkap</span>
</button>
<button class="inline-flex items-center justify-center gap-1.5 px-space-md py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">download</span>
<span>Unduh PDF</span>
</button>
</div>
</div>
</div>
<!-- Ticket Card 2: Confirmed Padang Dragon Boat -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-shadow p-space-md flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Action telephoto shot of colorful dragon boats with traditional Minangkabau wood-carved figureheads racing along the sunlit Muaro Padang river, with enthusiastic crowds lining the embankment and Mount Padang in the background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDL8AeJdLGdbsShhavs-Md3DigDG2KygyNx-9M-S23QaUjEOiSNHXTu2dCsNxQyJTyEkaMwsvCsD4iwXFzuniggf8cb_8IMy5d6Wzw9l6qBGpJfyvrqflN6_4Fzxb3kZ4kIH8oPxnuH0PloBcD1dApe8iznhOJ_bl5jnSmc-IamnHuCEp2IGG44qdQSZd5C-Ja351FsfrDdK71wjZk7YWSayXom0_r9aS2_d8gqngYBAp5M20wVKpf6vQ"/>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="px-2 py-0.5 rounded-full bg-[#EEF2FF] text-[#4338CA] font-label-caps text-label-caps font-bold">Akses Penonton Resmi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 Tiket</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Padang International Dragon Boat 2025</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tribun Muaro Batang Arau • Sabtu, 2 Agustus 2025 (08:00 WIB)</span>
</div>
</div>
<div class="flex items-center gap-space-sm self-stretch md:self-auto justify-between md:justify-end">
<span class="px-2.5 py-1 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps font-bold">
                Terkonfirmasi
              </span>
<button class="px-space-md py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">
                Rincian Tiket
              </button>
</div>
</div>
<!-- Ticket Card 3 (Completed / Expired History) -->
<div class="w-full bg-surface-container-low rounded-xl p-space-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-sm opacity-80">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface-variant shrink-0">
<span class="material-symbols-outlined text-[24px]">history_edu</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md font-bold text-on-surface">Serenade Teluk Bayur 2024</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Reguler Pass • Selesai digunakan pada 14 September 2024</span>
</div>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-highest text-on-surface-variant font-label-caps text-label-caps font-semibold">
              Telah Dipakai
            </span>
</div>
</section>
<!-- SECTION: SP4N-LAPOR CIVIC COMPLAINTS INTEGRATION -->
<section class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">assignment_turned_in</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Status Pengaduan SP4N-Lapor!</h2>
</div>
<a class="font-label-lg text-label-lg text-primary hover:text-primary-container inline-flex items-center gap-1 font-semibold" data-path="laporan-warga" href="#">
<span>Buat Laporan Baru</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<!-- Report 1 (In Progress) -->
<div class="w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-wrap items-start justify-between gap-space-sm">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="px-2 py-0.5 rounded-full bg-[#EEF2FF] text-[#4338CA] font-label-caps text-label-caps font-bold">
                    #RP-ADU-2025-0849
                  </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dinas Perhubungan &amp; PUPR Padang</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">Perbaikan Lampu PJU &amp; Kerusakan Trotoar Jalur Wisata Pantai Padang</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dilaporkan pada 10 Juli 2025 • Lokasi: Depan Monumen Merpati Perdamaian, Muaro Lasak.</p>
</div>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF9E7] text-[#B45309] font-label-caps text-label-caps font-bold">
<span class="w-2 h-2 rounded-full bg-[#B45309] animate-ping"></span>
                Dalam Pengerjaan Lapangan (75%)
              </span>
</div>
<!-- Progress Bar Visualization -->
<div class="flex flex-col gap-1.5">
<div class="flex justify-between font-label-caps text-label-caps text-on-surface-variant">
<span>Disposisi OPD Terkait</span>
<span>Verifikasi Tim Reaksi Cepat</span>
<span class="text-primary font-bold">Eksekusi Pengerjaan (Aktif)</span>
<span>Uji Kelayakan</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-primary rounded-full transition-all duration-500" style="width: 75%"></div>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] text-secondary">update</span>
<span>Catatan Petugas: 4 Titik lampu tiang baru telah berdiri, penyemenan ubin trotoar tahap akhir.</span>
</div>
<button class="inline-flex items-center gap-1 px-space-md py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">travel_explore</span>
<span>Lihat Tracking Real-Time</span>
</button>
</div>
</div>
<!-- Report 2 (Completed with Verified Feedback) -->
<div class="w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs">
<span class="px-2 py-0.5 rounded-full bg-[#F0FDF4] text-[#15803D] font-label-caps text-label-caps font-bold">#RP-ADU-2024-9102</span>
<span class="font-label-caps text-label-caps text-[#15803D] font-bold inline-flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Tuntas &amp; Terverifikasi
                </span>
</div>
<h3 class="font-title-md text-title-md font-bold text-on-surface">Pembersihan Saluran Air Drainase Alai Parak Kopi Menjelang Musim Hujan</h3>
<div class="flex items-center gap-1 text-secondary font-label-md text-label-md">
<div class="flex text-[#D4A017]">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<span class="font-semibold ml-1">Rating Respon Pemko: Sangat Cepat &amp; Memuaskan</span>
</div>
</div>
<button class="px-space-md py-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors" type="button">
              Arsip Laporan
            </button>
</div>
</section>
<!-- SECTION: MINANG CULINARY RESERVATION -->
<section class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">soup_kitchen</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Reservasi Sentra Kuliner Tradisional</h2>
</div>
<a class="font-label-lg text-label-lg text-primary hover:text-primary-container inline-flex items-center gap-1 font-semibold" data-path="kuliner-khas" href="#">
<span>Jelajah Rumah Makan</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<div class="w-full bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-space-lg">
<div class="flex items-start gap-space-md">
<div class="w-24 h-24 rounded-xl overflow-hidden shrink-0 bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Artisanal authentic culinary photo of traditional Nasi Padang Hidang spread at Rumah Makan Selamat Padang. Multiple hand-painted porcelain plates stacked with tender caramelized beef rendang, gulai ayam, sambal lado mudo, and steaming white rice served in an elegant dining hall." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAHymqDJWMJ8Tx2XlWrAWCeCVxCMlulzI-koY0K5pEoCe4TCBhTg4mJEYAuVe78JZfYw9NL_06w2wcX_cUO_3JOkYiywf8hXVhOVILsCYivEqG-_UpFbccfqqOFDH3-bpEMnPh3dolBYzaHW1nF9ChMkriz7CDnnovX7xRS_Nh9mV-8zGAu9jKySEwoi_3_gVlWcbXmnp0skXsJRJwzqi1RN1nk_GMI4bdS-uvJq61fMoJ09jmSBwmIyA"/>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs">
<span class="px-2.5 py-0.5 rounded-full bg-[#FEF9E7] text-[#B45309] font-label-caps text-label-caps font-bold">
                    Sentra Hidang Tradisional
                  </span>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">KODE: RP-RES-88192</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Restoran RM Selamat - Heritage Minang</h3>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-sm text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1 text-on-surface font-semibold">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
<span>16 Juli 2025</span>
</span>
<span class="inline-flex items-center gap-1 text-on-surface font-semibold">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span>12:30 WIB</span>
</span>
<span class="inline-flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">groups</span>
<span>4 Orang (Meja VIP Ruang AC Utama)</span>
</span>
</div>
</div>
</div>
<!-- Culinary Booking Actions -->
<div class="flex flex-col sm:flex-row items-center gap-space-xs w-full md:w-auto">
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-[#F0FDF4] text-[#15803D] hover:bg-[#DCFCE7] font-label-md text-label-md font-bold transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>Hubungi via WhatsApp</span>
</button>
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">
<span>Ubah Jadwal</span>
</button>
</div>
</div>
</section>
</div>
<!-- RIGHT / SIDEBAR WIDGETS (4 Cols) -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg w-full">
<!-- VIRTUAL CARD: PADANG SMART CARD (Digital Identity & Loyalty Points) -->
<div class="w-full bg-gradient-to-br from-primary via-primary-container to-[#410007] text-on-primary rounded-2xl p-space-lg shadow-xl relative overflow-hidden flex flex-col justify-between min-h-[260px]">
<!-- Card Decorative Stylized Motifs -->
<div class="absolute -right-8 -bottom-8 w-44 h-44 rounded-full bg-secondary-container/20 blur-xl pointer-events-none"></div>
<div class="absolute top-0 right-0 w-32 h-32 opacity-10 pointer-events-none">
<svg class="w-full h-full fill-current text-white" viewbox="0 0 100 100">
<polygon points="50,0 100,50 50,100 0,50"></polygon>
</svg>
</div>
<div class="flex items-start justify-between relative z-10">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-md bg-white/15 backdrop-blur-md flex items-center justify-center">
<span class="material-symbols-outlined text-[20px] text-secondary-container">contactless</span>
</div>
<div class="flex flex-col leading-none">
<span class="font-headline-sm text-[16px] font-bold tracking-tight">KARTU WARGA PADANG</span>
<span class="text-[10px] text-white/70 uppercase tracking-widest font-semibold">Padang Smart Identity Virtual</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">
              GOLD TIER
            </span>
</div>
<!-- Chip & Card Number Info -->
<div class="flex flex-col gap-2 my-space-md relative z-10">
<div class="font-headline-md tracking-widest text-surface-bright font-mono text-[19px]">
              8821 • 9012 • 4402 • 1371
            </div>
<div class="flex items-center justify-between text-white/80 font-body-sm text-body-sm">
<div class="flex flex-col">
<span class="text-[10px] uppercase tracking-wider text-white/60">Pemegang Kartu</span>
<span class="font-semibold text-white">RAHMAD KURNIAWAN</span>
</div>
<div class="flex flex-col items-end">
<span class="text-[10px] uppercase tracking-wider text-white/60">Berlaku Hingga</span>
<span class="font-semibold text-white">12 / 2029</span>
</div>
</div>
</div>
<!-- Points & Dynamic Digital Barcode -->
<div class="pt-space-sm border-t border-white/15 flex items-center justify-between relative z-10">
<div class="flex flex-col">
<span class="text-[10px] uppercase tracking-wider text-secondary-container font-bold">Poin Sadar Wisata</span>
<span class="font-headline-sm text-headline-sm font-extrabold text-white">1.250 <span class="text-xs font-normal">Poin Balando</span></span>
</div>
<!-- Mini 1D Barcode Pattern -->
<div class="flex flex-col items-end gap-1">
<div class="h-6 w-24 bg-white/90 rounded px-1 flex items-center justify-between">
<div class="w-1 h-full bg-black"></div>
<div class="w-0.5 h-full bg-black"></div>
<div class="w-1.5 h-full bg-black"></div>
<div class="w-0.5 h-full bg-black"></div>
<div class="w-2 h-full bg-black"></div>
<div class="w-0.5 h-full bg-black"></div>
<div class="w-1 h-full bg-black"></div>
<div class="w-2 h-full bg-black"></div>
</div>
<span class="text-[9px] font-mono text-white/70">SCAN PINTU RETRIBUSI</span>
</div>
</div>
</div>
<!-- REWARD PERKS CALLOUT -->
<div class="w-full bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container shrink-0">
<span class="material-symbols-outlined text-[20px]">redeem</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md font-bold text-on-surface">Tukar 1.250 Poin Balando</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dapatkan diskon Trans Padang &amp; tiket museum</span>
</div>
</div>
<button class="shrink-0 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors" type="button">
            Katalog
          </button>
</div>
<!-- SECURITY, PRIVACY & EMERGENCY SUPPORT -->
<div class="w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">shield</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Pusat Keamanan &amp; Bantuan</h3>
</div>
<!-- Quick link items -->
<div class="flex flex-col gap-space-xs">
<a class="flex items-center justify-between p-space-sm rounded-lg hover:bg-surface-container-low transition-colors group" href="#">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[20px] text-on-surface-variant group-hover:text-primary transition-colors">phonelink_lock</span>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-medium text-on-surface">Autentikasi Dua Langkah (2FA)</span>
<span class="font-body-sm text-body-sm text-[#15803D]">Aktif via Google Authenticator</span>
</div>
</div>
<span class="material-symbols-outlined text-[18px] text-outline">chevron_right</span>
</a>
<a class="flex items-center justify-between p-space-sm rounded-lg hover:bg-surface-container-low transition-colors group" href="#">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[20px] text-on-surface-variant group-hover:text-primary transition-colors">key</span>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-medium text-on-surface">Ubah Kata Sandi Akun</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Diperbarui 45 hari yang lalu</span>
</div>
</div>
<span class="material-symbols-outlined text-[18px] text-outline">chevron_right</span>
</a>
<a class="flex items-center justify-between p-space-sm rounded-lg hover:bg-surface-container-low transition-colors group" href="#">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[20px] text-on-surface-variant group-hover:text-primary transition-colors">download_for_offline</span>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-medium text-on-surface">Unduh Arsip Data Pribadi (PDP)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesuai regulasi privasi UU No. 27/2022</span>
</div>
</div>
<span class="material-symbols-outlined text-[18px] text-outline">chevron_right</span>
</a>
</div>
<!-- Emergency 112 Hotline Card -->
<div class="mt-space-xs p-space-md rounded-xl bg-[#FEF2F2] flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-[#BA1A1A] text-white flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">emergency</span>
</div>
<div class="flex flex-col">
<span class="font-label-caps text-label-caps font-bold text-[#BA1A1A] uppercase">Pusat Siaga Bencana &amp; Medis</span>
<span class="font-headline-sm text-headline-sm font-extrabold text-[#BA1A1A] leading-tight">Padang Siaga 112</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Bebas pulsa 24 Jam Nonstop</span>
</div>
</div>
<a class="px-space-md py-2 rounded-lg bg-[#BA1A1A] text-white font-label-md text-label-md font-bold hover:bg-[#93000A] transition-colors shadow-sm" href="tel:112">
              Panggil
            </a>
</div>
</div>
<!-- INTEGRATION INFO WITH KEMENDAGRI IKD -->
<div class="w-full bg-surface-container-low rounded-xl p-space-md flex items-start gap-space-sm">
<span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5">fingerprint</span>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-on-surface">Terhubung IKD Kemendagri RI</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Identitas digital Anda telah disinkronkan secara aman dengan basis data kependudukan nasional dan Dinas Kependudukan dan Pencatatan Sipil Kota Padang.</p>
</div>
</div>
</aside>
</div>
</div>
</div></main>
@endsection
