@props(['rating' => 0, 'jumlah' => 0])
@if ($jumlah > 0)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 text-[13px] font-semibold text-arang']) }} aria-label="Rating {{ number_format($rating, 1) }} dari 5, {{ $jumlah }} ulasan">
        <svg class="h-3.5 w-3.5 text-emas-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.6 6.1.7-4.5 4.2 1.2 6L10 15l-5.4 3 1.2-6L1.3 7.8l6.1-.7z"/></svg>{{ number_format($rating, 1) }}<span class="font-normal text-stone-500">({{ $jumlah }})</span>
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center text-[13px] text-stone-500']) }}>Belum diulas</span>
@endif
