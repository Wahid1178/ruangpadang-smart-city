<div class="mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 border-b border-arang/12 pb-4">
    <div class="max-w-2xl">
        @isset($eyebrow)<p class="kicker mb-2 text-marawa-700">{{ $eyebrow }}</p>@endisset
        <h2 class="font-display text-3xl leading-tight sm:text-[2.5rem]">{{ $title }}</h2>
        @isset($sub)<p class="mt-2 text-stone-600">{{ $sub }}</p>@endisset
    </div>
    @isset($link)<a href="{{ $link }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold hover:text-marawa-700">{{ $linkText ?? 'Lihat semua' }} <x-icon name="arrow-right" class="transition group-hover:translate-x-0.5" /></a>@endisset
</div>
