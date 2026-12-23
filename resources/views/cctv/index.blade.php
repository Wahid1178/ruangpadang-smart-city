<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantauan CCTV Kota Padang — RuangPadang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
</head>
<body class="bg-slate-950 text-white min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-amber-400">RuangPadang Smart Tourism</p>
                <h1 class="text-2xl font-bold mt-1">Pantauan CCTV Langsung Kota Padang</h1>
                <p class="text-sm text-slate-400 mt-1">Cek kondisi kepadatan lalu lintas &amp; cuaca di titik wisata secara real-time.</p>
            </div>
            <a href="{{ route('home') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold">
                &larr; Kembali ke Beranda
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($cctvs as $cam)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
                    <div class="px-4 py-3 bg-slate-800/80 flex items-center justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-red-500 animate-pulse"></span>
                                <h2 class="font-bold text-sm">{{ $cam->name }}</h2>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">Kec. {{ $cam->kecamatan }} &bull; {{ $cam->address ?? 'Kota Padang' }}</p>
                        </div>
                        <span id="status-cam-{{ $cam->id }}" class="text-[11px] px-2.5 py-1 rounded-full bg-slate-700 text-slate-200">
                            Memuat...
                        </span>
                    </div>

                    <video id="video-cam-{{ $cam->id }}"
                           data-hls="{{ $cam->playback_url }}"
                           data-status="status-cam-{{ $cam->id }}"
                           class="w-full aspect-video bg-black"
                           controls autoplay muted playsinline></video>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400 bg-slate-900 rounded-2xl border border-slate-800">
                    Belum ada kamera CCTV aktif yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('video[data-hls]').forEach(video => {
                const url    = video.dataset.hls;
                const status = document.getElementById(video.dataset.status);

                if (typeof Hls !== 'undefined' && Hls.isSupported()) {
                    const hls = new Hls({ lowLatencyMode: true, backBufferLength: 30 });
                    hls.loadSource(url);
                    hls.attachMedia(video);

                    hls.on(Hls.Events.MANIFEST_PARSED, () => {
                        status.textContent = 'Live';
                        status.className = 'text-[11px] px-2.5 py-1 rounded-full bg-emerald-900/70 text-emerald-300 font-bold';
                        video.play().catch(() => {});
                    });

                    hls.on(Hls.Events.ERROR, (ev, data) => {
                        if (data.fatal) {
                            status.textContent = 'Offline';
                            status.className = 'text-[11px] px-2.5 py-1 rounded-full bg-red-900/70 text-red-300 font-bold';
                        }
                    });
                } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                    video.src = url;
                    status.textContent = 'Live';
                } else {
                    status.textContent = 'Tidak Didukung';
                }
            });
        });
    </script>
</body>
</html>
