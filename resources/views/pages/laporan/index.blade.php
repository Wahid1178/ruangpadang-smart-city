@extends('layouts.app')

@section('title', 'Laporan Warga')

@section('content')

{{-- =========================================================
     1. HERO & STATS SECTION
========================================================== --}}
<section class="relative w-full bg-gradient-to-b from-surface-container-low via-surface to-surface pb-space-xl overflow-hidden">

  <div class="absolute right-0 top-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none -mr-20 -mt-20"></div>
  <div class="absolute left-1/3 top-10 w-72 h-72 bg-secondary-container/10 rounded-full blur-2xl pointer-events-none"></div>

  <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-space-lg relative z-10">

    <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant mb-space-md">
      <a href="{{ route('home') }}" class="hover:text-primary transition-colors flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">home</span> Beranda
      </a>
      <span class="text-outline-variant">/</span>
      <a href="#" class="hover:text-primary transition-colors">Layanan Publik</a>
      <span class="text-outline-variant">/</span>
      <span class="text-primary font-medium font-label-md">Laporan Aspirasi &amp; Pengaduan Warga</span>
    </nav>

    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-lg">
      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary mb-3">
          <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
          </span>
          <span class="font-label-caps text-label-caps tracking-wider uppercase">Smart City &amp; Pelayanan Publik Terpadu Kota Padang</span>
        </div>
        <h1 class="font-headline-xl text-headline-xl text-on-background tracking-tight font-extrabold mb-space-sm leading-tight">
          Suara Warga Padang: <span class="text-primary">Kawal Kota Bersih, Nyaman, &amp; Tertib</span>
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
          Wadah resmi pelaporan infrastruktur, kebersihan lingkungan, penerangan jalan umum (PJU), ketertiban fasilitas publik, dan layanan darurat. Terintegrasi langsung dengan Dinas PUPR, DLH, Satpol PP, dan Padang Siaga 112 secara transparan dan akuntabel.
        </p>
      </div>

      <div class="hidden xl:flex flex-col items-start p-4 rounded-xl bg-surface-container-lowest shadow-sm">
        <div class="flex items-center gap-2 text-secondary mb-1">
          <span class="material-symbols-outlined text-[20px]">verified</span>
          <span class="font-label-md text-label-md font-bold uppercase tracking-wider">Layanan Resmi Pemko Padang</span>
        </div>
        <p class="font-body-sm text-body-sm text-on-surface-variant max-w-[220px]">
          Sistem pengaduan masyarakat berbasis digital standar ISO 27001 Terintegrasi SP4N-LAPOR!
        </p>
      </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
      <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
          <span class="material-symbols-outlined text-[26px]">task_alt</span>
        </div>
        <div class="flex flex-col">
          <div class="flex items-baseline gap-1">
            <span class="font-headline-md text-headline-md font-bold text-on-surface">{{ $stats['resolved_count'] ?? '0' }}</span>
            <span class="font-label-caps text-label-caps text-secondary font-bold">({{ $stats['resolved_percentage'] ?? '0' }}%)</span>
          </div>
          <span class="font-body-sm text-body-sm text-on-surface-variant">Total Laporan Dituntaskan</span>
        </div>
      </div>

      <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
        <div class="w-12 h-12 rounded-lg bg-secondary/15 flex items-center justify-center text-secondary flex-shrink-0">
          <span class="material-symbols-outlined text-[26px]">timelapse</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline-md text-headline-md font-bold text-on-surface">{{ $stats['avg_response_time'] ?? '-' }}</span>
          <span class="font-body-sm text-body-sm text-on-surface-variant">Rerata Respons Awal Dinas</span>
        </div>
      </div>

      <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
        <div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface flex-shrink-0">
          <span class="material-symbols-outlined text-[26px]">location_city</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline-md text-headline-md font-bold text-on-surface">11 Kecamatan</span>
          <span class="font-body-sm text-body-sm text-on-surface-variant">Terpantau Real-Time</span>
        </div>
      </div>

      <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
        <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center flex-shrink-0">
          <span class="material-symbols-outlined text-[26px]">security</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline-md text-headline-md font-bold text-on-surface">100% Bersih</span>
          <span class="font-body-sm text-body-sm text-on-surface-variant">Bebas Pungli &amp; Terbuka</span>
        </div>
      </div>
    </div>

  </div>
