@extends('layouts.app')

@section('title', 'Pembayaran Midtrans - ' . ($checkout['event_title'] ?? 'Checkout Event'))

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $pemesan     = $checkout['pemesan'] ?? [];
    $bookingCode = $booking->booking_code ?? ($checkout['booking_code'] ?? '-');
    $clientKey   = config('services.midtrans.client_key');
    $snapJsUrl   = config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';

    $statusUrl   = route('checkout.status', ['booking_code' => $bookingCode]);
    $redirectUrl = $etiketUrl ?? route('checkout.etiket', ['booking_code' => $bookingCode]);

    $normalizedItems = collect($checkout['items'] ?? [])->map(function ($item) {
        $qty      = (int) ($item['quantity'] ?? $item['qty'] ?? 1);
        $price    = (float) ($item['price'] ?? $item['unit_price'] ?? 0);
        $subtotal = (float) ($item['subtotal'] ?? ($price * $qty));

        return [
            'name'     => $item['name'] ?? $item['ticket_name'] ?? 'Tiket Event',
            'quantity' => $qty,
            'price'    => $price,
            'subtotal' => $subtotal,
        ];
    });

    $totalTicketsCount = (int) $normalizedItems->sum('quantity');
    $total             = isset($checkout['total'])
        ? (float) $checkout['total']
        : (float) $normalizedItems->sum('subtotal');
    $isFree            = $total <= 0;
@endphp

