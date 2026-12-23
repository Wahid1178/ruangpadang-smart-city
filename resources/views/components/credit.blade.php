@props(['path' => null])
@php $c = function_exists('photo_credit') ? photo_credit($path) : null; @endphp
@if ($c)
    <span {{ $attributes->merge(['class' => 'text-[11px] leading-tight']) }}>
        Foto: <a href="{{ $c['source'] }}" target="_blank" rel="noopener license" class="underline decoration-current/30 underline-offset-2 hover:decoration-current">{{ \Illuminate\Support\Str::limit($c['author'], 40) }}</a>{{ $c['license'] ? ' · ' . $c['license'] : '' }}
    </span>
@endif