</section>

{{-- =========================================================
     2. QUICK TRACKING WIDGET → terhubung ke laporan.lacak
========================================================== --}}
<section class="relative max-w-[1280px] mx-auto px-6 lg:px-margin -mt-4 mb-space-xl z-20 w-full">
  <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md">
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">

      <div class="flex items-center gap-space-md">
        <div class="w-12 h-12 rounded-full bg-secondary/15 flex items-center justify-center text-secondary flex-shrink-0">
          <span class="material-symbols-outlined text-[24px]">manage_search</span>
        </div>
        <div>
          <h2 class="font-title-md text-title-md font-bold text-on-surface">Lacak Progres Tiket Aduan Anda</h2>
          <p class="font-body-sm text-body-sm text-on-surface-variant">Pantau status peninjauan dinas secara langsung dengan kode unik tiket atau nomor WhatsApp.</p>
        </div>
      </div>

      <form action="{{ route('laporan.lacak') }}" method="GET" class="flex-1 max-w-2xl flex flex-col sm:flex-row items-center gap-space-sm">
        <div class="relative w-full">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">confirmation_number</span>
          <input
            type="text"
            name="kode"
            value="{{ request('kode') }}"
            required
            class="w-full h-11 pl-10 pr-4 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20 placeholder:text-outline"
            placeholder="Masukkan Nomor Tiket Aduan (contoh: RP-ADU-2025-0849)"
          />
        </div>
        <button type="submit" class="w-full sm:w-auto h-11 px-6 bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg transition-colors flex items-center justify-center gap-2 flex-shrink-0">
          <span class="material-symbols-outlined text-[18px]">search</span>
          <span>Lacak Status</span>
        </button>
      </form>

    </div>

    <div class="mt-3 pt-3 flex flex-wrap items-center justify-between gap-2 text-on-surface-variant font-body-sm text-body-sm">
      <span class="inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[15px] text-secondary">lock</span>
        Kerahasiaan data pelapor dilindungi Undang-Undang Keterbukaan Informasi Publik.
      </span>
      <a href="#arsip-publik" class="text-primary hover:underline font-label-md text-label-md flex items-center gap-1">
        Lihat Riwayat Laporan Terbuka Terkini <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

