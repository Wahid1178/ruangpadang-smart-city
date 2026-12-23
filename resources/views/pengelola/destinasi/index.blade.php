@extends('layouts.dashboard')
@section('title', 'Destinasi Saya')
@section('content')
<div class="mb-4 text-right"><a href="{{ route('pengelola.destinasi.create') }}" class="btn-primary"><x-icon name="plus" /> Ajukan Destinasi Baru</a></div>
<div class="panel overflow-x-auto">
    <table class="table-rp">
        <thead><tr><th>Destinasi</th><th>Kategori</th><th>Rating</th><th>Status verifikasi</th><th class="text-right">Aksi</th></tr></thead>
        <tbody class="divide-y divide-arang/[.07]">
            @forelse ($destinasi as $d)
                <tr>
                    <td><div class="flex items-center gap-3"><img src="{{ $d->sampul_url }}" class="h-10 w-14 rounded-lg object-cover" alt=""><a href="{{ route('wisata.show', $d) }}" target="_blank" class="font-semibold hover:text-marawa-700">{{ $d->nama }}</a></div></td>
                    <td>{{ $d->kategori->nama }}</td>
                    <td>★ {{ number_format($d->rating_rata, 1) }} ({{ $d->jumlah_ulasan }})</td>
                    <td><x-status-badge :status="$d->status_verifikasi" />@if($d->catatan_verifikasi)<div class="mt-1 max-w-xs text-xs text-red-700">{{ $d->catatan_verifikasi }}</div>@endif</td>
                    <td class="whitespace-nowrap text-right"><a href="{{ route('pengelola.destinasi.edit', $d) }}" class="btn-outline btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('pengelola.destinasi.destroy', $d) }}" class="inline" data-confirm="Hapus destinasi ini?">@csrf @method('DELETE')<button class="btn-sm btn text-marawa-700 hover:bg-marawa-50">Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-10 text-center text-stone-500">Belum ada destinasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $destinasi->links() }}
@endsection
