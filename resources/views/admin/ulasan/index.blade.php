@extends('layouts.dashboard')
@section('title', 'Moderasi Ulasan')

@section('content')
<div class="space-y-4">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <select name="jenis" class="input !w-40"><option value="">Semua modul</option><option value="wisata" @selected($jenis === 'wisata')>Wisata</option><option value="kuliner" @selected($jenis === 'kuliner')>Kuliner</option></select>
        <select name="status" class="input !w-44"><option value="">Semua status</option><option value="tampil" @selected($status === 'tampil')>Tampil</option><option value="disembunyikan" @selected($status === 'disembunyikan')>Disembunyikan</option></select>
        <input name="q" value="{{ $q }}" class="input !w-64" placeholder="Cari isi / nama pengulas…">
        <button class="btn-primary btn-sm">Terapkan</button>
        <span class="ml-auto text-sm text-on-surface-variant">Ulasan event dimoderasi di menu Event.</span>
    </form>

    <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-x-auto">
        <table class="rp-table">
            <thead><tr><th>Pengulas</th><th>Objek</th><th>Rating</th><th>Ulasan</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($ulasan as $r)
                <tr>
                    <td class="whitespace-nowrap"><b>{{ $r->nama }}</b><div class="meta">{{ $r->created_at->format('d M Y') }}</div></td>
                    <td><span class="badge badge-netral">{{ ucfirst($r->jenis) }}</span>
                        @if ($r->url_objek)<a href="{{ $r->url_objek }}" target="_blank" class="block text-sm font-semibold hover:text-primary">{{ $r->judul_objek }}</a>@else<span class="block text-sm">{{ $r->judul_objek }}</span>@endif</td>
                    <td class="whitespace-nowrap"><x-stars :rating="$r->rating" size="h-3 w-3" /></td>
                    <td class="max-w-md text-sm">{{ \Illuminate\Support\Str::limit($r->komentar, 160) }}</td>
                    <td><span class="badge badge-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                    <td class="text-right">
                        <form method="POST" action="{{ route('admin.ulasan.toggle', $r) }}" data-confirm="{{ $r->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }} ulasan ini?">
                            @csrf @method('PATCH')
                            <button class="{{ $r->status === 'tampil' ? 'btn-danger' : 'btn-success' }} btn-xs">{{ $r->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-10 text-center text-on-surface-variant">Tidak ada ulasan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $ulasan->links() }}
</div>
@endsection