{{-- =========================================================
     3. TWO-COLUMN: FORM & EMERGENCY SIDEBAR
========================================================== --}}
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin w-full mb-space-xl">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">

    <div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-space-lg sm:p-8 shadow-sm">

      <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-space-md mb-space-lg gap-space-sm">
        <div>
          <h2 class="font-headline-md text-headline-md font-bold text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[28px]">edit_note</span>
            Formulir Pengaduan Aspirasi Baru
          </h2>
          <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Laporan Anda akan otomatis diteruskan kepada OPD / instansi berwenang Kota Padang.</p>
        </div>
      </div>

      @if (session('success'))
        <div class="mb-space-md p-4 rounded-lg bg-secondary/10 text-secondary font-body-sm text-body-sm border border-secondary/20">
          <div class="flex items-start gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <div>
              <p class="font-semibold">{{ session('success') }}</p>
              @if (session('ticket_code'))
                <p class="mt-1">
                  Kode tiket Anda:
                  <strong class="text-primary">{{ session('ticket_code') }}</strong>
                  —
                  <a href="{{ route('laporan.lacak', ['kode' => session('ticket_code')]) }}" class="underline font-semibold hover:text-primary">
                    Lacak status sekarang
                  </a>
                </p>
              @endif
            </div>
          </div>
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-space-md p-3 rounded-lg bg-error/10 text-error font-body-sm text-body-sm">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-space-lg">
        @csrf

        {{-- Kategori --}}
        <div class="flex flex-col gap-space-sm">
          <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
            <span>Pilih Kategori Permasalahan <span class="text-primary">*</span></span>
            <span class="font-body-sm text-body-sm text-on-surface-variant">Pilih yang paling relevan</span>
          </label>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
            @foreach ($categories as $category)
              <label class="relative p-3.5 rounded-lg bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container group has-[:checked]:bg-primary/5 has-[:checked]:ring-2 has-[:checked]:ring-primary">
                <input
                  type="radio"
                  name="category_id"
                  value="{{ $category->id }}"
                  class="sr-only peer"
                  {{ old('category_id') == $category->id ? 'checked' : '' }}
                >
                <div class="flex items-start justify-between mb-2">
                  <div class="w-9 h-9 rounded-md bg-surface-container-high peer-checked:bg-primary peer-checked:text-on-primary text-on-surface flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">{{ $category->icon ?? 'report' }}</span>
                  </div>
                  <span class="material-symbols-outlined text-primary text-[20px] hidden peer-checked:block">check_circle</span>
                </div>
                <div class="font-title-md text-title-md font-bold text-on-surface group-hover:text-primary transition-colors">
                  {{ $category->name }}
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                  {{ $category->department->name ?? '' }}
                </p>
              </label>
            @endforeach
          </div>
        </div>

        {{-- Judul & Deskripsi --}}
        <div class="flex flex-col gap-space-md">
          <div class="flex flex-col gap-1.5">
            <label class="font-label-lg text-label-lg text-on-surface">Judul Laporan Singkat <span class="text-primary">*</span></label>
            <input
              type="text"
              name="title"
              value="{{ old('title') }}"
              required
              placeholder="Contoh: Jalan Berlubang di Dekat Jembatan Siti Nurbaya"
              class="h-11 px-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
          </div>

          <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between">
              <label class="font-label-lg text-label-lg text-on-surface">Uraian / Deskripsi Lengkap Masalah <span class="text-primary">*</span></label>
              <span id="char-counter" class="font-body-sm text-body-sm text-on-surface-variant">0 / 1000 Karakter</span>
            </div>
            <textarea
              name="description"
              id="description-field"
              rows="4"
              maxlength="1000"
              required
              placeholder="Jelaskan detail masalah: lokasi persisnya, kondisi, dan dampaknya..."
              class="p-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none"
            >{{ old('description') }}</textarea>
          </div>
        </div>

        {{-- Lokasi --}}
        <div class="flex flex-col gap-space-sm">
          <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
            <span>Lokasi &amp; Koordinat Kejadian <span class="text-primary">*</span></span>
            <button type="button" id="btn-gps" class="text-primary hover:text-primary-container font-label-md text-label-md inline-flex items-center gap-1 transition-colors">
              <span class="material-symbols-outlined text-[16px]">my_location</span>
              <span>Gunakan Lokasi GPS Saya</span>
            </button>
          </label>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
            <div class="flex flex-col gap-1">
              <span class="font-body-sm text-body-sm text-on-surface-variant">Kecamatan</span>
              <select name="district_id" required class="h-11 px-3 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="" selected disabled>Pilih Kecamatan</option>
                @foreach ($districts as $district)
                  <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                    {{ $district->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="flex flex-col gap-1">
              <span class="font-body-sm text-body-sm text-on-surface-variant">Kelurahan</span>
              <input
                type="text"
                name="sub_district"
                value="{{ old('sub_district') }}"
                placeholder="Nama Kelurahan tempat kejadian"
                class="h-11 px-3 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20"
              >
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <span class="font-body-sm text-body-sm text-on-surface-variant">Patokan Lokasi / Alamat Rinci</span>
            <input
              type="text"
              name="address_note"
              value="{{ old('address_note') }}"
              placeholder="Contoh: Jl. Batang Arau, 50m sebelum tanjakan Jembatan Siti Nurbaya"
              class="h-11 px-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
          </div>

          <div class="grid grid-cols-2 gap-space-md">
            <input type="number" step="any" name="latitude" id="latitude-field" placeholder="Latitude" value="{{ old('latitude') }}"
              class="h-11 px-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20">
            <input type="number" step="any" name="longitude" id="longitude-field" placeholder="Longitude" value="{{ old('longitude') }}"
              class="h-11 px-3.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20">
          </div>
        </div>

        {{-- Upload Foto --}}
        <div class="flex flex-col gap-space-sm">
          <label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
            <span>Lampiran Bukti Visual (Foto) <span class="text-primary">*</span></span>
            <span class="font-body-sm text-body-sm text-on-surface-variant">Maksimal 5 foto / 10 MB</span>
          </label>

          <div id="photo-preview-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <label id="photo-upload-box" class="h-32 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors flex flex-col items-center justify-center p-3 text-center group">
              <input type="file" id="photo-input" name="photos[]" accept="image/*" multiple class="hidden">
              <span class="material-symbols-outlined text-outline group-hover:text-primary text-[28px] mb-1">add_photo_alternate</span>
              <span class="font-label-md text-label-md text-on-surface font-semibold">Tambah Foto</span>
              <span class="font-body-sm text-body-sm text-on-surface-variant text-[11px] leading-tight mt-0.5">JPG, PNG hingga 10MB</span>
            </label>
          </div>
        </div>

        {{-- Privasi --}}
        <div class="bg-surface-container-low rounded-xl p-4 flex flex-col gap-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-lg bg-surface-container-highest flex items-center justify-center text-on-surface">
                <span class="material-symbols-outlined text-[20px]">visibility_off</span>
              </div>
              <div>
                <div class="font-label-lg text-label-lg font-bold text-on-surface">Lapor Secara Anonim</div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Nama dan identitas disembunyikan dari papan publik, hanya diketahui tim verifikator dinas.</p>
              </div>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" name="is_anonymous" value="1" class="sr-only peer" {{ old('is_anonymous') ? 'checked' : '' }}>
              <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-surface-container-lowest after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
            </label>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
            <div class="flex flex-col gap-1">
              <label class="font-label-md text-label-md text-on-surface">Nama Lengkap Pelapor</label>
              <input
                type="text"
                name="reporter_name"
                value="{{ old('reporter_name', auth()->user()->name ?? '') }}"
                class="h-10 px-3 bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-primary"
              >
            </div>
            <div class="flex flex-col gap-1">
              <label class="font-label-md text-label-md text-on-surface">Nomor WhatsApp Aktif (Notif Progres)</label>
              <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 font-label-md text-label-md text-on-surface-variant">+62</span>
                <input
                  type="tel"
                  name="phone_number"
                  value="{{ old('phone_number', auth()->user()->phone_number ?? '') }}"
                  placeholder="812-3456-7890"
                  class="h-10 pl-11 pr-3 w-full bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-lg focus:outline-none focus:ring-1 focus:ring-primary"
                >
              </div>
            </div>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-space-sm">
          <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
            <span class="material-symbols-outlined text-secondary text-[18px]">verified_user</span>
            <span>Enkripsi SSL 256-Bit • Dilindungi Hak Sipil</span>
          </div>
          <button type="submit" class="w-full sm:w-auto px-8 h-12 bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg shadow-md transition-all flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[20px]">send</span>
            <span>Kirimkan Laporan Aspirasi Sekarang</span>
          </button>
        </div>

      </form>
    </div>

    {{-- RIGHT: DARURAT & SLA --}}
    <div class="lg:col-span-4 flex flex-col gap-space-lg">

      <div class="bg-primary text-on-primary rounded-xl p-space-lg shadow-lg relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-36 h-36 bg-white/10 rounded-full pointer-events-none"></div>
        <div class="flex items-center justify-between mb-3">
          <div class="inline-flex items-center gap-1.5 bg-white/15 px-2.5 py-1 rounded-full font-label-caps text-label-caps uppercase tracking-wider">
            <span class="material-symbols-outlined text-[14px] text-secondary-fixed">emergency</span>
            <span>Layanan Bebas Pulsa 24/7</span>
          </div>
          <span class="material-symbols-outlined text-secondary-fixed text-[24px]">call</span>
        </div>
        <h2 class="font-headline-md text-headline-md font-extrabold tracking-tight mb-1">Padang Siaga 112</h2>
        <p class="font-body-sm text-body-sm text-primary-fixed mb-space-md">
          Untuk situasi darurat keselamatan jiwa, bencana alam, kebakaran, atau kecelakaan segera hubungi call center terpusat.
        </p>
        <div class="flex flex-col gap-2">
          <a href="tel:112" class="w-full py-2.5 px-4 bg-secondary text-on-secondary rounded-lg font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 hover:bg-secondary-container transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">phone_in_talk</span>
            <span>Panggil Hotline 112 Sekarang</span>
          </a>
          <div class="grid grid-cols-2 gap-2 mt-1">
            <a href="tel:113" class="py-2 px-3 bg-white/10 hover:bg-white/20 text-on-primary rounded-lg font-label-md text-label-md flex items-center justify-center gap-1.5 transition-colors">
              <span class="material-symbols-outlined text-[16px] text-error-container">local_fire_department</span>
              <span>Damkar</span>
            </a>
            <a href="tel:118" class="py-2 px-3 bg-white/10 hover:bg-white/20 text-on-primary rounded-lg font-label-md text-label-md flex items-center justify-center gap-1.5 transition-colors">
              <span class="material-symbols-outlined text-[16px] text-primary-fixed">ambulance</span>
              <span>Ambulans</span>
            </a>
          </div>
        </div>
      </div>

      <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
        <div class="flex items-center gap-2 mb-space-md pb-2">
          <span class="material-symbols-outlined text-primary text-[22px]">flowsheet</span>
          <h2 class="font-title-md text-title-md font-bold text-on-surface">Standar Waktu Penyelesaian (SLA)</h2>
        </div>
        <div class="flex flex-col gap-4 relative">
          <div class="absolute left-4 top-2 bottom-6 w-0.5 bg-surface-container-highest"></div>
          <div class="flex items-start gap-3 relative">
            <div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">1</div>
            <div>
              <div class="flex items-center gap-2">
                <span class="font-label-md text-label-md font-bold text-on-surface">Verifikasi &amp; Disposisi</span>
                <span class="font-label-caps text-label-caps bg-secondary/15 text-secondary px-2 py-0.5 rounded">&lt; 2 Jam</span>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Admin Diskominfo memeriksa kelengkapan data &amp; merutekan ke dinas teknis terkait.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 relative">
            <div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">2</div>
            <div>
              <div class="flex items-center gap-2">
                <span class="font-label-md text-label-md font-bold text-on-surface">Tinjauan Lapangan</span>
                <span class="font-label-caps text-label-caps bg-surface-container text-on-surface-variant px-2 py-0.5 rounded">Maks 24 Jam</span>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Regu teknis kecamatan/dinas meluncur ke lokasi untuk validasi tingkat urgensi.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 relative">
            <div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">3</div>
            <div>
              <div class="flex items-center gap-2">
                <span class="font-label-md text-label-md font-bold text-on-surface">Tindakan Eksekusi</span>
                <span class="font-label-caps text-label-caps bg-surface-container text-on-surface-variant px-2 py-0.5 rounded">1 - 3 Hari Kerja</span>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Pengerjaan fisik (pengaspalan, perbaikan PJU, pengangkutan sampah) berjalan.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 relative">
            <div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center font-label-caps text-label-caps font-bold z-10 flex-shrink-0">4</div>
            <div>
              <div class="flex items-center gap-2">
                <span class="font-label-md text-label-md font-bold text-on-surface">Penutupan &amp; Umpan Balik</span>
                <span class="font-label-caps text-label-caps bg-surface-container text-on-surface-variant px-2 py-0.5 rounded">Selesai</span>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Unggah foto hasil pengerjaan dinas &amp; pelapor memberikan nilai kepuasan bintang 1-5.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ARSIP PUBLIK --}}
