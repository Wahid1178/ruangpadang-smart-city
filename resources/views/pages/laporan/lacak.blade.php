@extends('layouts.app')

@section('title', isset($report) ? 'Lacak ' . $report->ticket_code : 'Lacak Status Aduan')

@section('content')

@php
  $kode = $report->ticket_code ?? request('kode', '');
  $status = $report->status ?? null;
  // status steps: submitted | verified | disposition | in_progress | resolved
  $steps = [
    'submitted'   => 1,
    'verified'    => 2,
    'disposition' => 2,
    'in_progress' => 3,
    'resolved'    => 4,
    'closed'      => 4,
  ];
  $currentStep = $steps[$status] ?? ($report ? 1 : 0);
  $statusLabels = [
    'submitted'   => 'Menunggu Verifikasi',
    'verified'    => 'Terverifikasi',
    'disposition' => 'Disposisi OPD',
    'in_progress' => 'Dalam Pengerjaan (In Progress)',
    'resolved'    => 'Selesai (Resolved)',
    'closed'      => 'Ditutup',
  ];
  $statusLabel = $statusLabels[$status] ?? ($kode ? 'Tidak ditemukan' : 'Masukkan kode tiket');
@endphp

{{-- Breadcrumb --}}
<section class="w-full bg-surface-container-low/70 backdrop-blur-sm py-space-sm shadow-sm">
  <div class="max-w-[1280px] mx-auto px-6 lg:px-margin flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
    <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-space-xs font-label-md text-label-md text-on-surface-variant">
      <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
        <span class="material-symbols-outlined text-[16px]">home</span>
        <span>Beranda</span>
      </a>
      <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
      <a class="hover:text-primary transition-colors" href="{{ route('laporan.index') }}">Laporan Warga</a>
      <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
      <span class="text-on-surface">Lacak Status Aduan</span>
      @if ($kode)
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="font-bold text-primary tracking-wide">#{{ $kode }}</span>
      @endif
    </nav>
    <div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
      <span class="inline-block w-2 h-2 rounded-full bg-secondary animate-ping"></span>
      <span>Sinkronisasi Terbuka: Transparansi Sipil Kota Padang</span>
    </div>
  </div>
</section>

{{-- Search bar --}}
<section class="w-full bg-surface-container-lowest shadow-sm">
  <div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-space-md">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
      <form action="{{ route('laporan.lacak') }}" method="GET" class="flex-1 max-w-2xl flex flex-col sm:flex-row items-stretch gap-space-xs">
        <div class="relative flex-1">
          <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
          <input
            class="w-full h-11 pl-11 pr-4 bg-surface-container-low text-on-surface font-label-lg text-label-lg rounded-lg focus:outline-none focus:bg-surface-container transition-all"
            placeholder="Masukkan nomor tiket atau No. Handphone..."
            type="text"
            name="kode"
            value="{{ $kode }}"
            required
          />
        </div>
        <button class="h-11 px-6 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-lg hover:bg-primary transition-all flex items-center justify-center gap-space-xs shadow-sm" type="submit">
          <span class="material-symbols-outlined text-[18px]">manage_search</span>
          <span>Cari Tiket</span>
        </button>
      </form>

      @if ($report)
        <div class="flex items-center gap-space-sm bg-surface-container-low px-4 py-2 rounded-xl">
          <div class="relative flex items-center justify-center">
            <span class="w-3 h-3 rounded-full {{ $currentStep >= 4 ? 'bg-secondary' : 'bg-secondary-container' }}"></span>
            <span class="absolute w-3 h-3 rounded-full bg-secondary animate-ping opacity-75"></span>
          </div>
          <div class="flex flex-col">
            <span class="font-label-caps text-label-caps uppercase text-on-secondary-container tracking-wider">Status Pemrosesan</span>
            <span class="font-title-md text-title-md text-on-surface font-bold">{{ $statusLabel }}</span>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>

