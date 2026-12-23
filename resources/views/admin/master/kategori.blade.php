@extends('layouts.dashboard')
@section('title', 'Kategori Wisata')

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <form method="POST" action="{{ route('admin.kategori.store') }}" class="panel h-fit space-y-3 p-6">
        @csrf
        <h2 class="font-title-md text-title-md font-bold">Tambah kategori</h2>
        <div><label class="label" for="nama">Nama kategori *</label><input id="nama" name="nama" class="input" required maxlength="60" value="{{ old('nama') }}" placeholder="mis. Kuliner Malam"></div>
        <div><label class="label" for="ikon">Ikon (Material Symbols)</label><input id="ikon" name="ikon" class="input" maxlength="40" value="{{ old('ikon') }}" placeholder="mis. forest, beach_access, mosque"></div>
        <p class="hint">Kategori dipakai pada filter halaman Wisata dan form destinasi admin/pengelola.</p>
        <button class="btn-primary w-full">Simpan</button>
    </form>

    <div class="lg:col-span-2 rounded-2xl bg-surface-container-lowest shadow-sm overflow-x-auto">
        <table class="rp-table">
            <thead><tr><th>Kategori</th><th>Destinasi</th><th>Ubah</th><th class="text-right">Hapus</th></tr></thead>
            <tbody>
            @forelse ($kategori as $k)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">{{ $k->ikon ?: 'category' }}</span>
                            <div><b>{{ $k->nama }}</b><div class="meta">{{ $k->slug }}</div></div>
                        </div>
                    </td>
                    <td><a href="{{ route('wisata.index', ['kategori' => $k->slug]) }}" target="_blank" class="text-primary hover:underline">{{ $k->destinasi_count }} destinasi</a></td>
                    <td>
                        <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="flex flex-wrap gap-2">
                            @csrf @method('PUT')
                            <input name="nama" value="{{ $k->nama }}" class="input !w-40 !py-1.5" required maxlength="60" aria-label="Nama">
                            <input name="ikon" value="{{ $k->ikon }}" class="input !w-32 !py-1.5" maxlength="40" aria-label="Ikon" placeholder="ikon">
                            <button class="btn-outline btn-xs">Simpan</button>
                        </form>
                    </td>
                    <td class="text-right">
                        <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" data-confirm="Hapus kategori {{ $k->nama }}?">
                            @csrf @method('DELETE')
                            <button class="btn-danger btn-xs" @disabled($k->destinasi_count > 0) title="{{ $k->destinasi_count > 0 ? 'Masih dipakai destinasi' : 'Hapus' }}">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-10 text-center text-on-surface-variant">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