<section id="arsip-publik" class="w-full bg-surface-container-low py-space-xl">
  <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-md">
      <div>
        <div class="inline-flex items-center gap-1.5 text-secondary font-label-caps text-label-caps uppercase tracking-wider mb-1">
          <span class="material-symbols-outlined text-[16px]">public</span>
          <span>Keterbukaan Informasi Publik Kota Padang</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg font-bold text-on-surface">Pantauan Laporan Terkini Warga</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">
          Setiap laporan masyarakat diverifikasi, diproses, dan dipertanggungjawabkan secara terbuka kepada publik.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
      @forelse (($publicReports ?? []) as $item)
        <a href="{{ route('laporan.lacak', ['kode' => $item->ticket_code]) }}"
           class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-shadow block">
          <div class="flex items-center justify-between mb-2">
            <span class="font-label-caps text-label-caps text-primary font-bold">{{ $item->ticket_code }}</span>
            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $item->status_label ?? $item->status }}</span>
          </div>
          <h3 class="font-title-md text-title-md font-semibold text-on-surface line-clamp-2">{{ $item->title }}</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $item->district->name ?? '' }}</p>
        </a>
      @empty
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-center text-on-surface-variant font-body-sm text-body-sm h-40 md:col-span-2">
          Belum ada data laporan publik untuk ditampilkan.
        </div>
      @endforelse
    </div>
  </div>
