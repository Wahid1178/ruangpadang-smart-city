{{-- resources/views/pages/checkout/step1.blade.php --}}

@extends('layouts.app')   {{-- atau layout yang sudah Anda pakai --}}

@section('title', 'Pilih Tiket - Checkout')

@section('content')
<main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<!-- Dynamic Micro Atmospheric Accent -->
<div class="w-full max-w-[1280px] mx-auto px-6 lg:px-margin pb-space-xl">
<!-- Top Stepper Bar -->
<section class="w-full pt-space-lg pb-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-sm relative">
<!-- Step 1: Done -->
<div class="flex items-center gap-space-sm p-space-xs rounded-lg transition-all">
<div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-700 font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-emerald-800 tracking-wider">LANGKAH 1 • SELESAI</span>
<span class="font-title-md text-title-md text-on-surface truncate">Pilih Tiket &amp; Sesi</span>
</div>
</div>
<!-- Step 2: Active -->
<div class="flex items-center gap-space-sm p-space-xs rounded-lg bg-primary-fixed/40 transition-all">
<div class="w-9 h-9 rounded-full bg-primary-container flex items-center justify-center shrink-0 text-on-primary font-title-md text-title-md">
<span>2</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-primary tracking-wider font-bold">LANGKAH 2 • AKTIF</span>
<span class="font-title-md text-title-md text-primary font-bold truncate">Data Pemesan &amp; NIK</span>
</div>
</div>
<!-- Step 3: Pending -->
<div class="flex items-center gap-space-sm p-space-xs rounded-lg opacity-60">
<div class="w-9 h-9 rounded-full bg-surface-container-highest flex items-center justify-center shrink-0 text-on-surface-variant font-title-md text-title-md">
<span>3</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider">LANGKAH 3</span>
<span class="font-title-md text-title-md text-on-surface-variant truncate">Pembayaran QRIS</span>
</div>
</div>
<!-- Step 4: Pending -->
<div class="flex items-center gap-space-sm p-space-xs rounded-lg opacity-60">
<div class="w-9 h-9 rounded-full bg-surface-container-highest flex items-center justify-center shrink-0 text-on-surface-variant font-title-md text-title-md">
<span>4</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider">LANGKAH 4</span>
<span class="font-title-md text-title-md text-on-surface-variant truncate">E-Tiket Diterbitkan</span>
</div>
</div>
</div>
<!-- Progress Track Bar -->
<div class="w-full bg-surface-container mt-space-sm h-1.5 rounded-full overflow-hidden">
<div class="bg-primary-container h-full w-2/4 rounded-full transition-all duration-500"></div>
</div>
</div>
</section>
<!-- Urgency & Mandatory Notification Banner -->
<div class="w-full mb-space-lg">
<div class="bg-gradient-to-r from-amber-50 via-secondary-fixed/30 to-amber-100/50 rounded-xl p-space-md shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[24px]">timer</span>
</div>
<div>
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-secondary-fixed font-bold">Waktu Reservasi Kursi Berjalan</span>
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-caps text-label-caps uppercase tracking-wider">E-Tiket Resmi</span>
</div>
<p class="font-body-sm text-body-sm text-on-secondary-fixed-variant">
              Selesaikan pengisian identitas NIK untuk registrasi santunan Jasa Raharja Pariwisata &amp; pencetakan barcode tiket gate.
            </p>
