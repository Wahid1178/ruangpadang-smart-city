{{-- Form destinasi bersama Admin & Pengelola. $d, $kategori, $action, $method, $mode ('admin'|'pengelola'), $pengelola (admin) --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
    @csrf @if ($method !== 'POST') @method($method) @endif
    <div class="panel space-y-4 p-6 xl:col-span-2">
        @if ($d->status_verifikasi === 'ditolak' && $d->catatan_verifikasi)
            <div class="rounded-md border border-marawa-600/25 bg-marawa-50 p-3 text-sm text-marawa-800"><b>Catatan admin:</b> {{ $d->catatan_verifikasi }}</div>
        @endif
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2"><label class="label" for="nama">Nama destinasi</label><input id="nama" name="nama" value="{{ old('nama', $d->nama) }}" class="input" required maxlength="150">@error('nama')<p class="error">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="input" required><option value="">Pilih…</option>@foreach ($kategori as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $d->kategori_id) == $k->id)>{{ $k->nama }}</option>@endforeach</select>
                @error('kategori_id')<p class="error">{{ $message }}</p>@enderror</div>
        </div>
        <div><label class="label" for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="6" class="input" required minlength="30">{{ old('deskripsi', $d->deskripsi) }}</textarea>@error('deskripsi')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="label" for="alamat">Alamat</label><input id="alamat" name="alamat" value="{{ old('alamat', $d->alamat) }}" class="input" required>@error('alamat')<p class="error">{{ $message }}</p>@enderror</div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div><label class="label" for="jam_operasional">Jam operasional</label><input id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $d->jam_operasional) }}" class="input" placeholder="08.00–18.00 WIB"></div>
            <div><label class="label" for="harga_tiket">Harga tiket</label><input id="harga_tiket" name="harga_tiket" value="{{ old('harga_tiket', $d->harga_tiket) }}" class="input" placeholder="Gratis / Rp10.000"></div>
            <div><label class="label" for="kontak">Kontak</label><input id="kontak" name="kontak" value="{{ old('kontak', $d->kontak) }}" class="input"></div>
        </div>
        <div>
            <span class="label">Lokasi pada peta <span class="font-normal text-stone-500">— klik peta atau geser marker</span></span>
            <div class="h-72 overflow-hidden rounded-md border border-arang/15" data-map-picker data-lat-input="#latitude" data-lng-input="#longitude" data-jenis="wisata"></div>
            <div class="mt-2 grid grid-cols-2 gap-3">
                <input id="latitude" name="latitude" value="{{ old('latitude', $d->latitude) }}" class="input" placeholder="Latitude" required>
                <input id="longitude" name="longitude" value="{{ old('longitude', $d->longitude) }}" class="input" placeholder="Longitude" required>
            </div>
            @error('latitude')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6">
        <div class="panel space-y-3 p-6">
            <h3 class="font-display text-xl">Foto destinasi</h3>
            @if ($d->exists && $d->foto->isNotEmpty())
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($d->foto as $f)
                        <div class="relative rounded-md ring-1 ring-black/10">
                            <img src="{{ $f->url }}" class="h-24 w-full rounded-md object-cover" alt="">
                            <label class="absolute left-1 top-1 badge bg-white/90 text-arang"><input type="radio" name="sampul_id" value="{{ $f->id }}" @checked($f->is_sampul) class="accent-marawa-600"> Sampul</label>
                            <label class="absolute bottom-1 right-1 badge bg-marawa-600 text-white"><input type="checkbox" name="hapus_foto[]" value="{{ $f->id }}"> Hapus</label>
                        </div>
                    @endforeach
                </div>
            @endif
            <input type="file" name="foto[]" multiple accept="image/jpeg,image/png" class="input" data-preview="#foto-preview" {{ $d->exists ? '' : 'required' }}>
            <p class="text-xs text-stone-500">JPG/PNG maks 2 MB per foto, hingga 6 foto. Foto pertama menjadi sampul.</p>
            @error('foto')<p class="error">{{ $message }}</p>@enderror @error('foto.*')<p class="error">{{ $message }}</p>@enderror
            <div id="foto-preview" class="grid grid-cols-2 gap-2"></div>
        </div>

        @if ($mode === 'admin')
            <div class="panel space-y-4 p-6">
                <div><label class="label" for="pengelola_id">Pengelola wisata</label>
                    <select id="pengelola_id" name="pengelola_id" class="input"><option value="">— Tanpa pengelola —</option>@foreach ($pengelola as $p)<option value="{{ $p->id }}" @selected(old('pengelola_id', $d->pengelola_id) == $p->id)>{{ $p->name }}</option>@endforeach</select></div>
                <label class="flex items-center gap-2 text-sm font-medium"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" class="h-4 w-4 accent-marawa-600" @checked(old('is_published', $d->exists ? $d->is_published : true))> Publikasikan</label>
                <button class="btn-primary w-full">Simpan destinasi</button>
            </div>
        @else
            <div class="panel space-y-3 p-6">
                <p class="text-sm text-stone-600">Data akan ditinjau admin sebelum tampil ke publik. Setiap perubahan akan diajukan ulang.</p>
                <button class="btn-primary w-full"><x-icon name="send" /> Ajukan verifikasi</button>
            </div>
        @endif
    </div>
</form>