<div class="w-full bg-surface min-h-screen pt-6 pb-16">
    <div class="max-w-[1120px] mx-auto px-6 lg:px-margin">

        <!-- Stepper Progress -->
        <div class="bg-surface-container-lowest p-4 sm:p-5 rounded-2xl shadow-sm mb-8">
            <div class="flex items-center justify-between max-w-2xl mx-auto">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-emerald-600 text-white font-bold text-sm flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                    </span>
                    <span class="font-label-lg text-sm font-semibold text-on-surface-variant hidden sm:inline">Pilih Tiket</span>
                </div>
                <div class="flex-1 h-0.5 bg-emerald-600 mx-3"></div>
                <a href="{{ route('checkout.step2') }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-emerald-600 text-white font-bold text-sm flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                    </span>
                    <span class="font-label-lg text-sm font-semibold text-on-surface-variant hidden sm:inline">Data Pemesan</span>
                </a>
                <div class="flex-1 h-0.5 bg-primary mx-3"></div>
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary font-bold text-sm flex items-center justify-center">3</span>
                    <span class="font-label-lg text-sm font-bold text-primary">Pembayaran</span>
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Kolom Kiri (7 Kolom): Pembayaran Midtrans Sandbox -->
            <div class="lg:col-span-7">
                <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl shadow-sm text-center space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[16px]">qr_code_2</span>
                        <span>{{ $isFree ? 'Penerbitan E-Tiket Otomatis' : 'Midtrans Sandbox Payment' }}</span>
                    </div>

                    <h1 class="font-headline-md text-headline-md text-on-surface font-bold">
                        {{ $isFree ? 'Memproses E-Tiket Gratis Anda...' : 'Selesaikan Pembayaran QRIS' }}
                    </h1>

                    @if(! $isFree)
                        <p class="font-body-sm text-on-surface-variant max-w-md mx-auto">
                            Klik tombol di bawah untuk memunculkan jendela QRIS Midtrans Sandbox. Sistem akan otomatis mendeteksi status lunas setelah pembayaran diselesaikan.
                        </p>

                        <!-- Kartu Ringkasan Tagihan Midtrans -->
                        <div id="qris-card-box"
                             class="max-w-sm mx-auto p-5 rounded-2xl bg-white border-2 border-surface-container-highest shadow-sm space-y-4 transition-all">
                            <div class="flex items-center justify-between text-xs font-extrabold text-gray-800 border-b border-gray-100 pb-2.5">
                                <span>MIDTRANS SANDBOX</span>
                                <span class="text-primary font-mono">{{ $bookingCode }}</span>
                            </div>

                            <div class="py-1">
                                <p class="text-[11px] text-gray-500">Total Nominal Pembayaran</p>
                                <p class="text-2xl font-extrabold text-primary mt-0.5">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </p>
                            </div>

                            @if(!empty($snapError))
                                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs text-left">
                                    <strong>Konfigurasi Midtrans Belum Siap:</strong> {{ $snapError }}
                                </div>
                            @elseif(!empty($snapToken) && !empty($clientKey))
                                <button type="button"
                                        id="btn-pay-midtrans"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg font-bold shadow-md transition-all cursor-pointer">
                                    <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                                    <span>Tampilkan QRIS &amp; Bayar Sekarang</span>
                                </button>
                            @else
                                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                                    <code>MIDTRANS_CLIENT_KEY</code> belum diatur di file <code>.env</code>.
                                </div>
                            @endif
                        </div>

                        <!-- Status Menunggu Pembayaran -->
                        <div id="status-waiting-box"
                             class="max-w-md mx-auto p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex items-center justify-center gap-2.5">
                            <span class="w-3 h-3 rounded-full bg-amber-500 animate-ping shrink-0"></span>
                            <span>
                                Menunggu konfirmasi pembayaran dari Midtrans Sandbox...
                            </span>
                        </div>

                        <!-- Banner Status Berhasil + Timer Redirect 3 Detik -->
                        <div id="status-paid-box"
                             class="hidden max-w-md mx-auto p-5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 space-y-1.5">
                            <div class="flex items-center justify-center gap-2 text-emerald-700 font-extrabold text-base">
                                <span class="material-symbols-outlined text-[22px]">check_circle</span>
                                <span>Pembayaran Midtrans Berhasil!</span>
                            </div>
                            <p class="text-xs sm:text-sm text-emerald-800">
                                Pembayaran terverifikasi. Mengalihkan ke E-Tiket dalam <strong id="redirect-countdown" class="text-base font-extrabold text-emerald-700">3</strong> detik...
                            </p>
                        </div>
                    @else
                        <div class="max-w-md mx-auto p-5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 space-y-1.5">
                            <div class="flex items-center justify-center gap-2 text-emerald-700 font-extrabold text-base">
                                <span class="material-symbols-outlined text-[22px]">check_circle</span>
                                <span>Tiket Gratis Dikonfirmasi!</span>
                            </div>
                            <p class="text-xs sm:text-sm text-emerald-800">
                                Menerbitkan E-Tiket Anda dalam <strong id="redirect-countdown" class="text-base font-extrabold text-emerald-700">3</strong> detik...
                            </p>
                        </div>
                    @endif

                    <div class="pt-2">
                        <a href="{{ route('checkout.step2') }}" class="text-xs font-semibold text-on-surface-variant hover:text-primary">
                            ← Kembali ke Data Pemesan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (5 Kolom): Rincian Pemesan & Pesanan -->
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-title-md text-title-md text-on-surface font-bold">Detail Pemesan</h2>
                        <span class="text-xs font-mono font-bold text-primary bg-primary/10 px-2.5 py-1 rounded-md">
                            {{ $bookingCode }}
                        </span>
                    </div>

                    <div class="space-y-1.5 text-xs text-on-surface-variant bg-surface-container-low p-4 rounded-xl">
                        <p><strong class="text-on-surface">Nama:</strong> {{ $pemesan['nama'] ?? '-' }}</p>
                        <p><strong class="text-on-surface">NIK:</strong> {{ $pemesan['nik'] ?? '-' }}</p>
                        <p><strong class="text-on-surface">Email:</strong> {{ $pemesan['email'] ?? '-' }}</p>
                        <p><strong class="text-on-surface">No. HP:</strong> {{ $pemesan['phone'] ?? '-' }}</p>
                    </div>

                    <div class="border-t border-surface-container pt-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-title-md text-sm text-on-surface font-bold">{{ $checkout['event_title'] }}</h3>
                            <span class="text-[11px] font-bold text-primary shrink-0">{{ $totalTicketsCount }} Tiket</span>
                        </div>
                        @foreach($normalizedItems as $item)
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-on-surface-variant">{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                            <span class="font-bold text-on-surface">
                                {{ $item['subtotal'] > 0 ? 'Rp ' . number_format($item['subtotal'], 0, ',', '.') : 'Gratis' }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-surface-container pt-3 flex items-center justify-between">
                        <span class="font-bold text-sm text-on-surface">Total</span>
                        <span class="font-extrabold text-lg text-primary">
                            {{ $total > 0 ? 'Rp ' . number_format($total, 0, ',', '.') : 'Gratis' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@if(! $isFree && !empty($clientKey))
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isFree      = {{ $isFree ? 'true' : 'false' }};
    const snapToken   = @json($snapToken ?? null);
    const statusUrl   = @json($statusUrl);
    const redirectUrl = @json($redirectUrl);
    const waitingBox  = document.getElementById('status-waiting-box');
    const paidBox     = document.getElementById('status-paid-box');
    const qrisBox     = document.getElementById('qris-card-box');
    const countdownEl = document.getElementById('redirect-countdown');
    const payBtn      = document.getElementById('btn-pay-midtrans');

    let isRedirecting = false;
    let pollInterval  = null;

    const startRedirectTimer = (targetUrl = redirectUrl) => {
        if (isRedirecting) return;
        isRedirecting = true;

        if (pollInterval) clearInterval(pollInterval);

        if (waitingBox) waitingBox.classList.add('hidden');
        if (paidBox) paidBox.classList.remove('hidden');
        if (qrisBox) {
            qrisBox.classList.remove('border-surface-container-highest');
            qrisBox.classList.add('border-emerald-500', 'ring-4', 'ring-emerald-100');
        }

        let secondsLeft = 3;
        if (countdownEl) countdownEl.textContent = secondsLeft;

        const timer = setInterval(() => {
            secondsLeft -= 1;
            if (countdownEl && secondsLeft >= 0) {
                countdownEl.textContent = secondsLeft;
            }
            if (secondsLeft <= 0) {
                clearInterval(timer);
                window.location.href = targetUrl;
            }
        }, 1000);
    };

    if (isFree) {
        startRedirectTimer(redirectUrl);
        return;
    }

    const verifyStatusFromServer = async () => {
        try {
            const res  = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (data && data.paid) {
                startRedirectTimer(data.redirect_url || redirectUrl);
            }
        } catch (err) {
            // Abaikan gangguan jaringan sementara
        }
    };

    const openMidtransPopup = () => {
        if (!snapToken || typeof window.snap === 'undefined') return;

        window.snap.pay(snapToken, {
            onSuccess: function () {
                verifyStatusFromServer();
            },
            onPending: function () {
                // Tetap lanjut polling sampai simulator Sandbox dibayar
            },
            onError: function () {
                alert('Terjadi kesalahan saat memproses pembayaran di Midtrans Sandbox.');
            },
            onClose: function () {
                // User menutup popup; tombol "Tampilkan QRIS & Bayar Sekarang" tetap bisa diklik ulang
            }
        });
    };

    // Polling setiap 3 detik ke endpoint status Midtrans
    pollInterval = setInterval(verifyStatusFromServer, 3000);

    if (payBtn) {
        payBtn.addEventListener('click', openMidtransPopup);
    }

    // Otomatis buka popup Midtrans Snap saat halaman selesai dimuat
    if (snapToken) {
        setTimeout(openMidtransPopup, 400);
    }
});
</script>
@endsection
