@php [$badge, $badgeCls] = $e->badge; @endphp
<article class="group relative flex flex-col">
    <div class="relative aspect-[3/2] overflow-hidden rounded-md">
        <img src="{{ $e->gambar_url }}" alt="{{ $e->nama }}" loading="lazy" decoding="async" class="img-zoom h-full w-full object-cover {{ $e->sudah_selesai ? 'grayscale-[.6]' : '' }}">
        <div class="absolute bottom-0 left-0 flex items-stretch rounded-tr-md bg-krem text-center">
            <div class="px-3 py-2">
                <div class="font-mono text-[10px] uppercase tracking-widest text-marawa-700">{{ $e->tanggal_mulai->translatedFormat('M') }}</div>
                <div class="font-display text-2xl leading-none">{{ $e->tanggal_mulai->format('d') }}</div>
            </div>
        </div>
        <span class="badge absolute right-3 top-3 {{ $badgeCls }}">{{ $badge }}</span>
        @isset($e->jarak_km)<span class="badge absolute bottom-3 right-3 bg-arang/85 text-krem"><x-icon name="pin" size="h-3 w-3" /> {{ $e->jarak_km }} km</span>@endisset
    </div>
    <div class="mt-3.5 flex items-center justify-between gap-3">
        <span class="kicker text-marawa-700">{{ $e->kategori }}</span>
        <span class="meta">{{ $e->tanggal_mulai->translatedFormat('D') }}, {{ $e->tanggal_mulai->format('H.i') }} WIB</span>
    </div>
    <h3 class="mt-1.5 font-display text-[1.35rem] leading-snug">
        <a href="{{ route('event.show', $e) }}" class="after:absolute after:inset-0 group-hover:text-marawa-700">{{ $e->nama }}</a>
    </h3>
    <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $e->lokasi }}</p>
    <div class="mt-auto flex items-center justify-between border-t border-arang/10 pt-3 text-sm">
        <span class="font-semibold">{{ $e->harga_label }}</span>
        <span class="meta">sisa {{ number_format($e->kuota_tersisa, 0, ',', '.') }}/{{ number_format($e->kuota, 0, ',', '.') }}</span>
    </div>
</article>