</div>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-lowest px-4 py-2 rounded-lg shadow-sm shrink-0 self-end md:self-auto">
<span class="material-symbols-outlined text-primary text-[20px] animate-pulse">hourglass_bottom</span>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Sisa Waktu:</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold tabular-nums" id="reservation-timer">14:59</span>
</div>
</div>
</div>
<!-- Main Two-Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT COLUMN: Forms & Data Entry (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- SECTION 1: Data Pemesan Utama -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm relative overflow-hidden">
<div class="absolute top-0 left-0 w-1.5 h-full bg-primary-container"></div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md">
<div>
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase tracking-wider">Bagian 1 dari 3</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Data Pemesan Utama</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kontak penanggung jawab transaksi dan penerima bundle e-tiket digital.</p>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 rounded-full text-emerald-700 font-label-caps text-label-caps font-bold">
<span class="material-symbols-outlined text-[16px]">verified_user</span>
<span>IKD / PSI Terhubung</span>
</div>
</div>
<!-- Verified Government Account Indicator -->
<div class="bg-surface-container-low p-space-md rounded-xl mb-space-md flex items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-11 h-11 rounded-full bg-primary/10 text-primary flex items-center justify-center font-title-md text-title-md font-bold shrink-0">
                RK
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-on-surface font-bold">Padang Single Identity (PSI)</span>
<span class="px-2 py-0.5 rounded bg-emerald-600 text-white font-label-caps text-label-caps font-semibold">Aktif</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Identitas tervalidasi dengan Dukcapil Kota Padang &amp; IKD Nasional.</span>
</div>
</div>
<div class="hidden sm:block text-right">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Wilayah Domisili</span>
<p class="font-title-md text-title-md text-primary font-semibold">Padang Barat</p>
</div>
</div>
<!-- Form Fields Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Nama Lengkap Sesuai KTP -->
<div class="flex flex-col gap-space-xs md:col-span-2">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
<span>Nama Lengkap Sesuai KTP / Paspor <span class="text-error">*</span></span>
<span class="font-label-caps text-label-caps text-emerald-700 flex items-center gap-0.5"><span class="material-symbols-outlined text-[14px]">lock</span> Otentikasi PSI</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">badge</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container rounded-lg font-body-md text-body-md text-on-surface font-medium cursor-not-allowed select-none outline-none" readonly="" type="text" value="Rahmad Kurniawan"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Nama otomatis disinkronkan dengan basis data KTP elektronik pemegang akun.</span>
</div>
<!-- NIK -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
<span>Nomor Induk Kependudukan (NIK) <span class="text-error">*</span></span>
<span class="font-label-caps text-label-caps text-emerald-700">Terverifikasi</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">fingerprint</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container rounded-lg font-body-md text-body-md text-on-surface font-medium cursor-not-allowed tracking-wider select-none outline-none" readonly="" type="text" value="137104******12"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kec. Padang Barat, Kel. Belakang Pondok</span>
</div>
<!-- Asal Daerah / Kota Domisili -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold">
                Kota / Kabupaten Domisili <span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">location_city</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container rounded-lg font-body-md text-body-md text-on-surface font-medium cursor-not-allowed outline-none" readonly="" type="text" value="Kota Padang, Sumatera Barat"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kategori Tiket Wisatawan Lokal / KTP Sumbar.</span>
</div>
<!-- Alamat Email -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold">
                Alamat Email Aktif <span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-primary text-[20px]">mail</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface shadow-sm focus:bg-surface-container-low transition-all outline-none" type="email" value="rahmad.kurniawan@gmail.com"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">E-tiket berformat PDF dan barcode akses akan dikirim ke alamat ini.</span>
</div>
<!-- Nomor WhatsApp / Telepon -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold">
                Nomor WhatsApp Aktif <span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-primary text-[20px]">call</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface shadow-sm focus:bg-surface-container-low transition-all outline-none" type="tel" value="+62 812-7654-2201"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Notifikasi instan pembaruan jadwal dan gate pass dikirim lewat WA.</span>
</div>
</div>
</div>
<!-- SECTION 2: Data Pengunjung per Tiket -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm relative overflow-hidden">
<div class="absolute top-0 left-0 w-1.5 h-full bg-secondary"></div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md">
<div>
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase tracking-wider">Bagian 2 dari 3</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Identitas Fisik Pengunjung (2 Tiket)</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sesuai Perda Kota Padang, nama dan NIK pada e-tiket wajib sesuai saat pemeriksaan kartu identitas di Gate 2.</p>
</div>
<span class="px-3 py-1 bg-surface-container-high text-on-surface-variant font-label-caps text-label-caps font-semibold rounded-md">
              Seat Assured
            </span>
</div>
<div class="flex flex-col gap-space-md">
<!-- PENGUNJUNG 1 (Pemesan Utama) -->
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-title-md text-title-md font-bold">
                    1
                  </div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Pengunjung 1 (Pemesan Utama)</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">VIP Grand Cultural Pass</span>
</div>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary/10 rounded-lg text-primary font-label-caps text-label-caps font-bold">
<span class="material-symbols-outlined text-[16px]">event_seat</span>
<span>TRIBUN A • BARIS 03 • KURSI 11</span>
</div>
</div>
<!-- Checkbox: Same as primary booker -->
<div class="pt-space-xs pb-space-sm">
<label class="inline-flex items-center gap-space-sm cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-default" disabled="" type="checkbox"/>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Data sama persis dengan Pemesan Utama (Otomatis Terkunci)</span>
</label>
</div>
<!-- Readonly summary info card -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
<div class="bg-surface-container-lowest p-space-sm rounded-lg">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Nama Terdaftar</span>
<p class="font-title-md text-title-md text-on-surface font-semibold">Rahmad Kurniawan</p>
</div>
<div class="bg-surface-container-lowest p-space-sm rounded-lg">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">NIK / Identitas</span>
<p class="font-title-md text-title-md text-on-surface font-semibold">137104******12 (KTP Padang)</p>
</div>
</div>
</div>
<!-- PENGUNJUNG 2 -->
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-7 h-7 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-title-md text-title-md font-bold">
                    2
                  </div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Pengunjung 2 (Tamu / Pendamping)</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">VIP Grand Cultural Pass</span>
</div>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps font-bold rounded-lg">
<span class="material-symbols-outlined text-[16px]">event_seat</span>
<span>TRIBUN A • BARIS 03 • KURSI 12</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md pt-space-sm">
<!-- Nama Lengkap Pengunjung 2 -->
<div class="flex flex-col gap-space-xs md:col-span-2">
<label class="font-label-md text-label-md text-on-surface font-semibold">
                    Nama Lengkap Pengunjung 2 <span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">person</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface shadow-sm focus:bg-surface-container-high outline-none transition-colors" type="text" value="Siti Nurhaliza"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Harap isi sesuai kartu tanda pengenal (KTP / KIA / Paspor).</span>
</div>
<!-- NIK Pengunjung 2 -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
<span>Nomor Induk Kependudukan (NIK) <span class="text-error">*</span></span>
<span class="font-label-caps text-label-caps text-secondary font-bold">Klaim Asuransi</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">pin</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface shadow-sm focus:bg-surface-container-high outline-none tracking-wider transition-colors" maxlength="16" type="text" value="137104******88"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">16 digit nomor NIK untuk proteksi keselamatan pengunjung.</span>
</div>
<!-- WhatsApp / Kontak Pengunjung 2 (Optional) -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface font-semibold">
                    WhatsApp Pengunjung 2 <span class="text-on-surface-variant font-normal">(Opsional)</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">phone_iphone</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-lowest rounded-lg font-body-md text-body-md text-on-surface shadow-sm focus:bg-surface-container-high outline-none transition-colors" placeholder="+62 8xx-xxxx-xxxx" type="tel"/>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Untuk pengiriman salinan e-tiket langsung ke tamu bersangkutan.</span>
</div>
</div>
</div>
</div>
</div>
<!-- SECTION 3: Preferensi Khusus & Pakta Budaya Minangkabau -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<span class="font-label-caps text-label-caps text-secondary font-bold uppercase tracking-wider">Bagian 3 dari 3</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold pb-space-sm">Preferensi Khusus &amp; Pakta Budaya</h2>
<!-- Preferensi Aksesibilitas -->
<div class="bg-surface-container-low p-space-md rounded-xl mb-space-md">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">accessible</span>
<div class="flex-1">
<span class="font-title-md text-title-md text-on-surface font-bold">Layanan Aksesibilitas &amp; Lansia</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-xs">
                  Apakah Anda atau rombongan memerlukan bantuan pendampingan kursi roda, jalur landai difabel, atau area duduk ramah lansia di Gate 2?
                </p>
<div class="flex flex-wrap gap-space-sm pt-space-xs">
<label class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-3 py-1.5 rounded-lg cursor-pointer text-body-sm text-on-surface shadow-sm">
<input checked="" class="accent-primary-container" name="accessibility" type="radio"/>
<span>Tidak Memerlukan</span>
</label>
<label class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-3 py-1.5 rounded-lg cursor-pointer text-body-sm text-on-surface shadow-sm">
<input class="accent-primary-container" name="accessibility" type="radio"/>
<span>Akses Kursi Roda</span>
</label>
<label class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-3 py-1.5 rounded-lg cursor-pointer text-body-sm text-on-surface shadow-sm">
<input class="accent-primary-container" name="accessibility" type="radio"/>
<span>Bantuan Pendamping Lansia</span>
</label>
</div>
</div>
</div>
</div>
<!-- Pakta Ketertiban Budaya -->
<div class="bg-amber-50/70 p-space-md rounded-xl flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[20px]">gavel</span>
<span class="font-title-md text-title-md font-bold">Kepatuhan Adat &amp; Cagar Budaya Siti Nurbaya</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Festival Siti Nurbaya diselenggarakan di Kawasan Cagar Budaya Muaro Padang. Seluruh pengunjung diwajibkan menjunjung tinggi norma kesopanan Minangkabau (*Adat Basandi Syarak, Syarak Basandi Kitabullah*):
            </p>
<ul class="font-body-sm text-body-sm text-on-surface-variant flex flex-col gap-1 pl-space-md list-disc">
<li>Mengenakan pakaian sopan, rapi, dan menutup aurat (dianjurkan mengenakan aksen kain songket/tenun Minang).</li>
<li>Dilarang keras merokok / vape di tribun penonton panggung budaya utama.</li>
<li>Menjaga kebersihan dan tidak membuang sampah di sepanjang bantaran Sungai Batang Arau.</li>
</ul>
<label class="flex items-start gap-space-sm pt-space-xs cursor-pointer select-none">
<input checked="" class="w-5 h-5 rounded text-primary-container accent-primary-container shrink-0 mt-0.5" id="terms-checkbox" type="checkbox"/>
<span class="font-label-lg text-label-lg text-on-surface font-bold">
                Saya menyetujui seluruh ketentuan di atas dan menyatakan data identitas NIK yang diisi adalah sah dan akurat.
              </span>
</label>
</div>
</div>
</div>
<!-- RIGHT COLUMN: Order Summary & Action Sidebar (4 Cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-md sticky top-24">
<!-- Order Summary Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-md">
<!-- Event Header Thumbnail -->
<div class="flex gap-space-md items-start pb-space-md">
<div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 shadow-sm relative">
<img class="w-full h-full object-cover" data-alt="Dynamic performance of Tari Piring dancers during the historic Festival Siti Nurbaya in Padang West Sumatra with dramatic golden hour lighting, authentic Minangkabau songket costumes, and the Batang Arau river backdrop in a cinematic rich cultural scene." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsW5k7ytdcbUU4X_cLjBqEzric_TjfB_4yqhGsjBiUCRF0wQM0sdwvqJJozhC15AU4WcRG0u2KkmRblTn7kYuBiKksheZ0W5OhOqkPGVkvVEY-SntOSqz98XCBBxNwiBSdPJzFDvCVJ2u2nF6G0wmY-WsJW_KsIP9Htf994FXEhHDcFYH595d5IzKP7SGsD2i7_C-8o8jK58V3KMRRVpiQwmJdUtlrrAC3Ixwko8TFUvQKSSw75TornA"/>
<div class="absolute inset-0 bg-primary/20 mix-blend-multiply"></div>
</div>
<div class="flex flex-col min-w-0">
<span class="inline-flex items-center gap-1 font-label-caps text-label-caps text-secondary font-bold uppercase">
<span class="material-symbols-outlined text-[14px]">festival</span>
                Edisi Akbar 2025
              </span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight truncate">
                Festival Siti Nurbaya
              </h3>
<span class="font-body-sm text-body-sm text-on-surface-variant pt-0.5">
                Kawasan Kota Tua Muaro Padang
              </span>
<span class="font-label-caps text-label-caps text-primary font-semibold mt-1">
                Sabtu, 12 Juli 2025 • Gate Buka 18.30 WIB
              </span>
</div>
</div>
<!-- Schedule & Venue Details Pill -->
<div class="bg-surface-container-low p-space-sm rounded-lg mb-space-md flex flex-col gap-1 text-body-sm">
<div class="flex items-center justify-between text-on-surface-variant">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">location_on</span> Pintu Masuk:</span>
<span class="font-semibold text-on-surface">Gate 2 - Jembatan Siti Nurbaya</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-secondary">chair</span> Nomor Kursi:</span>
<span class="font-semibold text-on-surface">Tribun A (Seat 11, 12)</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-emerald-700">verified</span> Status Asuransi:</span>
<span class="font-semibold text-emerald-700">Tercakup (Jasa Raharja)</span>
</div>
</div>
<!-- Breakdown Tagihan -->
<div class="flex flex-col gap-space-xs pb-space-md">
<h4 class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider font-bold">Rincian Pembayaran</h4>
<div class="flex items-center justify-between font-body-md text-body-md text-on-surface">
<div class="flex flex-col">
<span class="font-medium">2x VIP Grand Cultural Pass</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">@ Rp 25.000</span>
</div>
<span class="font-semibold">Rp 50.000</span>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Biaya Sistem &amp; Portal (E-Karcis)</span>
<span>Rp 1.000</span>
</div>
<div class="flex items-center justify-between font-body-sm text-body-sm text-emerald-700 font-semibold bg-emerald-50 px-2 py-1 rounded">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">redeem</span> Subsidi Pemkot Padang</span>
<span>-Rp 1.000</span>
</div>
<!-- Separator -->
<div class="w-full h-px bg-surface-container my-1"></div>
<!-- Total Amount -->
<div class="flex items-center justify-between pt-space-xs">
<div>
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Total Tagihan Final</span>
<div class="font-headline-lg text-headline-lg text-primary font-bold">Rp 50.000</div>
</div>
<div class="px-3 py-1 bg-secondary-fixed rounded-lg text-on-secondary-fixed font-label-caps text-label-caps font-bold">
                Bebas Pajak Daerah
              </div>
</div>
</div>
<!-- Action Buttons -->
<!-- Action Buttons -->
<div class="flex flex-col gap-space-sm pt-space-xs">

    <!-- Primary Action: Continue to QRIS Nagari -->
    <!-- Action Buttons -->
<div class="flex flex-col gap-space-sm pt-space-xs">

    <a
        href="{{ route('retribusi.pembayaran') }}"
        class="w-full py-3 px-4 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md transition-all active:scale-[0.98]"
    >
        <span>Lanjut ke Pembayaran QRIS Nagari</span>

        <span class="material-symbols-outlined text-[22px]">
            arrow_forward
        </span>
    </a>

</div>

</div>
<!-- Secondary Action: Return to step 1 -->
<a class="w-full py-2.5 px-space-md rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg font-semibold flex items-center justify-center gap-space-xs transition-colors" data-path="destinasi-wisata" href="#">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Kembali ke Pilih Tiket</span>
</a>
</div>
<!-- Trust & Compliance Micro Badges -->
<div class="mt-space-md pt-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-center gap-space-md text-on-surface-variant opacity-80">
<div class="flex items-center gap-1 font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[16px] text-emerald-700">shield</span>
<span>256-Bit SSL Secured</span>
</div>
<div class="flex items-center gap-1 font-label-caps text-label-caps">
<span class="material-symbols-outlined text-[16px] text-primary">account_balance</span>
<span>Bank Nagari QRIS</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-center text-on-surface-variant leading-snug">
              Diverifikasi oleh CSIRT Pemkot Padang &amp; Terdaftar Resmi Bank Indonesia.
            </p>
</div>
</div>
<!-- Help Desk / Call Center Mini Widget -->
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">contact_support</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-bold">Kendala Sinkronisasi NIK?</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Hubungi Layanan Terpadu Padang Siaga di <span class="font-semibold text-primary">112</span> atau WhatsApp Helpdesk.</p>
</div>
</div>
</div>
</div>
</div>
<!-- Countdown Timer Microscript -->
<script>
    (function() {
      let duration = 15 * 60;
      const display = document.getElementById('reservation-timer');
      if (!display) return;

      const interval = setInterval(function () {
        const minutes = Math.floor(duration / 60);
        const seconds = duration % 60;

        const formattedMin = minutes < 10 ? "0" + minutes : minutes;
        const formattedSec = seconds < 10 ? "0" + seconds : seconds;

        display.textContent = formattedMin + ":" + formattedSec;

        if (--duration < 0) {
          clearInterval(interval);
          display.textContent = "00:00";
        }
      }, 1000);
    })();
  </script>
</div></main>
@endsection
