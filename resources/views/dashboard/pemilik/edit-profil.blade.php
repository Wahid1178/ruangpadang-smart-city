@extends('layouts.dashboard')
@php $baru = ! $usaha->exists; @endphp
@section('title', $baru ? 'Daftarkan Usaha Kuliner' : 'Edit Profil Usaha')

@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $baru ? route('pemilik.usaha.store') : route('pemilik.usaha.profil.update', $usaha->id) }}"
      class="grid gap-6 xl:grid-cols-3">
    @csrf
    @unless ($baru) @method('PUT') @endunless

    <div class="panel space-y-4 p-6 xl:col-span-2">
        @if ($usaha->status_verifikasi === 'ditolak' && $usaha->catatan_verifikasi)
            <div class="rounded-xl bg-error-container p-3 text-sm text-on-error-container"><b>Catatan admin:</b> {{ $usaha->catatan_verifikasi }} — perbaiki lalu simpan untuk mengajukan ulang.</div>
        @endif
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2"><label class="label" for="nama">Nama usaha *</label>
                <input id="nama" name="nama" value="{{ old('nama', $usaha->nama) }}" class="input" required maxlength="150">
                @error('nama')<p class="error">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="kategori">Jenis usaha</label>
                <input id="kategori" name="kategori" value="{{ old('kategori', $usaha->kategori) }}" class="input" list="jenis-usaha" placeholder="Rumah Makan">
                <datalist id="jenis-usaha">@foreach (['Rumah Makan', 'Kedai Minuman', 'Sate', 'Seafood', 'Kudapan', 'Oleh-oleh', 'Cafe'] as $j)<option value="{{ $j }}">@endforeach</datalist></div>
        </div>
        <div><label class="label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="input" maxlength="2000">{{ old('deskripsi', $usaha->deskripsi) }}</textarea></div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2"><label class="label" for="alamat">Alamat lengkap *</label>
                <input id="alamat" name="alamat" value="{{ old('alamat', $usaha->alamat) }}" class="input" required>
                @error('alamat')<p class="error">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="kecamatan">Kecamatan *</label>
                <select id="kecamatan" name="kecamatan" class="input" required>
                    <option value="">Pilih…</option>
                    @foreach ($kecamatan as $k)<option value="{{ $k }}" @selected(old('kecamatan', $usaha->kecamatan) === $k)>{{ $k }}</option>@endforeach
                </select>
                @error('kecamatan')<p class="error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div><label class="label" for="jam_operasional">Jam operasional</label><input id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $usaha->jam_operasional) }}" class="input" placeholder="10.00–22.00 WIB"></div>
            <div><label class="label" for="telepon">Telepon / WA</label><input id="telepon" name="telepon" value="{{ old('telepon', $usaha->telepon) }}" class="input"></div>
            <div><label class="label" for="website">Website / Instagram</label><input id="website" name="website" value="{{ old('website', $usaha->website) }}" class="input"></div>
        </div>
        <div>
            <span class="label">Titik lokasi * <span class="font-normal text-on-surface-variant">— klik peta atau geser penanda</span></span>
            <div class="h-72 overflow-hidden rounded-xl" data-map-picker data-lat-input="#latitude" data-lng-input="#longitude" data-jenis="kuliner"></div>
            <div class="mt-2 grid grid-cols-2 gap-3">
                <input id="latitude" name="latitude" value="{{ old('latitude', $usaha->latitude) }}" class="input" placeholder="Latitude" required>
                <input id="longitude" name="longitude" value="{{ old('longitude', $usaha->longitude) }}" class="input" placeholder="Longitude" required>
            </div>
            @error('latitude')<p class="error">{{ $message }}</p>@enderror
            <p class="hint">Titik lokasi dipakai untuk menampilkan destinasi wisata & event terdekat (integrasi Modul Wisata & Event).</p>
        </div>
    </div>

    <div class="space-y-6">
        <div class="panel space-y-3 p-6">
            <h3 class="font-title-md text-title-md font-bold">Foto usaha {{ $baru ? '*' : '' }}</h3>
            @unless ($baru)<img src="{{ $usaha->foto_url }}" alt="" class="h-40 w-full rounded-xl object-cover">@endunless
            <input type="file" name="foto" accept="image/jpeg,image/png" class="input" data-preview="#foto-preview" @if ($baru) required @endif>
            <p class="hint">JPG/PNG maksimal 2 MB.</p>
            @error('foto')<p class="error">{{ $message }}</p>@enderror
            <div id="foto-preview" class="grid grid-cols-1 gap-2"></div>
        </div>
        <div class="panel space-y-3 p-6">
            <p class="text-sm text-on-surface-variant">{{ $baru ? 'Usaha akan ditinjau administrator sebelum tampil di halaman publik.' : 'Status verifikasi: ' . $usaha->status_verifikasi }}</p>
            <button type="submit" class="btn-primary w-full">{{ $baru ? 'Kirim untuk verifikasi' : 'Simpan perubahan' }}</button>
            <a href="{{ $baru ? route('pemilik.dashboard') : route('pemilik.usaha.kelola', $usaha->id) }}" class="btn-ghost w-full">Batal</a>
        </div>
    </div>
</form>
@endsection
