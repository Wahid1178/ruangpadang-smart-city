@extends('layouts.app')

@section('title', 'E-Tiket Digital - ' . $booking->booking_code)

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Route;
    use Carbon\Carbon;

    $event       = $booking->event;
    $startDate   = $event && $event->start_date ? Carbon::parse($event->start_date) : null;
    $endDate     = $event && $event->end_date ? Carbon::parse($event->end_date) : $startDate;
    $namaPemesan = $booking->nama_pemesan ?? $booking->customer_name ?? '-';
    $nikPemesan  = $booking->nik ?? $booking->customer_nik ?? '-';

    // Pemetaan nama & harga kategori tiket dari database agar tidak jatuh ke fallback 'Tiket Event'
    $ticketTypeMap = collect();
    if (Schema::hasTable('event_ticket_types')) {
        $typeIds = $booking->ticketItems->pluck('ticket_type_id')->filter()->unique()->values()->all();
        if (!empty($typeIds)) {
            $ticketTypeMap = DB::table('event_ticket_types')
                ->whereIn('id', $typeIds)
                ->get()
                ->keyBy('id');
        }
    }

    $resolvedTicketItems = $booking->ticketItems->map(function ($item) use ($ticketTypeMap) {
        $dbType    = $ticketTypeMap[$item->ticket_type_id] ?? null;
        $typeName  = $item->ticketType->name
            ?? ($item->ticket_type_name ?? ($dbType->name ?? 'Tiket Event'));
        $qty       = (int) ($item->quantity ?? $item->qty ?? 1);
        $unitPrice = (float) ($item->price ?? $item->unit_price ?? ($item->ticketType->price ?? ($dbType->price ?? 0)));
        $subtotal  = (float) ($item->subtotal ?? ($unitPrice * $qty));

        return (object) [
            'type_name'   => $typeName,
            'quantity'    => $qty,
            'unit_price'  => $unitPrice,
            'subtotal'    => $subtotal,
            'ticket_code' => $item->ticket_code ?? null,
        ];
    });

    $totalTicketSheets = (int) $resolvedTicketItems->sum('quantity');

    // Ringkasan diskon promo / voucher kuliner (opsional)
    $discountAmount = (float) ($booking->discount_amount ?? 0);
    $promoCode      = $booking->promo_code ?? null;
    $promoLabel     = $booking->promo_label ?? null;
    $subtotalAmount = (float) ($booking->subtotal_amount ?? $resolvedTicketItems->sum('subtotal'));
    if ($subtotalAmount <= 0 && $discountAmount > 0) {
        $subtotalAmount = (float) $booking->total_amount + $discountAmount;
    }
@endphp

