@extends('layouts.dashboard')
@section('title', 'Katalog Makanan Khas')

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <form method="POST" enctype="multipart/form-data"
          action="{{ $edit ? route('admin.makanan.update', $edit) : route('admin.makanan.store') }}"
          class="panel h-fit space-y-3 p-6">
        @csrf
        @if ($edit) @method('PUT') @endif
        <h2 class="font-title-md text-title-md font-bold">{{ $edit ? 'Ubah ' . $edit->nama : 'Tambah makanan khas' }}</h2>
        <div><label class="label" for="nama">Nama *</label><input id="nama" name="nama" class="input" required maxlength="100" value="{{ old('nama', $edit->nama ?? '') }}"></div>
        <div><label class="label" for="asal_daerah">Asal daerah</label><input id="asal_daerah" name="asal_daerah" class="input" maxlength="100" value="{{ old('asal_daerah', $edit->asal_daerah ?? '') }}" placeholder="mis. Pariaman"></div>
        <div><label class="label" for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="4" class="input" maxlength="2000">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea></div>
        <div>
            <label class="label" for="gambar">Gambar {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
            @if ($edit)<img src="{{ $edit->gambar_url }}" alt="" class="mb-2 h-32 w-full rounded-xl object-cover">@endif
            <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png" class="input" data-preview="#prev-mk">
            <div id="prev-mk" class="mt-2"></div>
            <p class="hint">JPG/PNG maks. 2 MB.</p>
        </div>
        <button class="btn-primary w-full">{{ $edit ? 'Simpan perubahan' : 'Tambah ke katalog' }}</button>
        @if ($edit)<a href="{{ route('admin.makanan.index') }}" class="btn-ghost w-full">Batal</a>@endif
    </form>

    <div class="lg:col-span-2 space-y-4">
        <form method="GET" class="flex gap-2">
            <input name="q" value="{{ $q }}" class="input" placeholder="Cari makanan khas…">
            <button class="btn-primary btn-sm">Cari</button>
            <a href="{{ route('kuliner.makanan') }}" target="_blank" class="btn-outline btn-sm whitespace-nowrap">Lihat katalog publik</a>
        </form>
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($makanan as $m)
                <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col">
                    <img src="{{ $m->gambar_url }}" alt="{{ $m->nama }}" class="h-36 w-full object-cover" loading="lazy">
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-semibold">{{ $m->nama }}</h3>
                            <span class="badge badge-netral whitespace-nowrap">{{ $m->menus_count }} menu</span>
                        </div>
                        <p class="meta">{{ $m->asal_daerah ?: 'Minangkabau' }}</p>
                        <p class="mt-1 text-sm text-on-surface-variant line-clamp-2 flex-1">{{ $m->deskripsi }}</p>
                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('admin.makanan.index', ['edit' => $m->id]) }}" class="btn-outline btn-xs">Ubah</a>
                            <a href="{{ route('kuliner.makanan.show', $m) }}" target="_blank" class="btn-ghost btn-xs">Lihat</a>
                            <form method="POST" action="{{ route('admin.makanan.destroy', $m) }}" class="ml-auto" data-confirm="Hapus {{ $m->nama }} dari katalog? Menu yang menautkannya tetap ada.">
                                @csrf @method('DELETE')<button class="btn-danger btn-xs">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-on-surface-variant">Tidak ada makanan khas.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
