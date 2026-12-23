<article class="group relative">
    <div class="relative aspect-[4/3] overflow-hidden rounded-md">
        <img src="{{ $u->foto_url }}" alt="{{ $u->nama_usaha }}" loading="lazy" decoding="async" class="img-zoom h-full w-full object-cover">
        @isset($u->jarak_km)<span class="badge absolute bottom-3 left-3 bg-arang/85 text-krem"><x-icon name="pin" size="h-3 w-3" /> {{ $u->jarak_km }} km</span>@endisset
    </div>
    <div class="mt-3.5 flex items-center justify-between gap-3">
        <span class="kicker text-emas-700">Kec. {{ $u->kecamatan }}</span>
        <x-rating-badge :rating="$u->rating_rata" :jumlah="$u->jumlah_ulasan" />
    </div>
    <h3 class="mt-1.5 font-display text-[1.35rem] leading-snug">
        <a href="{{ route('kuliner.show', $u) }}" class="after:absolute after:inset-0 group-hover:text-marawa-700">{{ $u->nama_usaha }}</a>
    </h3>
    <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $u->alamat }}</p>
    <p class="meta mt-3 flex items-center gap-1.5 border-t border-arang/10 pt-3"><x-icon name="wallet" size="h-3.5 w-3.5" /> {{ $u->harga_range ?? 'Menu belum tersedia' }}</p>
</article>
