@extends('layouts.app')

@section('title', 'Data Pemesan - ' . ($checkout['event_title'] ?? 'Checkout Event'))

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $pemesan = $checkout['pemesan'] ?? [];
    $user    = auth()->user();

    if (Route::has('checkout.storeStep2')) {
        $step2Action = route('checkout.storeStep2');
    } elseif (Route::has('checkout.step2.store')) {
        $step2Action = route('checkout.step2.store');
    } else {
        $step2Action = url('/checkout/step2');
    }

    $promoCheckUrl = Route::has('checkout.promo.check')
        ? route('checkout.promo.check')
        : null;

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
    $baseSubtotal      = isset($checkout['subtotal'])
        ? (float) $checkout['subtotal']
        : (float) $normalizedItems->sum('subtotal');

    $activePromoCode   = old('promo_code', $checkout['promo_code'] ?? '');
    $activeDiscount    = (float) ($checkout['discount_amount'] ?? 0);
    $activePromoLabel  = $checkout['promo_label'] ?? null;
    $computedTotal     = max(0, $baseSubtotal - $activeDiscount);
@endphp

<div class="w-full bg-surface min-h-screen pt-6 pb-16">
    <div class="max-w-[1120px] mx-auto px-6 lg:px-margin">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-6 overflow-x-auto whitespace-nowrap">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[16px]">home</span>
                Beranda
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('event.show', $checkout['event_slug']) }}">
                {{ $checkout['event_title'] }}
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-bold">Data Pemesan</span>
        </nav>

        <!-- Stepper Progress -->
        <div class="bg-surface-container-lowest p-4 sm:p-5 rounded-2xl shadow-sm mb-8">
            <div class="flex items-center justify-between max-w-2xl mx-auto">
                <a href="{{ route('checkout.step1', $checkout['event_slug']) }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-emerald-600 text-white font-bold text-sm flex items-center justify-center">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                    </span>
                    <span class="font-label-lg text-sm font-semibold text-on-surface-variant hidden sm:inline">Pilih Tiket</span>
                </a>
                <div class="flex-1 h-0.5 bg-primary mx-3"></div>
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary font-bold text-sm flex items-center justify-center">2</span>
                    <span class="font-label-lg text-sm font-bold text-primary">Data Pemesan</span>
                </div>
                <div class="flex-1 h-0.5 bg-surface-container-highest mx-3"></div>
                <div class="flex items-center gap-2.5 opacity-60">
                    <span class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant font-bold text-sm flex items-center justify-center">3</span>
                    <span class="font-label-lg text-sm font-semibold text-on-surface-variant hidden sm:inline">Pembayaran</span>
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-200 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-error-container text-on-error-container">
                <p class="font-bold text-sm mb-1">Periksa kembali data identitas &amp; promo Anda:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $step2Action }}" method="POST" id="checkout-step2-form">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Kolom Kiri (7 Kolom): Form Data Pemesan -->
                <div class="lg:col-span-7">
                    <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl shadow-sm space-y-5">
                        <div>
                            <h1 class="font-headline-md text-headline-md text-on-surface font-bold mb-1">
                                Identitas Pemesan Tiket
                            </h1>
                            <p class="font-body-sm text-on-surface-variant">
                                E-Tiket digital dan kode pemesanan akan diterbitkan atas nama identitas berikut.
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="nama" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                Nama Lengkap Sesuai KTP <span class="text-error">*</span>
                            </label>
                            <input type="text"
                                   id="nama"
                                   name="nama"
                                   value="{{ old('nama', $pemesan['nama'] ?? ($user->name ?? '')) }}"
                                   placeholder="Masukkan nama lengkap Anda"
                                   required
                                   class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                        </div>

                        <div class="space-y-1.5">
                            <label for="nik" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                Nomor Induk Kependudukan (NIK) <span class="text-error">*</span>
                            </label>
                            <input type="text"
                                   id="nik"
                                   name="nik"
                                   inputmode="numeric"
                                   maxlength="16"
                                   value="{{ old('nik', $pemesan['nik'] ?? '') }}"
                                   placeholder="16 digit NIK"
                                   required
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                                   class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-mono focus:outline-none focus:ring-2 focus:ring-primary" />
                            <p class="text-xs text-on-surface-variant">Digunakan untuk validasi masuk ke area event.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="email" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Alamat Email <span class="text-error">*</span>
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $pemesan['email'] ?? ($user->email ?? '')) }}"
                                       placeholder="email@domain.com"
                                       required
                                       class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                            </div>

                            <div class="space-y-1.5">
                                <label for="phone" class="block font-label-lg text-label-lg text-on-surface font-semibold">
                                    Nomor WhatsApp / HP <span class="text-error">*</span>
                                </label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $pemesan['phone'] ?? '') }}"
                                       placeholder="081234567890"
                                       required
                                       class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md focus:outline-none focus:ring-2 focus:ring-primary" />
                            </div>
                        </div>

                        <div class="pt-4 border-t border-surface-container flex flex-col sm:flex-row items-center justify-between gap-3">
                            <a href="{{ route('checkout.step1', $checkout['event_slug']) }}"
                               class="w-full sm:w-auto px-5 py-3 rounded-xl bg-surface-container text-on-surface font-label-lg font-semibold text-center hover:bg-surface-container-high transition-colors">
                                ← Ubah Jumlah &amp; Jenis Tiket
                            </a>

                            <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg font-bold shadow-md transition-all cursor-pointer">
                                <span>Lanjut ke Pembayaran</span>
                                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (5 Kolom): Ringkasan Tiket + Input Kode Promo / Diskon Kuliner -->
                <div class="lg:col-span-5">
                    <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label-caps text-label-caps uppercase text-primary font-bold">Ringkasan Tiket</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary text-xs font-extrabold">
                                    {{ $totalTicketsCount }} Tiket
                                </span>
                            </div>
                            <h2 class="font-title-md text-title-md text-on-surface font-bold mt-1">
                                {{ $checkout['event_title'] }}
                            </h2>
                        </div>

                        <div class="border-y border-surface-container py-3 space-y-2.5">
                            @foreach($normalizedItems as $item)
                            <div class="flex items-center justify-between text-sm">
                                <div>
                                    <p class="font-semibold text-on-surface">{{ $item['name'] }}</p>
                                    <p class="text-xs text-on-surface-variant">
                                        {{ $item['quantity'] }} x {{ $item['price'] > 0 ? 'Rp ' . number_format($item['price'], 0, ',', '.') : 'Gratis' }}
                                    </p>
                                </div>
                                <span class="font-bold text-on-surface">
                                    {{ $item['subtotal'] > 0 ? 'Rp ' . number_format($item['subtotal'], 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Input Opsional: Kode Promo Event / Voucher Diskon Kuliner -->
                        @if($baseSubtotal > 0)
                        <div class="p-4 rounded-xl bg-surface-container-low border border-surface-container-highest/70 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <label for="promo_code" class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-primary">local_offer</span>
                                    <span>Kode Promo / Diskon Kuliner</span>
                                </label>
                                <span class="text-[11px] font-medium text-on-surface-variant">Opsional</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <input type="text"
                                       id="promo_code"
                                       name="promo_code"
                                       value="{{ $activePromoCode }}"
                                       placeholder="Masukkan kode (jika ada)"
                                       class="flex-1 h-10 px-3 rounded-lg bg-surface-container-lowest border border-surface-container-highest text-xs font-mono uppercase text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" />

                                <button type="button"
                                        id="btn-apply-promo"
                                        class="h-10 px-3.5 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition cursor-pointer shrink-0">
                                    Terapkan
                                </button>

                                <button type="button"
                                        id="btn-clear-promo"
                                        title="Batalkan promo"
                                        class="{{ $activePromoCode !== '' ? '' : 'hidden' }} h-10 px-2.5 rounded-lg bg-surface-container text-on-surface-variant hover:text-red-600 text-xs font-bold transition cursor-pointer shrink-0">
                                    Hapus
                                </button>
                            </div>

                            <p id="promo-feedback" class="text-[11px] leading-snug {{ $activeDiscount > 0 ? 'text-emerald-700 font-semibold' : 'text-on-surface-variant' }}">
                                @if($activeDiscount > 0)
                                    Promo {{ $activePromoLabel ?? $activePromoCode }} aktif (hemat Rp {{ number_format($activeDiscount, 0, ',', '.') }}).
                                @else
                                    Kosongkan kolom ini jika Anda tidak menggunakan kode promo atau voucher kuliner.
                                @endif
                            </p>
                        </div>
                        @endif

                        <!-- Rincian Subtotal, Diskon & Total -->
                        <div class="space-y-1.5 pt-1 text-sm">
                            <div class="flex items-center justify-between text-xs text-on-surface-variant">
                                <span>Subtotal Tiket</span>
                                <span class="font-semibold text-on-surface">
                                    {{ $baseSubtotal > 0 ? 'Rp ' . number_format($baseSubtotal, 0, ',', '.') : 'Gratis (Rp 0)' }}
                                </span>
                            </div>

                            <div id="summary-discount-row" class="{{ $activeDiscount > 0 ? 'flex' : 'hidden' }} items-center justify-between text-xs text-emerald-700 font-semibold">
                                <span id="summary-discount-label">
                                    Potongan {{ $activePromoLabel ?? ($activePromoCode ?: 'Promo') }}
                                </span>
                                <span id="summary-discount-value">
                                    - Rp {{ number_format($activeDiscount, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-surface-container">
                                <span class="font-label-lg text-on-surface font-bold">Total Tagihan</span>
                                <span id="summary-final-total" class="font-headline-sm text-primary font-extrabold">
                                    {{ $computedTotal > 0 ? 'Rp ' . number_format($computedTotal, 0, ',', '.') : 'Gratis (Rp 0)' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

@if($baseSubtotal > 0)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const promoInput    = document.getElementById('promo_code');
    const applyBtn      = document.getElementById('btn-apply-promo');
    const clearBtn      = document.getElementById('btn-clear-promo');
    const feedbackEl    = document.getElementById('promo-feedback');
    const discountRow   = document.getElementById('summary-discount-row');
    const discountLabel = document.getElementById('summary-discount-label');
    const discountValue = document.getElementById('summary-discount-value');
    const finalTotalEl  = document.getElementById('summary-final-total');
    const emailInput    = document.getElementById('email');

    const baseSubtotal  = {{ $baseSubtotal }};
    const promoCheckUrl = @json($promoCheckUrl);
    const csrfToken     = @json(csrf_token());

    const formatRp = (num) => {
        if (num <= 0) return 'Gratis (Rp 0)';
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    };

    const resetPromoUI = (msg = 'Kosongkan kolom ini jika Anda tidak menggunakan kode promo atau voucher kuliner.') => {
        discountRow.classList.add('hidden');
        discountRow.classList.remove('flex');
        finalTotalEl.textContent = formatRp(baseSubtotal);
        feedbackEl.className     = 'text-[11px] leading-snug text-on-surface-variant';
        feedbackEl.textContent   = msg;
    };

    if (clearBtn) {
        clearBtn.addEventListener('click', async () => {
            promoInput.value = '';
            clearBtn.classList.add('hidden');
            resetPromoUI();

            if (promoCheckUrl) {
                try {
                    await fetch(promoCheckUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ promo_code: '' }),
                    });
                } catch (e) {}
            }
        });
    }

    if (applyBtn) {
        applyBtn.addEventListener('click', async () => {
            const code = promoInput.value.trim().toUpperCase();
            promoInput.value = code;

            if (!code) {
                if (clearBtn) clearBtn.classList.add('hidden');
                resetPromoUI();
                return;
            }

            if (!promoCheckUrl) {
                if (clearBtn) clearBtn.classList.remove('hidden');
                feedbackEl.className   = 'text-[11px] leading-snug text-primary font-semibold';
                feedbackEl.textContent = `Kode ${code} akan divalidasi otomatis saat lanjut ke pembayaran.`;
                return;
            }

            applyBtn.disabled    = true;
            applyBtn.textContent = 'Cek...';

            try {
                const res = await fetch(promoCheckUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        promo_code: code,
                        email: emailInput ? emailInput.value.trim() : '',
                    }),
                });

                const data = await res.json();

                if (!res.ok || !data.valid) {
                    if (clearBtn) clearBtn.classList.remove('hidden');
                    discountRow.classList.add('hidden');
                    discountRow.classList.remove('flex');
                    finalTotalEl.textContent = formatRp(baseSubtotal);
                    feedbackEl.className     = 'text-[11px] leading-snug text-red-600 font-semibold';
                    feedbackEl.textContent   = data.message || 'Kode promo atau diskon kuliner tidak valid.';
                    return;
                }

                const discountAmt = parseFloat(data.discount_amount) || 0;
                const finalTotal  = Math.max(0, baseSubtotal - discountAmt);

                if (clearBtn) clearBtn.classList.remove('hidden');
                discountLabel.textContent = `Potongan ${data.label || code}`;
                discountValue.textContent = `- Rp ${Number(discountAmt).toLocaleString('id-ID')}`;
                discountRow.classList.remove('hidden');
                discountRow.classList.add('flex');
                finalTotalEl.textContent  = formatRp(finalTotal);
                feedbackEl.className      = 'text-[11px] leading-snug text-emerald-700 font-semibold';
                feedbackEl.textContent    = data.message || `Kode ${code} berhasil diterapkan.`;
            } catch (err) {
                feedbackEl.className   = 'text-[11px] leading-snug text-red-600 font-semibold';
                feedbackEl.textContent = 'Gagal memeriksa kode promo. Silakan coba lagi.';
            } finally {
                applyBtn.disabled    = false;
                applyBtn.textContent = 'Terapkan';
            }
        });
    }
});
</script>
@endif
@endsection
