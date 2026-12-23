@extends('layouts.dashboard')
@section('title', 'Audit Log Sistem')

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input name="module" value="{{ request('module') }}" class="input !w-48" placeholder="Modul (mis. event)">
        <input name="from" type="date" value="{{ request('from') }}" class="input !w-44">
        <button class="btn-primary btn-sm">Filter</button>
        <a href="{{ route('admin.sistem.index') }}" class="btn-ghost btn-sm ml-auto">← Pengaturan sistem</a>
    </form>
    <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-x-auto">
        <table class="rp-table">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Modul</th><th>Aksi</th><th>Keterangan</th><th>IP</th></tr></thead>
            <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td class="whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                    <td>{{ $log->user->name ?? 'Sistem' }}</td>
                    <td><span class="badge badge-netral">{{ $log->module }}</span></td>
                    <td>{{ $log->action }}</td>
                    <td class="max-w-md">{{ $log->description }}</td>
                    <td class="meta">{{ $log->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-10 text-center text-on-surface-variant">Belum ada catatan audit.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
