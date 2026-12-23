@extends('layouts.app')
@section('title', 'E-Tiket ' . $booking->booking_code)

@section('content')
<section class="w-full bg-surface py-10">
    <div class="max-w-2xl mx-auto px-6">
        <div class="print:hidden">@include('pages.checkout.retribusi._langkah', ['aktif' => 4])</div>
        <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
            <div class="bg-primary p-6 text-on-primary">
                <p class="kicker text-secondary-fixed-dim">E-Retribusi Kota Padang</p>
                <h1 class="mt-1 font-headline-sm text-headline-sm font-bold">{{ $booking->destinasi->nama ?? 'Destinasi' }}</h1>
                <p class="text-sm text-white/80">{{ $booking->destinasi->alamat ?? '' }}</p>
            </div>
            <div class="grid gap-6 p-6 sm:grid-cols-2">
                <dl class="space-y-2 text-sm">
                    <div><dt class="meta">Kode booking</dt><dd class="font-jakarta text-xl font-extrabold">{{ $booking->booking_code }}</dd></div>
                    <div><dt class="meta">Pemesan</dt><dd class="font-semibold">{{ $booking->nama_pemesan }}</dd></div>
                    <div><dt class="meta">Jumlah</dt><dd>{{ $booking->quantity }} orang</dd></div>
                    <div><dt class="meta">Total dibayar</dt><dd>Rp{{ number_format($booking->total_amount, 0, ',', '.') }} ({{ strtoupper($booking->payment_method) }})</dd></div>
                    <div><dt class="meta">Status</dt><dd><span class="badge badge-disetujui">{{ ucfirst($booking->payment_status) }}</span></dd></div>
                </dl>
                <div class="text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($booking->booking_code) }}" alt="QR {{ $booking->booking_code }}" class="mx-auto h-44 w-44">
                    <p class="hint">Tunjukkan QR ini di loket masuk.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 border-t border-surface-container p-6 print:hidden">
                <button type="button" onclick="window.print()" class="btn-primary btn-sm">Cetak / simpan PDF</button>
                @if ($booking->destinasi)<a href="{{ route('wisata.show', $booking->destinasi) }}" class="btn-outline btn-sm">Kembali ke destinasi</a>@endif
                <a href="{{ route('kuliner.index') }}" class="btn-ghost btn-sm">Cari kuliner terdekat</a>
            </div>
        </div>
    </div>
</section>
@endsection
