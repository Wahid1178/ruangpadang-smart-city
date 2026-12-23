<article class="group relative">
    <div class="relative aspect-[4/3] overflow-hidden rounded-md">
        <img src="{{ $d->sampul_url }}" alt="{{ $d->nama }}" loading="lazy" decoding="async" class="img-zoom h-full w-full object-cover">
        @isset($d->jarak_km)<span class="badge absolute bottom-3 left-3 bg-arang/85 text-krem"><x-icon name="pin" size="h-3 w-3" /> {{ $d->jarak_km }} km</span>@endisset
    </div>
    <div class="mt-3.5 flex items-center justify-between gap-3">
        <span class="kicker text-marawa-700">{{ $d->kategori->nama }}</span>
        <x-rating-badge :rating="$d->rating_rata" :jumlah="$d->jumlah_ulasan" />
    </div>
    <h3 class="mt-1.5 font-display text-[1.4rem] leading-snug">
        <a href="{{ route('wisata.show', $d) }}" class="after:absolute after:inset-0 group-hover:text-marawa-700">{{ $d->nama }}</a>
    </h3>
    <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $d->alamat }}</p>
    <dl class="meta mt-3 flex flex-wrap gap-x-4 gap-y-1 border-t border-arang/10 pt-3">
        <div class="flex items-center gap-1.5"><dt class="sr-only">Tiket</dt><x-icon name="ticket" size="h-3.5 w-3.5" /><dd>{{ $d->harga_tiket ?: '—' }}</dd></div>
        <div class="flex items-center gap-1.5"><dt class="sr-only">Jam buka</dt><x-icon name="clock" size="h-3.5 w-3.5" /><dd>{{ Str::limit($d->jam_operasional ?: '—', 24) }}</dd></div>
    </dl>
</article>
