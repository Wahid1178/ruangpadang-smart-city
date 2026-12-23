{{--
    Kartu bersama Wisata / Kuliner / Event. $k = array dari App\Support\Kartu.
    Opsional: $label (teks badge kiri atas, default kategori), $compact (bool).
--}}
@php
    $aksen = ['wisata' => 'bg-primary text-on-primary', 'kuliner' => 'bg-secondary text-on-secondary', 'event' => 'bg-[#0f766e] text-white'][$k['jenis']] ?? 'bg-primary text-on-primary';
    $link = ['wisata' => 'text-primary', 'kuliner' => 'text-secondary', 'event' => 'text-[#0f766e]'][$k['jenis']] ?? 'text-primary';
    $compact = $compact ?? false;
@endphp
<article class="group relative bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col h-full">
    <div class="relative {{ $compact ? 'h-36' : 'h-52' }} bg-surface-container overflow-hidden">
        <img src="{{ $k['foto'] }}" alt="{{ $k['judul'] }}" loading="lazy" decoding="async"
             onerror="this.onerror=null;this.src='{{ asset('images/seed/site-' . $k['jenis'] . '.jpg') }}';"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full {{ $aksen }} font-label-caps text-[10px] uppercase tracking-wider shadow-sm max-w-[75%] truncate">
            {{ $label ?? $k['badge'] }}
        </span>
        @if (! is_null($k['jarak_km'] ?? null))
            <span class="absolute bottom-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-black/70 text-white text-[11px] font-semibold">
                <span class="material-symbols-outlined text-[14px]">near_me</span>{{ number_format($k['jarak_km'], 1, ',', '.') }} km
            </span>
        @endif
        @if (! empty($k['meta']))
            <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-black/70 text-white text-[11px] font-semibold max-w-[60%] truncate">{{ $k['meta'] }}</span>
        @endif
    </div>

    <div class="{{ $compact ? 'p-4' : 'p-5' }} flex-1 flex flex-col justify-between gap-3">
        <div>
            <div class="flex items-center justify-between gap-2 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wide text-on-surface-variant">{{ $k['label'] }}</span>
                @if ($k['rating'])
                    <span class="inline-flex items-center gap-0.5 text-xs font-bold text-on-surface">
                        <span class="material-symbols-outlined text-[15px] text-[#f6be39]" style="font-variation-settings:'FILL' 1">star</span>
                        {{ number_format($k['rating'], 1) }}
                        <span class="font-normal text-on-surface-variant">({{ $k['jumlah_ulasan'] }})</span>
                    </span>
                @elseif (! empty($k['harga']))
                    <span class="text-xs font-bold text-on-surface">{{ $k['harga'] }}</span>
                @endif
            </div>
            <h3 class="font-headline-sm {{ $compact ? 'text-[17px] leading-6' : 'text-headline-sm' }} text-on-surface font-bold line-clamp-1">
                <a href="{{ $k['url'] }}" class="after:absolute after:inset-0 hover:text-primary">{{ $k['judul'] }}</a>
            </h3>
            @unless ($compact)
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 line-clamp-2">{{ $k['desc'] }}</p>
            @endunless
        </div>
        <div class="pt-3 border-t border-surface-container flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1 text-xs text-on-surface-variant truncate">
                <span class="material-symbols-outlined text-[15px] {{ $link }}">location_on</span>
                <span class="truncate">{{ $k['lokasi'] }}</span>
            </span>
            <span class="shrink-0 inline-flex items-center gap-1 text-xs font-bold {{ $link }}">
                Lihat <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </span>
        </div>
    </div>
</article>