<div class="w-full max-w-[1280px] mx-auto px-6 lg:px-margin py-space-lg flex flex-col gap-space-lg">

  @if (session('error') || ($kode && ! $report))
    <div class="p-4 rounded-xl bg-error/10 text-error border border-error/20 flex items-start gap-3">
      <span class="material-symbols-outlined text-[24px]">error</span>
      <div>
        <p class="font-semibold">Tiket tidak ditemukan</p>
        <p class="text-sm mt-1">Kode <strong>{{ $kode }}</strong> tidak terdaftar. Periksa kembali nomor tiket atau hubungi Diskominfo Padang.</p>
        <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-1 mt-2 text-sm font-semibold underline">Kembali ke formulir laporan</a>
      </div>
    </div>
  @endif

  @if (! $kode)
    <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm text-center">
      <span class="material-symbols-outlined text-[48px] text-outline mb-3">confirmation_number</span>
      <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Lacak Status Aduan Anda</h2>
      <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-md mx-auto">
        Masukkan nomor tiket (contoh: RP-ADU-2025-0849) pada kolom pencarian di atas.
      </p>
      <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
        <span class="material-symbols-outlined text-[18px]">edit_note</span>
        Buat Laporan Baru
      </a>
    </div>
  @endif

  @if ($report)
    {{-- Hero card --}}
    <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-6 lg:p-space-lg flex flex-col gap-space-lg relative overflow-hidden">
      <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-space-md">
        <div class="flex flex-col gap-space-xs max-w-4xl">
          <div class="flex flex-wrap items-center gap-2">
            @if ($report->priority ?? false)
              <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps uppercase tracking-wider">
                {{ $report->priority_label ?? 'Prioritas' }}
              </span>
            @endif
            <span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase tracking-wider">
              {{ $report->category->name ?? 'Pengaduan' }}
            </span>
            <span class="text-on-surface-variant font-body-sm text-body-sm flex items-center gap-1">
              <span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
              ID Tiket Terdaftar Resmi
            </span>
          </div>
          <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold leading-tight pt-1">
            {{ $report->title }}
          </h1>
          <p class="font-body-md text-body-md text-on-surface-variant">
            {{ $report->description }}
          </p>
        </div>
      </div>

      {{-- Metadata --}}
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-surface-container rounded-xl">
        <div class="flex flex-col">
          <span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Tanggal Laporan</span>
          <span class="font-title-md text-title-md text-on-surface font-semibold">
            {{ $report->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
          </span>
        </div>
        <div class="flex flex-col">
          <span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kategori Wilayah</span>
          <span class="font-title-md text-title-md text-on-surface font-semibold">
            {{ $report->district->name ?? ($report->sub_district ?? '-') }}
          </span>
        </div>
        <div class="flex flex-col">
          <span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Dinas Terkait (PIC)</span>
          <span class="font-title-md text-title-md text-on-surface font-semibold">
            {{ $report->department->name ?? ($report->category->department->name ?? '-') }}
          </span>
        </div>
        <div class="flex flex-col">
          <span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Pelapor</span>
          <span class="font-title-md text-title-md text-on-surface font-semibold flex items-center gap-1">
            {{ $report->is_anonymous ? 'Anonim' : ($report->reporter_name ?? 'Warga') }}
            @unless ($report->is_anonymous)
              <span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
            @endunless
          </span>
        </div>
      </div>

      {{-- 4-stage stepper --}}
      <div class="w-full pt-2">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 relative">
          @php
            $stageDefs = [
              1 => ['label' => 'Verifikasi Admin', 'desc' => 'Laporan divalidasi admin'],
              2 => ['label' => 'Disposisi Instansi', 'desc' => 'Diteruskan ke dinas terkait'],
              3 => ['label' => 'Penanganan Lapangan', 'desc' => 'Tim teknis bekerja di lokasi'],
              4 => ['label' => 'Tuntas & Uji Fungsi', 'desc' => 'Konfirmasi perbaikan selesai'],
            ];
          @endphp
          @foreach ($stageDefs as $num => $stage)
            @php
              $done = $currentStep > $num;
              $active = $currentStep === $num;
            @endphp
            <div class="flex flex-col gap-2 p-3 rounded-lg transition-all
              {{ $active ? 'bg-primary-fixed text-on-primary-fixed shadow-sm lg:-translate-y-1' : ($done ? 'bg-surface-container-low' : 'bg-surface-container-low opacity-60') }}">
              <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-label-md
                  {{ $done ? 'bg-secondary-fixed text-on-secondary-fixed' : ($active ? 'bg-primary text-on-primary' : 'bg-surface-container-highest text-on-surface-variant') }}">
                  @if ($done)
                    <span class="material-symbols-outlined text-[16px]">check</span>
                  @elseif ($active)
                    <span class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span>
                  @else
                    {{ $num }}
                  @endif
                </span>
                <span class="font-label-caps text-label-caps font-bold uppercase
                  {{ $active ? 'text-primary' : ($done ? 'text-secondary' : 'text-on-surface-variant') }}">
                  Tahap {{ $num }} • {{ $done ? 'Selesai' : ($active ? 'Sedang Berjalan' : 'Menunggu') }}
                </span>
              </div>
              <p class="font-title-md text-title-md font-semibold {{ $active ? 'text-on-primary-fixed' : 'text-on-surface' }}">{{ $stage['label'] }}</p>
              <span class="font-body-sm text-body-sm {{ $active ? 'text-on-primary-fixed-variant' : 'text-on-surface-variant' }}">{{ $stage['desc'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Timeline + lokasi --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
      <div class="lg:col-span-8 flex flex-col gap-space-lg">
        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-[24px]">history_toggle_off</span>
              <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Kronologi &amp; Riwayat Tindak Lanjut</h2>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md">
              {{ ($logs ?? collect())->count() }} Catatan Status
            </span>
          </div>

          <div class="relative pl-6 space-y-6 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-surface-container-highest">
            @forelse (($logs ?? collect()) as $log)
              <div class="relative flex flex-col gap-1">
                <span class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[14px]">{{ $log->icon ?? 'update' }}</span>
                </span>
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <span class="font-title-md text-title-md font-bold text-primary">{{ $log->title ?? $log->status }}</span>
                  <span class="font-label-md text-label-md text-on-surface-variant">
                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                  </span>
                </div>
                <p class="font-body-md text-body-md text-on-surface">{{ $log->note ?? $log->description }}</p>
              </div>
            @empty
              <div class="relative flex flex-col gap-1">
                <span class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center">
                  <span class="material-symbols-outlined text-[14px]">check</span>
                </span>
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <span class="font-title-md text-title-md font-semibold text-on-surface">Laporan Diterima dari Warga</span>
                  <span class="font-label-md text-label-md text-on-surface-variant">
                    {{ $report->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                  </span>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant">
                  Laporan dibuat melalui portal RuangPadang. Menunggu verifikasi admin.
                </p>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      <div class="lg:col-span-4 flex flex-col gap-space-lg">
        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
          <h3 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-1.5">
            <span class="material-symbols-outlined text-primary text-[20px]">fmd_good</span>
            Titik Lokasi Pengaduan
          </h3>
          <div class="space-y-2">
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined text-on-surface-variant text-[18px] mt-0.5">near_me</span>
              <p class="font-body-sm text-body-sm text-on-surface leading-relaxed">
                {{ $report->address_note ?? '-' }}
                @if ($report->sub_district ?? false)
                  , {{ $report->sub_district }}
                @endif
                @if ($report->district->name ?? false)
                  , {{ $report->district->name }}
                @endif
              </p>
            </div>
            @if ($report->latitude && $report->longitude)
              <div class="flex items-center justify-between pt-2 text-on-surface-variant font-label-caps text-label-caps">
                <span>LAT: {{ $report->latitude }}</span>
                <span>LONG: {{ $report->longitude }}</span>
              </div>
              <a
                href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center gap-1 text-primary font-label-md text-label-md hover:underline"
              >
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                Buka di Google Maps
              </a>
            @endif
          </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col gap-space-md">
          <h3 class="font-title-md text-title-md text-on-surface font-bold">Bagikan Tautan Transparansi</h3>
          <div class="grid grid-cols-3 gap-2">
            <button type="button" class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-label-md font-label-md transition-colors gap-1"
              onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan tiket berhasil disalin!');">
              <span class="material-symbols-outlined text-[20px]">content_copy</span>
              <span>Salin</span>
            </button>
            <a class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-label-md font-label-md transition-colors gap-1"
               href="https://api.whatsapp.com/send?text={{ urlencode('Lacak Laporan RuangPadang ' . $kode . ' ' . url()->current()) }}"
               target="_blank">
              <span class="material-symbols-outlined text-[20px] text-secondary">chat</span>
              <span>WhatsApp</span>
            </a>
            <a class="flex flex-col items-center justify-center p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-label-md font-label-md transition-colors gap-1"
               href="https://twitter.com/intent/tweet?text={{ urlencode('Memantau progres laporan di RuangPadang #' . $kode) }}"
               target="_blank">
              <span class="material-symbols-outlined text-[20px]">share</span>
              <span>X / Twitter</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  @endif

  {{-- Emergency banner --}}
  <div class="w-full bg-primary text-on-primary rounded-xl shadow-md p-6 lg:p-space-lg flex flex-col lg:flex-row items-center justify-between gap-space-lg relative overflow-hidden">
    <div class="flex items-start gap-4 z-10 max-w-2xl">
      <div class="w-12 h-12 rounded-xl bg-on-primary/10 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[28px] text-secondary-fixed">emergency</span>
      </div>
      <div class="flex flex-col gap-1">
        <span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary-fixed">Tanggap Darurat Terintegrasi</span>
        <h3 class="font-headline-md text-headline-md font-bold text-white">Menemui Kejadian Kritis yang Mengancam Jiwa?</h3>
        <p class="font-body-md text-body-md text-white/80">
          Segera hubungi <strong>Padang Siaga 112</strong> untuk penanganan medis dan armada darurat seketika.
        </p>
      </div>
    </div>
    <div class="flex flex-col sm:flex-row items-center gap-3 w-full lg:w-auto z-10">
      <a class="w-full sm:w-auto px-6 py-3 rounded-lg bg-secondary-fixed text-on-secondary-fixed font-title-md text-title-md font-bold hover:bg-secondary-fixed-dim transition-all text-center flex items-center justify-center gap-2 shadow" href="tel:112">
        <span class="material-symbols-outlined text-[20px]">call</span>
        <span>Panggil 112 Sekarang</span>
      </a>
      <a class="w-full sm:w-auto px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 text-white font-title-md text-title-md font-semibold transition-all text-center flex items-center justify-center gap-2" href="{{ route('laporan.index') }}">
        <span>Buat Aduan Baru</span>
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </div>
  </div>

</div>
@endsection
