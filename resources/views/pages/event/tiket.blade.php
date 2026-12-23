@extends('layouts.app')

@section('title', 'Cek Tiket & Tiket Event Saya')

@section('content')
@php
    $activeCekError = $cekError ?? session('cek_error');
@endphp

<div class="relative w-full overflow-hidden">
    <div class="absolute -top-24 right-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-96 left-0 w-80 h-80 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6 pb-16">

        <!-- Breadcrumb -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    Beranda
                </a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ route('event.index') }}">Event &amp; Budaya</a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <span class="text-primary font-bold">Cek Tiket</span>
            </nav>

            <a href="{{ route('event.index') }}"
               class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-primary font-label-md font-bold transition-colors">
                <span class="material-symbols-outlined text-[18px]">explore</span>
                Jelajahi Event
            </a>
        </div>

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 text-primary mb-1">
                <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                <span class="font-label-caps text-label-caps tracking-widest uppercase font-bold">E-Ticket &amp; Verifikasi</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Cek Tiket Event</h1>
            <p class="font-body-md text-on-surface-variant mt-1">
                Cari dan tampilkan kembali E-Tiket QR Anda menggunakan kode tiket/booking dan email pemesan.
            </p>
        </div>

        <!-- ==================== FORM CEK TIKET PUBLIK ==================== -->
        <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-surface-container mb-10">
            <h2 class="font-title-md text-lg font-extrabold text-on-surface mb-1">Pencarian E-Tiket</h2>
            <p class="text-xs text-on-surface-variant mb-5">
                Masukkan kode tiket (<span class="font-mono">TKT-...</span>) atau kode booking (<span class="font-mono">RP-...</span>) beserta email yang digunakan saat mendaftar.
            </p>

            @if($activeCekError)
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[19px] text-red-600 shrink-0 mt-0.5">error</span>
                    <span>{{ $activeCekError }}</span>
                </div>
            @endif

            <form action="{{ route('event.tiket.cek') }}" method="POST" novalidate class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                @csrf
                <div class="md:col-span-5">
                    <label for="kode_tiket" class="block text-xs font-bold text-on-surface mb-1.5">
                        Kode Tiket / Kode Booking
                    </label>
                    <input type="text"
                           id="kode_tiket"
                           name="kode_tiket"
                           value="{{ old('kode_tiket') }}"
                           placeholder="Contoh: TKT-XXXXXXXX atau RP-XXXXXX-XXXXXX"
                           class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm font-mono text-on-surface focus:outline-none focus:border-primary">
                </div>

                <div class="md:col-span-5">
                    <label for="email" class="block text-xs font-bold text-on-surface mb-1.5">
                        Email Pemesan
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="email@contoh.com"
                           class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface focus:outline-none focus:border-primary">
                </div>

                <div class="md:col-span-2">
                    <button type="submit"
                            class="w-full h-11 inline-flex items-center justify-center gap-2 px-5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[19px]">search</span>
                        <span>Cari</span>
                    </button>
                </div>
            </form>

            @if(isset($cekBooking) && $cekBooking)
                @php
                    $cekEvent  = $cekBooking->event ?? null;
                    $cekStatus = strtolower($cekBooking->payment_status ?? 'pending');
                    $isCekPaid = $cekStatus === 'paid' || (float) ($cekBooking->total_amount ?? 0) <= 0;
                    $cekBadge  = $isCekPaid
                        ? ['Tiket Terbit / Terkonfirmasi', 'bg-emerald-100 text-emerald-800']
                        : ['Menunggu Pembayaran', 'bg-amber-100 text-amber-800'];
                @endphp
                <div class="mt-6 p-5 rounded-2xl bg-emerald-50/50 border border-emerald-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded bg-white border border-emerald-200 text-on-surface">
                                {{ $cekBooking->booking_code }}
                            </span>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $cekBadge[1] }}">
                                {{ $cekBadge[0] }}
                            </span>
                        </div>
                        <h3 class="font-title-md text-base font-extrabold text-on-surface">
                            {{ $cekEvent->title ?? 'Event Budaya RuangPadang' }}
                        </h3>
                        <p class="text-xs text-on-surface-variant">
                            Pemesan: <strong>{{ $cekBooking->customer_name ?? $cekBooking->nama_pemesan ?? '-' }}</strong>
                            &bull; {{ $cekBooking->customer_email ?? $cekBooking->email ?? '-' }}
                            &bull; {{ $cekBooking->ticketItems->count() }} Tiket
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        @if($isCekPaid && Route::has('checkout.etiket'))
                            <a href="{{ route('checkout.etiket', $cekBooking->booking_code) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-xs font-bold transition">
                                <span class="material-symbols-outlined text-[17px]">qr_code_2</span>
                                <span>Buka E-Tiket QR</span>
                            </a>
                        @endif
                        @if($cekEvent && $cekEvent->slug)
                            <a href="{{ route('event.show', $cekEvent->slug) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-surface-container border border-surface-container-highest text-on-surface text-xs font-bold transition">
                                <span>Detail Event</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- ==================== DAFTAR TIKET SAYA (BAGI AKUN LOGIN) ==================== -->
        <div class="mb-4">
            <h2 class="font-headline-sm text-xl text-on-surface font-bold">Riwayat Tiket Akun Saya</h2>
        </div>

        @guest
            <div class="bg-surface-container-lowest rounded-2xl p-8 text-center shadow-sm max-w-lg mx-auto my-4">
                <div class="w-14 h-14 rounded-2xl bg-primary-fixed flex items-center justify-center mx-auto mb-3">
                    <span class="material-symbols-outlined text-primary text-2xl">lock</span>
                </div>
                <h3 class="font-headline-sm text-lg text-on-surface font-bold mb-1.5">Masuk untuk Riwayat Akun</h3>
                <p class="font-body-sm text-on-surface-variant mb-5">
                    Anda tetap dapat memeriksa tiket tanpa login melalui form <strong>Pencarian E-Tiket</strong> di atas, atau masuk untuk melihat riwayat transaksi akun Anda.
                </p>
                @if(Route::has('login'))
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md font-bold transition-colors">
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    Masuk Sekarang
                </a>
                @endif
            </div>
        @else
            @if(isset($bookings) && $bookings->count() > 0)
                <div class="space-y-4">
                    @foreach($bookings as $booking)
                    @php
                        $event      = $booking->event ?? null;
                        $code       = $booking->booking_code ?? ('TKT-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT));
                        $qty        = $booking->quantity ?? $booking->jumlah ?? 1;
                        $total      = $booking->total_price ?? $booking->total_amount ?? $booking->total ?? 0;
                        $rawStatus  = strtolower($booking->payment_status ?? 'confirmed');

                        $statusBadge = match($rawStatus) {
                            'paid', 'confirmed', 'approved', 'success', 'active' => ['Terkonfirmasi', 'bg-green-100 text-green-800'],
                            'pending', 'unpaid' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-800'],
                            'cancelled', 'rejected', 'expired' => ['Dibatalkan', 'bg-red-100 text-red-800'],
                            default => [ucfirst($rawStatus), 'bg-surface-container text-on-surface'],
                        };

                        $startDate = ($event && $event->start_date) ? \Carbon\Carbon::parse($event->start_date) : null;
                    @endphp

                    <div class="bg-surface-container-lowest rounded-2xl p-5 sm:p-6 shadow-sm border border-surface-container flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-xl bg-primary-fixed flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-primary text-3xl">qr_code_2</span>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                    <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded bg-surface-container text-on-surface">
                                        {{ $code }}
                                    </span>
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $statusBadge[1] }}">
                                        {{ $statusBadge[0] }}
                                    </span>
                                </div>

                                <h3 class="font-title-md text-title-md text-on-surface font-bold">
                                    {{ $event->title ?? 'Tiket Event Budaya' }}
                                </h3>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-on-surface-variant mt-2">
                                    @if($startDate)
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[15px] text-primary">calendar_month</span>
                                        {{ $startDate->translatedFormat('d M Y') }}
                                    </span>
                                    @endif

                                    @if($event && ($event->venue_name || $event->address))
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[15px] text-primary">pin_drop</span>
                                        {{ $event->venue_name ?? $event->address }}
                                    </span>
                                    @endif

                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[15px] text-primary">group</span>
                                        {{ $qty }} Tiket
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex sm:items-center justify-between lg:justify-end gap-4 pt-4 lg:pt-0 border-t lg:border-t-0 border-surface-container">
                            <div class="lg:text-right">
                                <p class="text-xs text-on-surface-variant">Total Pembayaran</p>
                                <p class="font-bold text-base text-primary">
                                    {{ $total > 0 ? 'Rp ' . number_format($total, 0, ',', '.') : 'Gratis' }}
                                </p>
                            </div>

                            @if($event && $event->slug)
                            <a href="{{ route('event.show', $event->slug) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md font-bold transition-colors shrink-0">
                                Detail Event
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator && $bookings->hasPages())
                <div class="mt-8">
                    {{ $bookings->links() }}
                </div>
                @endif
            @else
                <div class="bg-surface-container-lowest rounded-2xl py-12 px-6 text-center shadow-sm">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant/60 mb-3 block">confirmation_number</span>
                    <h3 class="font-headline-sm text-lg text-on-surface font-bold mb-1.5">Belum Ada Tiket di Akun Ini</h3>
                    <p class="font-body-sm text-on-surface-variant max-w-md mx-auto">
                        Jika Anda membeli tiket tanpa login, gunakan form <strong>Pencarian E-Tiket</strong> di atas.
                    </p>
                </div>
            @endif
        @endguest

    </div>
</div>

@endsection
