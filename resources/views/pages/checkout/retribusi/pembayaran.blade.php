@extends('layouts.app')
@section('title', 'Pembayaran Tiket')

@section('content')
<section class="w-full bg-surface py-10">
    <div class="max-w-3xl mx-auto px-6">
        @include('pages.checkout.retribusi._langkah', ['aktif' => 3])
        <div class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm grid gap-6 sm:grid-cols-2">
            <div>
                <h1 class="font-headline-sm text-headline-sm font-bold">Ringkasan</h1>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between"><dt>Destinasi</dt><dd class="font-semibold">{{ $checkout['destinasi_nama'] }}</dd></div>
                    <div class="flex justify-between"><dt>Jumlah</dt><dd>{{ $checkout['quantity'] }} × Rp{{ number_format($checkout['harga_satuan'], 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt>Pemesan</dt><dd>{{ $checkout['pemesan']['nama'] ?? '—' }}</dd></div>
                    <div class="flex justify-between border-t border-surface-container pt-2 text-base"><dt class="font-bold">Total</dt><dd class="font-jakarta font-extrabold text-primary">Rp{{ number_format($checkout['total'], 0, ',', '.') }}</dd></div>
                </dl>
                @if (empty($checkout['pemesan']))
                    <a href="{{ route('retribusi.step2') }}" class="btn-outline btn-sm mt-4">Lengkapi data pemesan</a>
                @endif
            </div>
            <div class="text-center">
                <p class="kicker text-on-surface-variant">Bayar dengan QRIS</p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode('RUANGPADANG-RETRIBUSI-' . $checkout['destinasi_slug'] . '-' . $checkout['total']) }}" alt="QRIS" class="mx-auto mt-2 h-48 w-48 rounded-xl border border-surface-container">
                <form method="POST" action="{{ route('retribusi.pembayaran.proses') }}" class="mt-4">
                    @csrf
                    <button class="btn-primary w-full" @disabled(empty($checkout['pemesan']))>Saya sudah membayar</button>
                </form>
                <p class="hint mt-2">Simulasi pembayaran — e-tiket langsung terbit.</p>
            </div>
        </div>
    </div>
</section>
@endsection