</section>

{{-- FAQ --}}
<section class="max-w-[1280px] mx-auto px-6 lg:px-margin py-space-xl w-full">
  <div class="text-center max-w-2xl mx-auto mb-space-lg">
    <span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">Bantuan &amp; Panduan</span>
    <h2 class="font-headline-lg text-headline-lg font-bold text-on-surface mt-1">Pertanyaan yang Sering Diajukan</h2>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
      <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center mb-3">
        <span class="material-symbols-outlined text-[22px]">lock_clock</span>
      </div>
      <h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">Apakah data pribadi saya aman saat melapor?</h3>
      <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
        Ya. Dengan mengaktifkan fitur <strong>Lapor Anonim</strong>, nama dan nomor telepon Anda sepenuhnya disembunyikan dari pantauan umum.
      </p>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
      <div class="w-10 h-10 rounded-lg bg-secondary/15 text-secondary flex items-center justify-center mb-3">
        <span class="material-symbols-outlined text-[22px]">timer</span>
      </div>
      <h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">Berapa lama laporan saya akan ditindaklanjuti?</h3>
      <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
        Verifikasi awal &lt; 2 jam. Peninjauan lokasi maksimal 1×24 jam, tindakan fisik 1–3 hari kerja.
      </p>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
      <div class="w-10 h-10 rounded-lg bg-surface-container-highest text-on-surface flex items-center justify-center mb-3">
        <span class="material-symbols-outlined text-[22px]">contact_support</span>
      </div>
      <h3 class="font-title-md text-title-md font-bold text-on-surface mb-2">Bagaimana jika laporan tidak direspons tepat waktu?</h3>
      <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
        Tiket yang melampaui SLA otomatis berstatus Eskalasi Merah dan diteruskan ke Sekretariat Daerah &amp; Inspektorat.
      </p>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const desc = document.getElementById('description-field');
  const counter = document.getElementById('char-counter');
  if (desc && counter) {
    counter.textContent = `${desc.value.length} / 1000 Karakter`;
    desc.addEventListener('input', () => {
      counter.textContent = `${desc.value.length} / 1000 Karakter`;
    });
  }

  const input = document.getElementById('photo-input');
  const grid = document.getElementById('photo-preview-grid');
  const uploadBox = document.getElementById('photo-upload-box');
  let allFiles = [];

  if (input) {
    input.addEventListener('change', function (e) {
      allFiles = allFiles.concat(Array.from(e.target.files)).slice(0, 5);
      const dt = new DataTransfer();
      allFiles.forEach(f => dt.items.add(f));
      input.files = dt.files;
      grid.querySelectorAll('.preview-item').forEach(el => el.remove());
      allFiles.forEach((file, index) => {
        const url = URL.createObjectURL(file);
        const div = document.createElement('div');
        div.className = 'preview-item relative rounded-lg overflow-hidden h-32 group shadow-sm';
        div.innerHTML = `<img class="w-full h-full object-cover" src="${url}"><button type="button" data-index="${index}" class="remove-photo absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-error text-on-error flex items-center justify-center"><span class="material-symbols-outlined text-[14px]">close</span></button>`;
        grid.insertBefore(div, uploadBox);
      });
      uploadBox.style.display = allFiles.length >= 5 ? 'none' : 'flex';
      grid.querySelectorAll('.remove-photo').forEach(btn => {
        btn.addEventListener('click', function () {
          allFiles.splice(parseInt(this.dataset.index), 1);
          const dt2 = new DataTransfer();
          allFiles.forEach(f => dt2.items.add(f));
          input.files = dt2.files;
          this.closest('.preview-item').remove();
          uploadBox.style.display = allFiles.length >= 5 ? 'none' : 'flex';
        });
      });
    });
  }

  const btnGps = document.getElementById('btn-gps');
  const latField = document.getElementById('latitude-field');
  const lngField = document.getElementById('longitude-field');
  if (btnGps) {
    btnGps.addEventListener('click', function () {
      if (!navigator.geolocation) {
        alert('Perangkat/browser Anda tidak mendukung GPS.');
        return;
      }
      navigator.geolocation.getCurrentPosition(function (pos) {
        latField.value = pos.coords.latitude;
        lngField.value = pos.coords.longitude;
      }, function () {
        alert('Gagal mengambil lokasi GPS. Isi koordinat secara manual.');
      });
    });
  }
});
</script>
@endpush
