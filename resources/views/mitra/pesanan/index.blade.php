@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan & Reservasi')

@section('content')
<div class="flex flex-col w-full gap-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-1">
                <a href="{{ route('mitra.dashboard') }}" class="hover:text-primary">Dasbor Mitra</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-primary font-semibold">Pesanan & Reservasi</span>
            </div>
            <h1 class="text-2xl font-bold text-on-surface">Kelola Pesanan & Reservasi</h1>
            <p class="text-sm text-on-surface-variant mt-1">Pantau dan ubah status pesanan masuk secara realtime.</p>
        </div>
    </div>

    {{-- Stats cepat --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Pesanan Hari Ini</p>
            <p class="text-2xl font-bold mt-1">{{ $todayCount }}</p>
        </div>
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Omzet Hari Ini</p>
            <p class="text-2xl font-bold text-primary mt-1">Rp {{ number_format($todayOmzet, 0, ',', '.') }}</p>
        </div>
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Menunggu</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Diproses</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['processing'] }}</p>
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        @php
            $tabs = [
                'all'        => ['Semua', $stats['all']],
                'pending'    => ['Menunggu', $stats['pending']],
                'processing' => ['Diproses', $stats['processing']],
                'ready'      => ['Siap', $stats['ready']],
                'completed'  => ['Selesai', $stats['completed']],
            ];
        @endphp
        @foreach($tabs as $key => [$label, $count])
            <a href="{{ route('mitra.pesanan.index', ['status' => $key]) }}"
               class="flex items-center gap-2 px-4 py-2 rounded-full font-medium text-sm whitespace-nowrap transition
               {{ $status === $key ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container' }}">
                {{ $label }}
                <span class="px-2 py-0.5 rounded-full text-xs font-bold
                    {{ $status === $key ? 'bg-white/20' : 'bg-surface-container-high' }}">
                    {{ $count }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- List Pesanan --}}
    <div class="flex flex-col gap-4">
        @forelse($orders as $order)
            @php
                $statusBadge = match($order->status) {
                    'pending'    => ['bg-amber-100 text-amber-800', 'Menunggu Konfirmasi'],
                    'processing' => ['bg-blue-100 text-blue-800', 'Diproses / Dimasak'],
                    'ready'      => ['bg-green-100 text-green-800', 'Siap Saji / Kirim'],
                    'completed'  => ['bg-surface-container-high text-on-surface-variant', 'Selesai'],
                    'cancelled'  => ['bg-red-100 text-red-800', 'Dibatalkan'],
                    default      => ['bg-surface-container text-on-surface', ucfirst($order->status)],
                };
            @endphp

            <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow">
                {{-- Header pesanan --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-surface-container-high">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center font-bold text-sm">
                            #{{ $order->id }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold text-on-surface">
                                    {{ $order->order_code ?? '#ORD-'.$order->id }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $statusBadge[0] }}">
                                    {{ $statusBadge[1] }}
                                </span>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                {{ $order->created_at->format('d M Y • H:i') }} WIB
                                @if($order->type)
                                    • {{ ucfirst($order->type) }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary text-lg">
                            Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-on-surface-variant uppercase">
                            {{ $order->payment_method ? strtoupper($order->payment_method) : '—' }}
                            @if($order->payment_status === 'paid')
                                • LUNAS
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Body --}}
                <div class="mt-3 grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-7 space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">person</span>
                            <span class="font-medium">
                                {{ $order->customer_name ?? $order->user?->name ?? 'Pelanggan' }}
                            </span>
                            @if($order->customer_phone ?? $order->user?->phone)
                                <span class="text-sm text-on-surface-variant">
                                    ({{ $order->customer_phone ?? $order->user?->phone }})
                                </span>
                            @endif
                        </div>

                        @if($order->items && $order->items->count())
                            <div class="bg-surface-container-low rounded-lg p-3 space-y-1">
                                @foreach($order->items->take(4) as $item)
                                    <div class="flex justify-between text-sm">
                                        <span>• {{ $item->product_name ?? $item->product?->name ?? 'Item' }}
                                            @if($item->quantity > 1)
                                                <span class="text-on-surface-variant">x{{ $item->quantity }}</span>
                                            @endif
                                        </span>
                                        <span class="text-on-surface-variant">
                                            Rp {{ number_format(($item->price ?? 0) * ($item->quantity ?? 1), 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                                @if($order->items->count() > 4)
                                    <p class="text-xs text-on-surface-variant">+{{ $order->items->count() - 4 }} item lainnya</p>
                                @endif
                            </div>
                        @endif

                        @if($order->notes)
                            <p class="text-sm text-on-surface-variant italic">Catatan: {{ $order->notes }}</p>
                        @endif
                    </div>

                    {{-- Aksi status --}}
                    <div class="md:col-span-5 flex flex-col gap-2 justify-center">
                        @if(!in_array($order->status, ['completed', 'cancelled']))
                            <form method="POST" action="{{ route('mitra.pesanan.status', $order) }}" class="flex flex-col gap-2">
                                @csrf
                                @method('PUT')

                                @if($order->status === 'pending')
                                    <button type="submit" name="status" value="processing"
                                            class="w-full py-2.5 rounded-lg bg-primary text-on-primary font-medium flex items-center justify-center gap-2 hover:opacity-90">
                                        <span class="material-symbols-outlined text-[18px]">check</span>
                                        Terima & Proses
                                    </button>
                                    <button type="submit" name="status" value="cancelled"
                                            class="w-full py-2 rounded-lg bg-red-50 text-red-700 font-medium hover:bg-red-100"
                                            onclick="return confirm('Tolak pesanan ini?')">
                                        Tolak
                                    </button>
                                @elseif($order->status === 'processing')
                                    <button type="submit" name="status" value="ready"
                                            class="w-full py-2.5 rounded-lg bg-green-600 text-white font-medium flex items-center justify-center gap-2 hover:bg-green-700">
                                        <span class="material-symbols-outlined text-[18px]">done</span>
                                        Tandai Siap
                                    </button>
                                @elseif($order->status === 'ready')
                                    <button type="submit" name="status" value="completed"
                                            class="w-full py-2.5 rounded-lg bg-primary text-on-primary font-medium flex items-center justify-center gap-2 hover:opacity-90">
                                        <span class="material-symbols-outlined text-[18px]">done_all</span>
                                        Selesai
                                    </button>
                                @endif
                            </form>
                        @else
                            <span class="text-sm text-on-surface-variant text-center py-2">
                                Pesanan sudah {{ $order->status === 'completed' ? 'selesai' : 'dibatalkan' }}
                            </span>
                        @endif

                        <a href="{{ route('mitra.pesanan.show', $order) }}"
                           class="w-full py-2 rounded-lg bg-surface-container-low text-on-surface text-center text-sm font-medium hover:bg-surface-container">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-12 rounded-xl bg-surface-container-lowest text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-[48px] text-outline mb-3">receipt_long</span>
                <p class="font-medium">Belum ada pesanan{{ $status !== 'all' ? ' dengan status ini' : '' }}.</p>
            </div>
        @endforelse
    </div>

    @if($orders->hasPages())
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
