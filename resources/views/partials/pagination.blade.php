@if ($paginator->hasPages())
    <nav class="mt-12 flex items-center justify-between gap-4 border-t border-arang/12 pt-5" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center gap-1.5 text-sm text-stone-400"><x-icon name="arrow-left" /> Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 text-sm font-semibold hover:text-marawa-700"><x-icon name="arrow-left" /> Sebelumnya</a>
        @endif

        <div class="hidden items-center gap-1 sm:flex">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-stone-400">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="grid h-9 min-w-9 place-items-center rounded-md bg-arang px-2 font-mono text-sm text-krem">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="grid h-9 min-w-9 place-items-center rounded-md px-2 font-mono text-sm text-stone-600 hover:bg-arang/5 hover:text-arang">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>
        <span class="meta sm:hidden">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 text-sm font-semibold hover:text-marawa-700">Berikutnya <x-icon name="arrow-right" /></a>
        @else
            <span class="inline-flex items-center gap-1.5 text-sm text-stone-400">Berikutnya <x-icon name="arrow-right" /></span>
        @endif
    </nav>
@endif
