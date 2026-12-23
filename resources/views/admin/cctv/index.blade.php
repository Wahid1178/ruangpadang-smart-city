@extends('layouts.dashboard')

@section('title', 'Manajemen CCTV Kota Padang — RuangPadang')

@section('content')
<div class="flex flex-col w-full gap-space-lg">

    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-space-md">
        <div>
            <div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
                <span>Super Admin</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-primary font-bold">Pantauan CCTV Kota Padang</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface mt-1">Manajemen Kamera CCTV (LL-HLS)</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Tambahkan link stream <code>.m3u8</code> dari Dishub/Diskominfo Padang untuk ditampilkan di peta GIS Command Center dan halaman publik.
            </p>
        </div>

        @if(Route::has('cctv.index'))
            <a href="{{ route('cctv.index') }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-container text-on-surface text-xs font-bold transition shrink-0">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                <span>Lihat Halaman Publik CCTV</span>
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-[#F0FDF4] border border-[#BBF7D0] text-[#15803D] text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">

        {{-- Form Tambah CCTV --}}
        <div class="lg:col-span-4 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-4">Tambah Titik CCTV Baru</h2>
            <form action="{{ route('admin.cctv.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Nama Titik Kamera *</label>
                    <input type="text" name="name" required placeholder="Contoh: Simpang Kandis / Pantai Padang"
                           class="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Kecamatan *</label>
                    <select name="kecamatan" required
                            class="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm">
                        @foreach($kecamatans as $kec)
                            <option value="{{ $kec }}">Kec. {{ $kec }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Alamat / Lokasi Detail</label>
                    <input type="text" name="address" placeholder="Jl. Samudera, Padang Barat"
                           class="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Latitude</label>
                        <input type="number" step="0.0000001" name="latitude" placeholder="-0.9492000"
                               class="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Longitude</label>
                        <input type="number" step="0.0000001" name="longitude" placeholder="100.3543000"
                               class="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/40 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">URL Stream HLS (.m3u8) *</label>
                    <textarea name="stream_url" rows="3" required
                              placeholder="https://streamcctv.padang.go.id:3000/stream/.../index.m3u8"
                              class="w-full p-3 rounded-lg bg-surface-container-low border border-outline-variant/40 text-xs font-mono"></textarea>
                    <p class="text-[11px] text-on-surface-variant mt-1">
                        Parameter <code>?_HLS_msn=...</code> otomatis dibersihkan oleh sistem saat disimpan.
                    </p>
                </div>

                <div class="space-y-2 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-on-surface cursor-pointer">
                        <input type="checkbox" name="use_proxy" value="1" checked class="rounded text-primary">
                        <span>Gunakan Proxy Laravel (hindari error CORS)</span>
                    </label>
                    <br>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-on-surface cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-primary">
                        <span>Aktifkan di Peta GIS &amp; Publik</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-sm font-bold shadow-sm transition cursor-pointer">
                    Simpan Kamera CCTV
                </button>
            </form>
        </div>

        {{-- Daftar CCTV + Live Preview --}}
        <div class="lg:col-span-8 space-y-space-lg">

            {{-- Player Preview --}}
            <div class="bg-slate-900 text-white rounded-xl overflow-hidden shadow-sm border border-slate-800">
                <div class="px-4 py-3 bg-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500 animate-pulse"></span>
                        <span id="preview-title" class="text-sm font-bold">Pilih kamera di bawah untuk pratinjau langsung</span>
                    </div>
                    <span id="preview-status" class="text-xs text-slate-300">Siap</span>
                </div>
                <video id="admin-cctv-player" class="w-full aspect-video max-h-[340px] bg-black" controls autoplay muted playsinline></video>
            </div>

            {{-- Tabel Kamera --}}
            <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
                <div class="p-space-lg pb-3 flex items-center justify-between">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Daftar Kamera Terdaftar ({{ $cctvs->count() }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-surface-container-low text-on-surface-variant text-[11px] uppercase font-bold">
                            <tr>
                                <th class="py-3 px-4">Kamera &amp; Kecamatan</th>
                                <th class="py-3 px-4">Koordinat</th>
                                <th class="py-3 px-4">Mode</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/20">
                            @forelse($cctvs as $cam)
                                <tr class="hover:bg-surface-container-low/60">
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-on-surface">{{ $cam->name }}</div>
                                        <div class="text-xs text-on-surface-variant">Kec. {{ $cam->kecamatan }} &bull; {{ $cam->address ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">
                                        {{ $cam->latitude && $cam->longitude ? $cam->latitude . ', ' . $cam->longitude : 'Belum diset' }}
                                    </td>
                                    <td class="py-3 px-4 text-xs">
                                        <span class="px-2 py-0.5 rounded-full font-bold {{ $cam->use_proxy ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $cam->use_proxy ? 'Proxy Laravel' : 'Direct URL' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <form action="{{ route('admin.cctv.toggle', $cam) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-0.5 rounded-full text-xs font-bold cursor-pointer {{ $cam->is_active ? 'bg-[#F0FDF4] text-[#15803D]' : 'bg-slate-100 text-slate-600' }}">
                                                {{ $cam->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap space-x-1.5">
                                        <button type="button"
                                                onclick="window.playAdminCctv('{{ addslashes($cam->name) }}', '{{ $cam->playback_url }}')"
                                                class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-white text-xs font-bold cursor-pointer">
                                            Putar Live
                                        </button>
                                        <form action="{{ route('admin.cctv.destroy', $cam) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus kamera CCTV ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-on-surface-variant">Belum ada kamera CCTV.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
<script>
(function () {
    let hlsInstance = null;

    window.playAdminCctv = function (title, url) {
        const video  = document.getElementById('admin-cctv-player');
        const label  = document.getElementById('preview-title');
        const status = document.getElementById('preview-status');

        label.textContent  = title;
        status.textContent = 'Menghubungkan...';

        if (hlsInstance) {
            hlsInstance.destroy();
            hlsInstance = null;
        }

        if (typeof Hls !== 'undefined' && Hls.isSupported()) {
            hlsInstance = new Hls({ lowLatencyMode: true, backBufferLength: 30 });
            hlsInstance.loadSource(url);
            hlsInstance.attachMedia(video);
            hlsInstance.on(Hls.Events.MANIFEST_PARSED, () => {
                status.textContent = 'Live Aktif';
                video.play().catch(() => {});
            });
            hlsInstance.on(Hls.Events.ERROR, (ev, data) => {
                if (data.fatal) {
                    status.textContent = 'Gagal memuat stream (offline / timeout)';
                }
            });
        } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
            video.src = url;
            video.addEventListener('loadedmetadata', () => {
                status.textContent = 'Live Aktif';
                video.play().catch(() => {});
            }, { once: true });
        } else {
            status.textContent = 'Browser tidak mendukung HLS';
        }
    };
})();
</script>
@endsection
