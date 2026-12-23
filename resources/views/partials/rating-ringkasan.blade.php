{{-- Ringkasan rating. $obj (rating_rata, jumlah_ulasan), $distribusi (rating => n) --}}
<div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:gap-10">
    <div class="sm:w-40 text-center sm:text-left">
        <div class="font-jakarta text-6xl font-extrabold leading-none text-on-surface">{{ number_format($obj->rating_rata, 1) }}</div>
        <x-stars :rating="$obj->rating_rata" size="h-4 w-4" class="mt-2 justify-center sm:justify-start" />
        <div class="mt-1 text-sm text-on-surface-variant">dari {{ $obj->jumlah_ulasan }} ulasan</div>
    </div>
    <dl class="flex-1 space-y-2">
        @for ($r = 5; $r >= 1; $r--)
            @php $n = $distribusi[$r] ?? 0; $pct = $obj->jumlah_ulasan ? $n / $obj->jumlah_ulasan * 100 : 0; @endphp
            <div class="flex items-center gap-3 text-sm">
                <dt class="w-16 shrink-0 whitespace-nowrap text-xs text-on-surface-variant">{{ $r }} bintang</dt>
                <dd class="h-2 flex-1 overflow-hidden rounded-full bg-surface-container" aria-hidden="true"><div class="h-full rounded-full bg-[#f6be39]" style="width: {{ $pct }}%"></div></dd>
                <dd class="w-8 text-right text-xs text-on-surface-variant">{{ $n }}</dd>
            </div>
        @endfor
    </dl>
</div>
