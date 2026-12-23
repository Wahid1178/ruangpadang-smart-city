@props(['rating' => 0, 'size' => 'h-4 w-4'])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-px']) }} role="img" aria-label="Rating {{ number_format($rating, 1) }} dari 5">
    @for ($i = 1; $i <= 5; $i++)
        @php $fill = max(0, min(1, $rating - ($i - 1))); $gid = 's' . $i . '-' . uniqid(); @endphp
        <svg class="{{ $size }}" viewBox="0 0 20 20" aria-hidden="true">
            <defs><linearGradient id="{{ $gid }}"><stop offset="{{ $fill * 100 }}%" stop-color="#bf8a1c"/><stop offset="{{ $fill * 100 }}%" stop-color="#d9d0c1"/></linearGradient></defs>
            <path fill="url(#{{ $gid }})" d="M10 1.5l2.6 5.6 6.1.7-4.5 4.2 1.2 6L10 15l-5.4 3 1.2-6L1.3 7.8l6.1-.7z"/>
        </svg>
    @endfor
</span>
