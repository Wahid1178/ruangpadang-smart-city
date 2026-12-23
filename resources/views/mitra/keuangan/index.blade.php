@extends('layouts.dashboard')

@section('title', 'Laporan Finansial & Rekonsiliasi QRIS')

@section('content')
<div class="flex flex-col w-full gap-space-lg">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Breadcrumbs --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
        <div class="flex items-center gap-space-xs text-on-surface-variant">
            <a class="font-body-sm text-body-sm hover:text-primary transition-colors" href="{{ route('mitra.dashboard') }}">Dasbor Mitra</a>
            <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
            <span class="font-body-sm text-body-sm text-on-surface">Laporan Finansial & Rekonsiliasi Saldo</span>
        </div>
        <div class="flex items-center gap-space-xs px-3 py-1 rounded-full bg-secondary-fixed/40 self-start md:self-auto">
            <span class="w-2 h-2 rounded-full bg-secondary"></span>
            <span class="font-label-caps text-label-caps text-on-secondary-fixed uppercase tracking-wider">
                {{ $mitra->business_name ?? 'Mitra' }}
            </span>
        </div>
    </div>

    {{-- Header + Filter --}}
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-space-md pb-space-xs">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
                    Laporan Finansial, Penjualan & Rekonsiliasi QRIS
                </h1>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-highest text-secondary font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">sync</span>
                    Auto-Settlement H+0
                </span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Pantau omzet, kanal pembayaran, dan status pencairan secara realtime.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-space-sm">
            {{-- Filter Periode --}}
            <div class="inline-flex p-1 rounded-lg bg-surface-container-high">
                <a href="{{ route('mitra.keuangan.index', ['period' => 'today']) }}"
                   class="px-3 py-1.5 rounded-md font-label-md text-label-md transition-colors
                   {{ $period === 'today' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Hari Ini
                </a>
                <a href="{{ route('mitra.keuangan.index', ['period' => 'week']) }}"
                   class="px-3 py-1.5 rounded-md font-label-md text-label-md transition-colors
                   {{ $period === 'week' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Minggu Ini
                </a>
                <a href="{{ route('mitra.keuangan.index', ['period' => 'month']) }}"
                   class="px-3 py-1.5 rounded-md font-label-md text-label-md transition-colors
                   {{ $period === 'month' ? 'bg-surface-container-lowest text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Bulan Ini
                </a>
            </div>

            <a href="{{ route('mitra.keuangan.export', ['period' => $period]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-colors shadow-sm font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Unduh Rekap
            </a>

            <button type="button"
                    onclick="document.getElementById('tarik-saldo-modal').classList.remove('hidden')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-all shadow-md font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                Tarik Saldo
            </button>
        </div>
    </div>

    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md">
        <div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">Total Omzet</span>
                    <span class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[22px]">payments</span>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-xl bg-primary-container text-on-primary p-space-md shadow-md flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps uppercase text-on-primary-container tracking-wider">Saldo Tersedia</span>
                    <span class="font-headline-lg text-headline-lg text-on-primary tracking-tight mt-1">
                        Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                    </span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-surface-container-lowest/20 flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined text-[22px]">assured_workload</span>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">QRIS Berhasil</span>
                    <span class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">
                        Rp {{ number_format($totalQris, 0, ',', '.') }}
                    </span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps uppercase text-outline tracking-wider">Paket / Channel Lain</span>
                    <span class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">
                        Rp {{ number_format($totalPaketBim, 0, ',', '.') }}
                    </span>
                </div>
                <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary-container">
                    <span class="material-symbols-outlined text-[22px]">flight_takeoff</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
        <div class="lg:col-span-8 flex flex-col gap-space-lg">

            {{-- Chart sederhana --}}
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-headline-sm text-headline-sm text-on-surface mb-1">Tren Omzet 14 Hari Terakhir</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Data diambil langsung dari transaksi yang sudah selesai</p>

                <div class="h-40 w-full flex items-end justify-between gap-1.5">
                    @foreach($chart as $item)
                        @php $height = $maxChart > 0 ? ($item['total'] / $maxChart * 100) : 0; @endphp
                        <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end">
                            <div class="w-full bg-primary/70 hover:bg-primary rounded-t transition-all"
                                 style="height: {{ max($height, 4) }}%;"
                                 title="Rp {{ number_format($item['total'], 0, ',', '.') }}"></div>
                            <span class="font-label-caps text-[10px] text-outline">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tabel Transaksi --}}
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                    <div>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Mutasi & Transaksi</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Data dari database (paginated)</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left font-body-sm text-body-sm">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant font-label-caps text-label-caps uppercase tracking-wider">
                                <th class="py-3 px-4 rounded-l-lg">ID & Waktu</th>
                                <th class="py-3 px-4">Pelanggan / Rincian</th>
                                <th class="py-3 px-4">Metode</th>
                                <th class="py-3 px-4 text-right">Total</th>
                                <th class="py-3 px-4 rounded-r-lg text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-surface-container-low/50 transition-colors border-b border-surface-container-low">
                                    <td class="py-3.5 px-4">
                                        <div class="font-title-md text-label-lg text-on-surface">#{{ $trx->order_code ?? $trx->id }}</div>
                                        <div class="text-outline text-[12px]">{{ $trx->created_at->format('d M Y • H:i') }} WIB</div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-title-md text-label-lg text-on-surface">
                                            {{ $trx->customer_name ?? $trx->user?->name ?? 'Pelanggan' }}
                                        </div>
                                        <div class="text-on-surface-variant text-[12px]">
                                            {{ Str::limit($trx->notes ?? $trx->items_summary ?? '-', 50) }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center gap-1 font-label-md text-label-md
                                            {{ ($trx->payment_method ?? '') === 'qris' ? 'text-primary' : 'text-on-surface-variant' }}">
                                            <span class="material-symbols-outlined text-[16px]">
                                                {{ ($trx->payment_method ?? '') === 'qris' ? 'qr_code_2' : 'point_of_sale' }}
                                            </span>
                                            {{ strtoupper($trx->payment_method ?? 'Tunai') }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-bold text-primary">
                                        Rp {{ number_format($trx->total_amount ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-highest text-secondary font-label-caps text-label-caps">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                            {{ ucfirst($trx->status ?? 'selesai') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-on-surface-variant">
                                        Belum ada transaksi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions->hasPages())
                    <div class="pt-2">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="lg:col-span-4 flex flex-col gap-space-lg">
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[18px]">send_money</span>
                    </div>
                    <h3 class="font-title-md text-title-md text-on-surface">Penarikan Saldo Cepat</h3>
                </div>

                <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-1">
                    <span class="font-label-caps text-label-caps text-outline uppercase">Saldo Aktif</span>
                    <span class="font-headline-md text-headline-md text-primary font-bold">
                        Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                    </span>
                </div>

                <button type="button"
                        onclick="document.getElementById('tarik-saldo-modal').classList.remove('hidden')"
                        class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">bolt</span>
                    Tarik Dana Sekarang
                </button>
            </div>

            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    </div>
                    <div>
                        <h4 class="font-title-md text-label-lg text-on-surface">Program 0% MDR</h4>
                        <span class="font-body-sm text-[12px] text-outline">Kolaborasi BI & Disperindag</span>
                    </div>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Transaksi QRIS Bank Nagari untuk mitra terverifikasi bebas potongan MDR.
                </p>
            </div>
        </div>
    </div>

    {{-- Modal Tarik Saldo --}}
    <div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" id="tarik-saldo-modal">
        <div class="w-full max-w-lg bg-surface-container-lowest rounded-xl p-space-lg shadow-2xl flex flex-col gap-space-md">
            <div class="flex items-center justify-between pb-2">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">Konfirmasi Penarikan Saldo</h3>
                </div>
                <button type="button" onclick="document.getElementById('tarik-saldo-modal').classList.add('hidden')"
                        class="p-1 rounded-lg text-outline hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form method="POST" action="{{ route('mitra.keuangan.withdraw') }}" class="flex flex-col gap-4">
                @csrf
                <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-2">
                    <div class="flex justify-between items-center text-body-sm">
                        <span class="text-on-surface-variant">Saldo Tersedia</span>
                        <span class="font-headline-sm text-headline-sm text-primary">
                            Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div>
                    <label class="font-label-md text-label-md text-on-surface mb-1 block">Nominal yang ingin ditarik</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-outline">Rp</span>
                        <input type="number" name="amount" min="10000" step="1000" required
                               value="{{ (int) $saldoTersedia }}"
                               class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface-container text-on-surface font-title-md focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-space-sm pt-2">
                    <button type="button"
                            onclick="document.getElementById('tarik-saldo-modal').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-variant transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        Otorisasi & Cairkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
