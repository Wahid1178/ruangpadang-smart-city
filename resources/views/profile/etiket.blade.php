@extends('layouts.app')
@section('title', 'E-Tiket Saya')

@section('content')
<section class="w-full bg-surface py-10">
    <div class="max-w-[1100px] mx-auto px-6 space-y-10">
        <header>
            <p class="kicker text-primary">Akun saya</p>
            <h1 class="font-headline-md text-headline-md font-extrabold">E-Tiket Saya</h1>
            <p class="text-on-surface-variant">Tiket event dan tiket masuk destinasi yang dipesan dengan akun/email Anda.</p>
        </header>

        <div>
            <h2 class="font-headline-sm text-headline-sm font-bold mb-4">Tiket event</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @forelse ($event as $b)
                    <a href="{{ route('checkout.etiket', $b->booking_code) }}" class="flex gap-4 rounded-2xl bg-surface-container-lowest p-4 shadow-sm hover:shadow-md transition">
                        <img src="{{ $b->event?->gambar_url ?? asset('images/seed/site-event.jpg') }}" alt="" class="h-20 w-28 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0">
                            <p class="font-semibold truncate">{{ $b->event->title ?? 'Event' }}</p>
                            <p class="text-xs text-on-surface-variant">{{ optional($b->event?->start_date)->translatedFormat('d M Y') }} · {{ $b->booking_code }}</p>
                            <p class="mt-1 text-sm">Rp{{ number_format($b->total_amount, 0, ',', '.') }} <span class="badge badge-{{ $b->payment_status === 'paid' ? 'disetujui' : 'menunggu' }}">{{ $b->payment_status }}</span></p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-on-surface-variant">Belum ada tiket event. <a href="{{ route('event.index') }}" class="text-primary font-semibold">Jelajahi event</a></p>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="font-headline-sm text-headline-sm font-bold mb-4">Tiket masuk destinasi</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @forelse ($retribusi as $b)
                    <a href="{{ route('retribusi.etiket', $b->booking_code) }}" class="flex gap-4 rounded-2xl bg-surface-container-lowest p-4 shadow-sm hover:shadow-md transition">
                        <img src="{{ $b->destinasi?->sampul_url ?? asset('images/seed/site-wisata.jpg') }}" alt="" class="h-20 w-28 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0">
                            <p class="font-semibold truncate">{{ $b->destinasi->nama ?? 'Destinasi' }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $b->created_at->translatedFormat('d M Y') }} · {{ $b->booking_code }} · {{ $b->quantity }} orang</p>
                            <p class="mt-1 text-sm">Rp{{ number_format($b->total_amount, 0, ',', '.') }} <span class="badge badge-disetujui">{{ $b->payment_status }}</span></p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-on-surface-variant">Belum ada tiket masuk. <a href="{{ route('wisata.index') }}" class="text-primary font-semibold">Jelajahi destinasi</a></p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
