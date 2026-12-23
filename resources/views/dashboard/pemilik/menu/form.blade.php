@extends('layouts.dashboard')
@php $menu = $menu ?? null; @endphp
@section('title', ($menu ? 'Edit Menu' : 'Tambah Menu') . ' · ' . $usaha->nama)

@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $menu ? route('pemilik.menu.update', [$usaha->id, $menu->id]) : route('pemilik.menu.store', $usaha->id) }}"
      class="panel max-w-3xl space-y-4 p-6">
    @csrf
    @if ($menu) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2"><label class="label" for="nama">Nama menu *</label>
            <input id="nama" name="nama" value="{{ old('nama', $menu->nama ?? '') }}" class="input" required maxlength="150">
            @error('nama')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="label" for="harga">Harga (Rp) *</label>
            <input id="harga" name="harga" type="number" min="1" step="500" value="{{ old('harga', $menu->harga ?? '') }}" class="input" required>
            @error('harga')<p class="error">{{ $message }}</p>@enderror</div>
    </div>
    <div><label class="label" for="makanan_khas_id">Makanan khas terkait</label>
        <select id="makanan_khas_id" name="makanan_khas_id" class="input">
            <option value="">— Bukan makanan khas / lainnya —</option>
            @foreach ($makananKhas as $mk)<option value="{{ $mk->id }}" @selected(old('makanan_khas_id', $menu->makanan_khas_id ?? null) == $mk->id)>{{ $mk->nama }}</option>@endforeach
        </select>
        <p class="hint">Menu yang ditautkan ke katalog makanan khas akan muncul di halaman katalog & filter makanan khas.</p></div>
    <div><label class="label" for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="input">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="label" for="foto">Foto menu</label>
            <input id="foto" type="file" name="foto" accept="image/jpeg,image/png" class="input" data-preview="#prev">
            @error('foto')<p class="error">{{ $message }}</p>@enderror
            <div id="prev" class="mt-2"></div>
            @if ($menu && $menu->foto_url)<img src="{{ $menu->foto_url }}" alt="" class="mt-2 h-24 rounded-lg object-cover">@endif</div>
        <label class="flex items-center gap-2 text-sm font-medium self-center">
            <input type="hidden" name="tersedia" value="0">
            <input type="checkbox" name="tersedia" value="1" class="h-4 w-4 accent-marawa-600" @checked(old('tersedia', $menu->tersedia ?? true))> Menu tersedia
        </label>
    </div>
    <p class="hint">Menu baru/diubah akan ditinjau admin sebelum tampil di halaman publik.</p>
    <div class="flex gap-2">
        <button type="submit" class="btn-primary">Simpan menu</button>
        <a href="{{ route('pemilik.usaha.kelola', $usaha->id) }}#menu" class="btn-ghost">Batal</a>
    </div>
</form>
@endsection