<div class="w-full bg-surface min-h-screen pt-8 pb-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        <!-- Banner Sukses -->
        <div class="mb-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center gap-3.5 print:hidden">
            <div class="w-11 h-11 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]">check_circle</span>
            </div>
            <div>
                <h1 class="font-title-md text-emerald-900 font-extrabold">Pemesanan Berhasil &amp; E-Tiket Terbit!</h1>
                <p class="text-xs sm:text-sm text-emerald-800">
                    Simpan atau cetak E-Tiket digital ini untuk ditunjukkan kepada petugas saat memasuki lokasi acara.
                </p>
            </div>
        </div>

        <!-- Kartu E-Tiket Digital -->
        <div class="bg-surface-container-lowest rounded-3xl shadow-md overflow-hidden border border-surface-container">

            <!-- Header Tiket -->
            <div class="bg-primary-container text-on-primary p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="font-label-caps text-label-caps text-secondary-fixed uppercase tracking-widest font-bold">
                        E-Tiket Resmi RuangPadang
                    </span>
                    <h2 class="font-headline-md text-headline-md font-bold mt-1">
                        {{ $event->title ?? 'Agenda Event RuangPadang' }}
                    </h2>
                    <p class="text-xs text-on-primary/80 mt-1">
                        Penyelenggara: {{ $event->organizer_name ?? 'Mitra RuangPadang' }}
                    </p>
                </div>

                <div class="bg-white/15 px-4 py-2.5 rounded-xl border border-white/20 text-left sm:text-right shrink-0">
                    <span class="block text-[10px] uppercase tracking-wider text-secondary-fixed font-bold">Kode Booking</span>
                    <span class="font-mono text-lg font-extrabold tracking-wider text-white">
                        {{ $booking->booking_code }}
                    </span>
                </div>
            </div>

            <!-- Body Tiket: QR & Detail -->
            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">

                <!-- QR Code Validasi -->
                <div class="md:col-span-4 flex flex-col items-center justify-center p-4 rounded-2xl bg-surface-container-low border border-dashed border-surface-container-highest text-center">
                    <div id="etiket-qr-container" class="p-2.5 bg-white rounded-xl shadow-sm inline-block"></div>
                    <span class="font-mono text-xs font-bold text-on-surface mt-2.5">{{ $booking->booking_code }}</span>
                    <span class="mt-1 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                        LUNAS / TERKONFIRMASI
                    </span>
                </div>

                <!-- Informasi Pemesan & Jadwal -->
                <div class="md:col-span-8 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm">
                        <div>
                            <span class="text-xs text-on-surface-variant block">Nama Pemesan</span>
                            <strong class="text-on-surface">{{ $namaPemesan }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-on-surface-variant block">NIK Identitas</span>
                            <strong class="text-on-surface font-mono">{{ $nikPemesan }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-on-surface-variant block">Tanggal Pelaksanaan</span>
                            <strong class="text-on-surface">
                                @if($startDate)
                                    {{ $startDate->translatedFormat('d M Y') }}
                                    @if($endDate && $endDate->ne($startDate))
                                        – {{ $endDate->translatedFormat('d M Y') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </strong>
                        </div>
                        <div>
                            <span class="text-xs text-on-surface-variant block">Lokasi Acara</span>
                            <strong class="text-on-surface">{{ $event->venue_name ?? $event->address ?? '-' }}</strong>
                        </div>
                    </div>

                    <!-- Rincian Jenis Tiket -->
                    <div class="pt-3 border-t border-surface-container">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Rincian Kategori Tiket</p>
                            <span class="text-xs font-bold text-primary">{{ $totalTicketSheets }} Lembar Tiket</span>
                        </div>
                        <div class="space-y-1.5">
                            @foreach($resolvedTicketItems as $item)
                            <div class="flex items-center justify-between text-sm bg-surface-container-low px-3.5 py-2 rounded-lg">
                                <span class="font-semibold text-on-surface">
                                    {{ $item->type_name }}
                                    <span class="text-primary font-bold">({{ $item->quantity }}x)</span>
                                    @if(!empty($item->ticket_code))
                                        <span class="block text-[11px] font-mono text-on-surface-variant">{{ $item->ticket_code }}</span>
                                    @endif
                                </span>
                                <span class="font-bold text-on-surface">
                                    {{ $item->subtotal > 0 ? 'Rp ' . number_format($item->subtotal, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Rincian Subtotal, Diskon Promo / Kuliner & Total -->
                    <div class="pt-2 space-y-1.5 text-sm border-t border-surface-container">
                        @if($discountAmount > 0)
                            <div class="flex items-center justify-between text-xs text-on-surface-variant">
                                <span>Subtotal Tiket</span>
                                <span class="font-semibold text-on-surface">
                                    Rp {{ number_format($subtotalAmount, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-emerald-700 font-semibold">
                                <span>
                                    Diskon {{ $promoLabel ?? ($promoCode ? '(' . $promoCode . ')' : 'Promo / Kuliner') }}
                                </span>
                                <span>- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-0.5">
                            <span class="text-on-surface-variant">Total Dibayarkan</span>
                            <span class="font-extrabold text-primary text-base">
                                {{ $booking->total_amount > 0 ? 'Rp ' . number_format($booking->total_amount, 0, ',', '.') : 'Gratis (Rp 0)' }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer Aksi -->
            <div class="px-6 sm:px-8 py-4 bg-surface-container-low border-t border-surface-container flex flex-col sm:flex-row items-center justify-between gap-3 print:hidden">
                <a href="{{ route('event.index') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl bg-surface-container-lowest border border-surface-container-highest text-on-surface text-xs font-bold hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Jelajahi Event Lainnya</span>
                </a>

                <div class="flex items-center gap-2.5 w-full sm:w-auto">
                    @if(Route::has('event.tiket'))
                    <a href="{{ route('event.tiket') }}"
                       class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-secondary text-on-secondary text-xs font-bold hover:opacity-90 transition-opacity">
                        <span class="material-symbols-outlined text-[16px]">confirmation_number</span>
                        <span>Tiket Saya</span>
                    </a>
                    @endif

                    <button type="button"
                            onclick="window.print()"
                            class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">print</span>
                        <span>Cetak / Simpan PDF</span>
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('etiket-qr-container');
    if (el && typeof QRCode !== 'undefined') {
        new QRCode(el, {
            text: @json($booking->booking_code),
            width: 150,
            height: 150,
            colorDark: '#111827',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    }
});
</script>
@endsection
