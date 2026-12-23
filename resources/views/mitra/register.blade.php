@extends('layouts.app')

@section('title', 'Pendaftaran Mitra Usaha - RuangPadang')

@section('content')
<div class="flex flex-col w-full">

    <!-- BREADCRUMB -->
    <section class="w-full bg-surface-container-low py-space-sm">
        <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
            <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm overflow-x-auto whitespace-nowrap">
                <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>Beranda</span>
                </a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-on-surface-variant">Kemitraan</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="font-bold text-primary">Pendaftaran Mitra RuangPadang</span>
            </nav>
        </div>
    </section>

    <!-- HERO SECTION -->
    <section class="relative w-full bg-surface-container-lowest overflow-hidden py-space-xl">
        <div class="absolute right-0 top-0 w-96 h-96 bg-gradient-to-bl from-primary/10 via-secondary/5 to-transparent rounded-bl-full pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-gradient-to-tr from-secondary/15 via-transparent to-transparent rounded-tr-full pointer-events-none"></div>

        <div class="max-w-[1280px] mx-auto px-6 lg:px-margin relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">

                <!-- Left Hero Copy -->
                <div class="lg:col-span-7 flex flex-col gap-space-md">
                    <div class="inline-flex items-center gap-space-xs px-3.5 py-1.5 rounded-full bg-primary/10 w-fit">
                        <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                        <span class="font-label-caps text-label-caps text-primary tracking-wide uppercase font-bold">
                            Program Kemitraan Resmi RuangPadang
                        </span>
                    </div>

                    <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight leading-tight font-bold">
                        Perluas Jangkauan Usaha Anda, Terhubung Langsung dengan <span class="text-primary underline decoration-secondary decoration-4 underline-offset-4">Wisatawan &amp; Warga</span> Kota Padang
                    </h1>

                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
                        Daftarkan usaha kuliner, destinasi wisata, sanggar seni budaya, maupun produk kriya Anda untuk mendapatkan profil terverifikasi dan pengelolaan event mandiri di portal RuangPadang.
                    </p>

                    <div class="flex flex-wrap items-center gap-space-md pt-space-xs">
                        <a class="inline-flex items-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-6 py-3.5 rounded-lg font-label-lg text-label-lg font-bold transition-all shadow-md"
                           href="#formulir-registrasi">
                            <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                            <span>Isi Formulir Mitra</span>
                        </a>

                        @auth
                            <a class="inline-flex items-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface px-6 py-3.5 rounded-lg font-label-lg text-label-lg font-bold transition-all"
                               href="{{ route('mitra.dashboard') }}">
                                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                                <span>Ke Dashboard Mitra</span>
                            </a>
                        @else
                            <a class="inline-flex items-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface px-6 py-3.5 rounded-lg font-label-lg text-label-lg font-bold transition-all"
                               href="{{ route('login') }}">
                                <span class="material-symbols-outlined text-[20px]">login</span>
                                <span>Sudah Punya Akun? Masuk</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Trust Badges -->
                    <div class="flex flex-wrap items-center gap-space-md pt-space-sm text-on-surface-variant font-body-sm text-body-sm">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-secondary text-[18px]">verified_user</span>
                            <span>Verifikasi Admin Resmi</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-secondary text-[18px]">confirmation_number</span>
                            <span>Pengajuan Event &amp; Kuota Voucher</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-secondary text-[18px]">storefront</span>
                            <span>Katalog Produk Terintegrasi</span>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Card (Ringkasan Fitur Mitra) -->
                <div class="lg:col-span-5">
                    <div class="bg-primary-container text-on-primary p-6 sm:p-8 rounded-2xl shadow-xl relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, #ffffff 1px, transparent 0); background-size: 24px 24px;"></div>

                        <div class="relative z-10 space-y-5">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-on-primary/15 border border-on-primary/20">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="font-label-caps text-label-caps text-secondary-fixed uppercase">Pendaftaran Mitra Terbuka</span>
                            </div>

                            <h2 class="font-headline-md text-headline-md font-bold text-on-primary">
                                Fasilitas Utama Portal Mitra
                            </h2>

                            <div class="space-y-3.5">
                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-on-primary/10">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[22px] mt-0.5">event_available</span>
                                    <div>
                                        <p class="font-title-md text-title-md font-bold">Publikasi Event &amp; Voucher</p>
                                        <p class="font-body-sm text-body-sm text-on-primary/80">Ajukan agenda wisata dan kuota tiket untuk ditinjau dan ditayangkan ke wisatawan.</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-on-primary/10">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[22px] mt-0.5">inventory_2</span>
                                    <div>
                                        <p class="font-title-md text-title-md font-bold">Etalase Menu &amp; Produk</p>
                                        <p class="font-body-sm text-body-sm text-on-primary/80">Kelola daftar menu kuliner, harga, jam operasional, dan ketersediaan stok mandiri.</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 p-3.5 rounded-xl bg-on-primary/10">
                                    <span class="material-symbols-outlined text-secondary-fixed text-[22px] mt-0.5">payments</span>
                                    <div>
                                        <p class="font-title-md text-title-md font-bold">Rekap Pesanan &amp; Keuangan</p>
                                        <p class="font-body-sm text-body-sm text-on-primary/80">Pantau transaksi tiket, pesanan pelanggan, dan ulasan pengunjung dalam satu dasbor.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ALUR BERGABUNG 4 LANGKAH MUDAH -->
    <section class="w-full bg-surface py-space-xl">
        <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
            <div class="text-center max-w-2xl mx-auto mb-space-xl">
                <span class="font-label-caps text-label-caps text-secondary uppercase tracking-widest font-bold">Panduan Pendaftaran</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-1">
                    4 Langkah Memulai Kemitraan
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">
                    Alur pendaftaran dan verifikasi kemitraan di sistem RuangPadang.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
                <div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                    <div class="flex items-center justify-between mb-space-sm">
                        <span class="w-10 h-10 rounded-full bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold">1</span>
                        <span class="material-symbols-outlined text-on-surface-variant text-[24px]">app_registration</span>
                    </div>
                    <h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Isi Data Usaha</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Lengkapi identitas usaha, kategori sektor, lokasi operasional, dan akun pengelola pada formulir di bawah.
                    </p>
                </div>

                <div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                    <div class="flex items-center justify-between mb-space-sm">
                        <span class="w-10 h-10 rounded-full bg-secondary text-on-secondary font-headline-sm text-headline-sm flex items-center justify-center font-bold">2</span>
                        <span class="material-symbols-outlined text-on-surface-variant text-[24px]">fact_check</span>
                    </div>
                    <h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Verifikasi Admin</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Admin RuangPadang meninjau kelengkapan profil dan dokumen legalitas yang Anda unggah.
                    </p>
                </div>

                <div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                    <div class="flex items-center justify-between mb-space-sm">
                        <span class="w-10 h-10 rounded-full bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold">3</span>
                        <span class="material-symbols-outlined text-on-surface-variant text-[24px]">add_photo_alternate</span>
                    </div>
                    <h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Lengkapi Etalase</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Atur jam operasional, tambahkan foto gerai, katalog produk, atau ajukan event budaya baru.
                    </p>
                </div>

                <div class="flex flex-col bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                    <div class="flex items-center justify-between mb-space-sm">
                        <span class="w-10 h-10 rounded-full bg-secondary text-on-secondary font-headline-sm text-headline-sm flex items-center justify-center font-bold">4</span>
                        <span class="material-symbols-outlined text-on-surface-variant text-[24px]">rocket_launch</span>
                    </div>
                    <h3 class="font-title-md text-title-md text-on-surface font-bold mb-1">Tampil ke Publik</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Profil mitra dan event yang disetujui tampil di portal wisatawan dan siap menerima pesanan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN REGISTRATION SECTION -->
    <section class="w-full bg-surface-container-low py-space-xl" id="formulir-registrasi">
        <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">

                <!-- LEFT: FORMULIR REGISTRASI MITRA (8 kolom) -->
                <div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-space-md sm:p-space-lg shadow-sm">

                    <!-- Form Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md bg-surface-container-low -mx-space-md -mt-space-md sm:-mx-space-lg sm:-mt-space-lg p-space-md sm:p-space-lg rounded-t-xl mb-space-lg">
                        <div>
                            <span class="font-label-caps text-label-caps text-primary uppercase font-bold tracking-wider">Formulir Resmi</span>
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">
                                Registrasi Mitra Usaha Baru
                            </h2>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full font-label-md text-label-md font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Pendaftaran Gratis</span>
                        </div>
                    </div>

                    {{-- Flash Messages --}}
                    @if (session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-error-container text-on-error-container">
                            <p class="font-bold text-sm mb-1">Periksa kembali isian formulir Anda:</p>
                            <ul class="list-disc list-inside font-body-sm text-body-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Laravel Nyata -->
                    <form class="flex flex-col gap-space-lg"
                          method="POST"
                          action="{{ route('mitra.store') }}"
                          enctype="multipart/form-data">
                        @csrf

                        <!-- SECTION 1: KATEGORI USAHA -->
                        <div class="flex flex-col gap-space-xs">
                            <label class="font-label-lg text-label-lg text-on-surface font-semibold">
                                Pilih Sektor / Kategori Usaha <span class="text-error">*</span>
                            </label>

                            @if(isset($categories) && $categories->count() > 0)
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-xs">
                                    @foreach($categories as $category)
                                    <label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
                                        <input class="accent-primary w-4 h-4"
                                               name="mitra_category_id"
                                               type="radio"
                                               value="{{ $category->id }}"
                                               {{ old('mitra_category_id', $loop->first ? $category->id : '') == $category->id ? 'checked' : '' }}
                                               required />
                                        <span class="font-body-sm text-body-sm text-on-surface font-medium">
                                            {{ $category->name ?? $category->nama }}
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            @else
                                @php
                                    $defaultCategories = [
                                        'kuliner'      => 'Kuliner & Kafe',
                                        'wisata'       => 'Wisata & Rekreasi Bahari',
                                        'eo'           => 'Event Organizer & Seni',
                                        'kriya'        => 'Kriya & Fashion Minang',
                                        'homestay'     => 'Homestay & Penginapan',
                                        'transportasi' => 'Sewa Rental & Pemandu',
                                    ];
                                    $selectedCategory = old('kategori_usaha', 'kuliner');
                                @endphp
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-xs">
                                    @foreach($defaultCategories as $val => $label)
                                    <label class="flex items-center gap-2 p-3 bg-surface-container-low rounded-lg cursor-pointer hover:bg-surface-container transition-colors">
                                        <input class="accent-primary w-4 h-4"
                                               name="kategori_usaha"
                                               type="radio"
                                               value="{{ $val }}"
                                               {{ $selectedCategory === $val ? 'checked' : '' }} />
                                        <span class="font-body-sm text-body-sm text-on-surface font-medium">{{ $label }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SECTION 2: IDENTITAS USAHA & PEMILIK -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="nama_usaha">
                                    Nama Usaha / Brand Dagang <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="nama_usaha"
                                       name="nama_usaha"
                                       type="text"
                                       value="{{ old('nama_usaha') }}"
                                       placeholder="Nama gerai atau usaha Anda"
                                       required />
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Nama yang akan ditampilkan ke wisatawan.</span>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="nama_pemilik">
                                    Nama Pemilik / Penanggung Jawab <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="nama_pemilik"
                                       name="nama_pemilik"
                                       type="text"
                                       value="{{ old('nama_pemilik', auth()->user()->name ?? '') }}"
                                       placeholder="Nama lengkap sesuai KTP"
                                       required />
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Digunakan untuk verifikasi akun mitra.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="nik">
                                    Nomor Induk Kependudukan (NIK) <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="nik"
                                       name="nik"
                                       type="text"
                                       inputmode="numeric"
                                       maxlength="16"
                                       value="{{ old('nik') }}"
                                       placeholder="16 digit NIK pemilik"
                                       required />
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="nib">
                                    Nomor Induk Berusaha (NIB / IUMK)
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="nib"
                                       name="nib"
                                       type="text"
                                       value="{{ old('nib') }}"
                                       placeholder="Opsional jika sudah memiliki NIB" />
                            </div>
                        </div>

                        <!-- KONTAK & AKUN LOGIN -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="no_wa">
                                    Nomor WhatsApp Aktif <span class="text-error">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-2.5 text-on-surface-variant font-label-md text-label-md font-medium">+62</span>
                                    <input class="w-full h-11 pl-12 pr-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                           id="no_wa"
                                           name="no_wa"
                                           type="tel"
                                           value="{{ old('no_wa') }}"
                                           placeholder="81234567890"
                                           required />
                                </div>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Untuk koordinasi verifikasi &amp; notifikasi pesanan.</span>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="email">
                                    Email Usaha / Akun Login <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="email"
                                       name="email"
                                       type="email"
                                       value="{{ old('email', auth()->user()->email ?? '') }}"
                                       placeholder="usaha@email.com"
                                       {{ auth()->check() ? 'readonly' : 'required' }} />
                            </div>
                        </div>

                        {{-- Jika belum login, tampilkan pembuatan password akun mitra --}}
                        @guest
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md p-4 rounded-xl bg-surface-container-low border border-surface-container">
                            <div class="sm:col-span-2">
                                <p class="font-label-md text-label-md text-primary font-bold">Buat Kata Sandi Akun Mitra</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Digunakan untuk masuk ke Dashboard Mitra setelah pendaftaran dikirim.</p>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="password">
                                    Kata Sandi <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-lowest border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="password"
                                       name="password"
                                       type="password"
                                       placeholder="Minimal 8 karakter"
                                       required />
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="password_confirmation">
                                    Konfirmasi Kata Sandi <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-lowest border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       type="password"
                                       placeholder="Ulangi kata sandi"
                                       required />
                            </div>
                        </div>
                        @endguest

                        <!-- LOKASI & ALAMAT KOTA PADANG -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="kecamatan">
                                    Kecamatan Operasional <span class="text-error">*</span>
                                </label>
                                @php
                                    $kecamatans = [
                                        'padang-barat'        => 'Padang Barat',
                                        'padang-timur'        => 'Padang Timur',
                                        'padang-selatan'      => 'Padang Selatan',
                                        'padang-utara'        => 'Padang Utara',
                                        'koto-tangah'         => 'Koto Tangah',
                                        'kuranji'             => 'Kuranji',
                                        'lubuk-begalung'      => 'Lubuk Begalung',
                                        'lubuk-kilangan'      => 'Lubuk Kilangan',
                                        'nanggalo'            => 'Nanggalo',
                                        'pauh'                => 'Pauh',
                                        'bungus-teluk-kabung' => 'Bungus Teluk Kabung',
                                    ];
                                @endphp
                                <select class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                        id="kecamatan"
                                        name="kecamatan"
                                        required>
                                    <option value="">Pilih Kecamatan di Padang</option>
                                    @foreach($kecamatans as $val => $label)
                                        <option value="{{ $val }}" {{ old('kecamatan') === $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="kelurahan">
                                    Kelurahan <span class="text-error">*</span>
                                </label>
                                <input class="h-11 px-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                       id="kelurahan"
                                       name="kelurahan"
                                       type="text"
                                       value="{{ old('kelurahan') }}"
                                       placeholder="Nama Kelurahan tempat usaha"
                                       required />
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="alamat">
                                Alamat Lengkap Gerai / Kantor Usaha <span class="text-error">*</span>
                            </label>
                            <textarea class="p-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                                      id="alamat"
                                      name="alamat"
                                      placeholder="Nama jalan, nomor bangunan, RT/RW, dan patokan lokasi..."
                                      required
                                      rows="2">{{ old('alamat') }}</textarea>
                        </div>

                        <!-- TAUTAN DIGITAL -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="google_maps_url">
                                    Link Google Maps Gerai
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">location_on</span>
                                    <input class="w-full h-11 pl-10 pr-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                           id="google_maps_url"
                                           name="google_maps_url"
                                           type="url"
                                           value="{{ old('google_maps_url') }}"
                                           placeholder="https://maps.app.goo.gl/..." />
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="sosial_media">
                                    Akun Media Sosial Usaha
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">alternate_email</span>
                                    <input class="w-full h-11 pl-10 pr-3.5 bg-surface-container-low border border-surface-container-highest rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary"
                                           id="sosial_media"
                                           name="sosial_media"
                                           type="text"
                                           value="{{ old('sosial_media') }}"
                                           placeholder="@instagram_usaha" />
                                </div>
                            </div>
                        </div>

                        <!-- UPLOAD DOKUMEN / FOTO GERAI -->
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-lg text-label-lg text-on-surface font-semibold" for="dokumen">
                                Unggah Foto Gerai / Logo Usaha / Dokumen Pendukung
                            </label>
                            <label for="dokumen"
                                   class="p-space-lg bg-surface-container-low border-2 border-dashed border-surface-container-highest rounded-xl text-center flex flex-col items-center justify-center cursor-pointer hover:bg-surface-container transition-all">
                                <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2">
                                    <span class="material-symbols-outlined text-[24px]">cloud_upload</span>
                                </div>
                                <p class="font-title-md text-title-md text-on-surface font-bold" id="file-label-title">
                                    Pilih berkas gambar atau dokumen
                                </p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Mendukung format JPG, PNG, atau PDF (Maksimal 5MB)
                                </p>
                                <span class="mt-space-sm px-4 py-1.5 bg-surface-container-lowest rounded-md text-primary font-label-md text-label-md shadow-sm font-medium">
                                    Pilih File
                                </span>
                                <input id="dokumen"
                                       name="dokumen"
                                       type="file"
                                       accept=".jpg,.jpeg,.png,.pdf"
                                       class="hidden"
                                       onchange="updateFileName(this)" />
                            </label>
                        </div>

                        <!-- PERNYATAAN -->
                        <div class="bg-surface-container-low p-space-md rounded-lg flex flex-col gap-2.5">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input class="accent-primary w-5 h-5 mt-0.5 shrink-0" name="setuju_etika" type="checkbox" value="1" required />
                                <span class="font-body-sm text-body-sm text-on-surface leading-snug">
                                    Saya menyatakan bahwa seluruh data yang diisikan adalah benar dan bersedia mematuhi standar pelayanan wisatawan Kota Padang.
                                </span>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input class="accent-primary w-5 h-5 mt-0.5 shrink-0" name="setuju_verifikasi" type="checkbox" value="1" required />
                                <span class="font-body-sm text-body-sm text-on-surface leading-snug">
                                    Saya menyetujui proses kurasi dan verifikasi data usaha oleh Admin RuangPadang.
                                </span>
                            </label>
                        </div>

                        <!-- SUBMIT ACTION -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
                            <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                                <span class="material-symbols-outlined text-emerald-600 text-[20px]">lock</span>
                                <span>Data dikirim secara terenkripsi</span>
                            </div>
                            <button class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-8 py-3.5 rounded-lg font-label-lg text-label-lg font-bold transition-all shadow-md cursor-pointer"
                                    type="submit">
                                <span>Kirim Pendaftaran Mitra</span>
                                <span class="material-symbols-outlined text-[18px]">send</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT: SIDEBAR PERSYARATAN & FAQ (4 kolom) -->
                <div class="lg:col-span-4 flex flex-col gap-space-lg">

                    <!-- Card 1: Informasi Layanan -->
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
                        <div class="flex items-center gap-space-xs text-primary">
                            <span class="material-symbols-outlined text-[24px]">support_agent</span>
                            <h3 class="font-title-md text-title-md text-on-surface font-bold">Informasi Layanan Mitra</h3>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Setelah formulir dikirim, tim admin akan memeriksa kelengkapan profil usaha Anda sebelum mengaktifkan status mitra terverifikasi.
                        </p>
                        <div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-2">
                            <div class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">location_city</span>
                                <div>
                                    <p class="font-label-md text-label-md text-on-surface font-bold">Lokasi Layanan Tatap Muka</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Mall Pelayanan Publik (MPP) Pasar Raya Blok III Lantai 4, Kota Padang</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 pt-1">
                                <span class="material-symbols-outlined text-secondary text-[18px]">schedule</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Senin – Jumat: 08.30 – 15.30 WIB</span>
                            </div>
                        </div>

                        @if(Route::has('tentang.kontak'))
                        <a class="inline-flex items-center justify-center gap-2 bg-primary/10 hover:bg-primary/15 text-primary p-2.5 rounded-lg font-label-md text-label-md font-bold transition-colors mt-1"
                           href="{{ route('tentang.kontak') }}">
                            <span class="material-symbols-outlined text-[18px]">contact_support</span>
                            <span>Halaman Kontak &amp; Bantuan</span>
                        </a>
                        @endif
                    </div>

                    <!-- Card 2: Checklist Dokumen & FAQ -->
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
                        <h3 class="font-title-md text-title-md text-on-surface font-bold">Dokumen yang Disarankan</h3>
                        <div class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                                <span>KTP Pemilik / Penanggung Jawab</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                                <span>NIB atau Surat Keterangan Usaha (SKU)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                                <span>Foto tempat usaha atau logo brand</span>
                            </div>
                        </div>

                        <div class="mt-space-sm pt-space-sm flex flex-col gap-2">
                            <div class="bg-surface-container-low p-2.5 rounded-lg">
                                <p class="font-label-md text-label-md text-on-surface font-bold">Apakah pendaftaran mitra berbayar?</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Gratis tanpa biaya pendaftaran.</p>
                            </div>
                            <div class="bg-surface-container-low p-2.5 rounded-lg">
                                <p class="font-label-md text-label-md text-on-surface font-bold">Kapan saya bisa mengajukan event?</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Segera setelah akun mitra Anda terdaftar dan masuk ke Dashboard Mitra.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- BOTTOM CALL-TO-ACTION -->
    <section class="w-full bg-primary py-space-xl text-on-primary relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-primary-container rounded-full opacity-50 pointer-events-none"></div>
        <div class="absolute left-10 -bottom-10 w-48 h-48 bg-secondary/20 rounded-full blur-2xl pointer-events-none"></div>

        <div class="max-w-[1280px] mx-auto px-6 lg:px-margin relative z-10 flex flex-col md:flex-row items-center justify-between gap-space-lg">
            <div class="flex flex-col gap-space-xs max-w-xl text-center md:text-left">
                <span class="font-label-caps text-label-caps text-secondary-fixed uppercase font-bold tracking-wider">Akses Portal Pengelola</span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-on-primary">
                    Sudah Memiliki Akun Kemitraan?
                </h2>
                <p class="font-body-md text-body-md text-primary-fixed leading-relaxed">
                    Masuk ke Dasbor Mitra RuangPadang untuk mengelola pengajuan event budaya, katalog produk, pesanan, dan profil usaha Anda.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-space-sm w-full md:w-auto">
                <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-secondary text-on-secondary hover:bg-secondary-fixed hover:text-on-secondary-fixed px-6 py-3.5 rounded-lg font-label-lg text-label-lg font-bold transition-all shadow-md"
                   href="{{ auth()->check() ? route('mitra.dashboard') : route('login') }}">
                    <span class="material-symbols-outlined text-[20px]">login</span>
                    <span>{{ auth()->check() ? 'Buka Dashboard Mitra' : 'Masuk Dashboard Mitra' }}</span>
                </a>
                <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-primary-container hover:bg-primary text-on-primary px-6 py-3.5 rounded-lg font-label-lg text-label-lg font-bold transition-all"
                   href="#formulir-registrasi">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                    <span>Daftar Usaha Baru</span>
                </a>
            </div>
        </div>
    </section>

</div>

<script>
    function updateFileName(input) {
        const titleEl = document.getElementById('file-label-title');
        if (input.files && input.files.length > 0) {
            titleEl.textContent = 'File dipilih: ' + input.files[0].name;
        } else {
            titleEl.textContent = 'Pilih berkas gambar atau dokumen';
        }
    }
</script>
@endsection
