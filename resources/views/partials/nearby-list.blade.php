{{-- $judul, $list (koleksi dengan jarak_km), $jenis: wisata|kuliner|event, $kosong --}}
<div>
    <h3 class="kicker mb-3 font-sans {{ ['wisata' => 'text-marawa-700', 'kuliner' => 'text-emas-700', 'event' => 'text-laut-600'][$jenis] }}">{{ $judul }}</h3>
    <ul class="divide-y divide-arang/10 border-t border-arang/10">
        @forelse ($list as $x)
            @php
                [$url, $img, $nama, $info] = match ($jenis) {
                    'wisata' => [
                        \Illuminate\Support\Facades\Route::has('wisata.show') ? route('wisata.show', $x) : '#',
                        $x->sampul_url,
                        $x->nama,
                        $x->kategori?->nama,
                    ],
                    'event' => [
                        \Illuminate\Support\Facades\Route::has('event.show') ? route('event.show', $x->slug ?? $x) : '#',
                        $x->gambar_url ?? asset('images/placeholder.jpg'),
                        $x->nama ?? $x->judul ?? 'Event',
                        isset($x->tanggal_mulai) ? \Illuminate\Support\Carbon::parse($x->tanggal_mulai)->translatedFormat('d M Y') : '',
                    ],
                    'kuliner' => [
                        \Illuminate\Support\Facades\Route::has('kuliner.show') ? route('kuliner.show', $x->id_usaha ?? $x->id ?? $x) : '#',
                        $x->foto_url ?? asset('images/placeholder.jpg'),
                        $x->nama_usaha,
                        $x->jumlah_ulasan ? '★ ' . number_format($x->rating_rata, 1) : 'Belum diulas',
                    ],
                };
            @endphp
            <li class="group relative flex items-center gap-3 py-3">
                <img src="{{ $img }}" class="h-14 w-16 shrink-0 rounded object-cover" alt="" loading="lazy">
                <div class="min-w-0 flex-1">
                    <a href="{{ $url }}" class="line-clamp-2 font-display text-[17px] leading-snug after:absolute after:inset-0 group-hover:text-marawa-700">{{ $nama }}</a>
                    <div class="meta mt-0.5">{{ $info }} · {{ $x->jarak_km }} km</div>
                </div>
            </li>
        @empty
            <li class="py-4 text-sm text-stone-500">{{ $kosong }}</li>
        @endforelse
    </ul>
</div>
