@extends('layouts.dashboard')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('mitra.pesanan.index') }}" class="text-sm text-on-surface-variant hover:text-primary">← Kembali ke daftar</a>
        <h1 class="text-2xl font-bold mt-2">Detail Pesanan {{ $order->order_code ?? '#'.$order->id }}</h1>
    </div>

    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm space-y-4">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-on-surface-variant">Pelanggan</p>
                <p class="font-semibold">{{ $order->customer_name ?? $order->user?->name ?? '-' }}</p>
                <p class="text-sm">{{ $order->customer_phone ?? $order->user?->phone ?? '' }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-on-surface-variant">Total</p>
                <p class="text-xl font-bold text-primary">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="border-t border-surface-container-high pt-4">
            <p class="text-sm font-medium mb-2">Item Pesanan</p>
            @forelse($order->items ?? [] as $item)
                <div class="flex justify-between py-2 border-b border-surface-container-low last:border-0 text-sm">
                    <span>{{ $item->product_name ?? $item->product?->name ?? 'Item' }} × {{ $item->quantity }}</span>
                    <span>Rp {{ number_format(($item->price ?? 0) * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-sm text-on-surface-variant">Tidak ada item.</p>
            @endforelse
        </div>

        @if($order->notes)
            <div class="bg-surface-container-low p-3 rounded-lg text-sm">
                <strong>Catatan:</strong> {{ $order->notes }}
            </div>
        @endif

        <div class="flex gap-3 pt-2">
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $order->status }}
            </span>
            <span class="text-sm text-on-surface-variant">{{ $order->created_at->format('d M Y H:i') }}</span>
        </div>
    </div>
</div>
@endsection
