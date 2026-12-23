@extends('layouts.dashboard')

@section('title', 'Monitoring SLA Pengaduan Warga')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:#1a1c1b;">Pengaduan Warga (SP4N)</h1>
            <p class="text-sm mt-1" style="color:#574140;">
                Total <strong>{{ $stats['total'] ?? 0 }}</strong> laporan ·
                <span style="color:#8b1e26;font-weight:600;">{{ $stats['baru'] ?? 0 }} baru</span> ·
                {{ $stats['proses'] ?? 0 }} diproses ·
                {{ $stats['selesai'] ?? 0 }} selesai
            </p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="flex flex-wrap gap-2">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari tiket / judul / pelapor..."
            class="h-10 px-3 rounded-lg border text-sm min-w-[220px]"
            style="border-color:#debfbe;background:#fff;"
        >
        <select name="status" class="h-10 px-3 rounded-lg border text-sm" style="border-color:#debfbe;background:#fff;">
            <option value="">Semua status</option>
            @foreach (['submitted','verified','disposition','in_progress','resolved','closed'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 px-4 rounded-lg text-sm font-semibold text-white" style="background:#8b1e26;">
            Filter
        </button>
    </form>

    {{-- Tabel dari DATABASE, bukan dummy --}}
    <div class="rounded-xl shadow-sm overflow-x-auto" style="background:#fff;">
        <table class="w-full text-sm text-left">
            <thead style="background:#f4f4f1;color:#574140;">
                <tr class="uppercase text-xs tracking-wide">
                    <th class="px-4 py-3">Kode Tiket</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Pelapor</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporans as $item)
                    <tr style="border-top:1px solid #eeeeeb;">
                        <td class="px-4 py-3 font-mono font-semibold" style="color:#8b1e26;">
                            {{ $item->ticket_code ?? '—' }}
                        </td>
                        <td class="px-4 py-3">{{ $item->title }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold" style="background:#eeeeeb;">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            {{ ($item->is_anonymous ?? false) ? 'Anonim' : ($item->reporter_name ?? '—') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ $item->created_at?->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.pengaduan.show', $item) }}" class="font-semibold hover:underline" style="color:#8b1e26;">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center" style="color:#574140;">
                            Belum ada laporan di database.<br>
                            <span class="text-xs">Kirim dari halaman publik <code>/laporan</code> lalu refresh halaman ini.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($laporans) && method_exists($laporans, 'links'))
        <div>{{ $laporans->links() }}</div>
    @endif

</div>
@endsection
