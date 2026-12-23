@php
    $nav = [
        ['Wisata', 'wisata.index', 'wisata.*'],
        ['Kuliner', 'kuliner.index', 'kuliner.*'],
        ['Makanan Khas', 'makanan.index', 'makanan.*'],
        ['Agenda Budaya', 'event.index', 'event.*|tiket.*'],
        ['Peta', 'peta', 'peta'],
    ];
    $aktif = fn ($p) => collect(explode('|', $p))->contains(fn ($x) => request()->routeIs($x));
@endphp
<header class="sticky top-0 z-40 border-b border-arang/10 bg-krem/95 backdrop-blur-sm supports-[backdrop-filter]:bg-krem/85">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-6 px-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="RuangPadang, beranda">
            <img src="{{ asset('images/logo.svg') }}" alt="" class="h-8 w-8 bg-transparent">
            <span class="font-display text-[22px] font-semibold leading-none tracking-tight">Ruang<em class="font-normal text-marawa-700">Padang</em></span>
        </a>

        <nav class="hidden h-full items-stretch gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($nav as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @if ($aktif($pattern)) aria-current="page" @endif
                   class="relative flex items-center px-3 text-[14px] font-medium transition-colors {{ $aktif($pattern) ? 'text-arang after:absolute after:inset-x-3 after:bottom-0 after:h-0.5 after:bg-marawa-600' : 'text-arang/65 hover:text-arang' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <form action="{{ route('cari') }}" class="ml-auto hidden md:block" role="search">
            <label class="relative block">
                <span class="sr-only">Cari di RuangPadang</span>
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" />
                <input name="q" value="{{ request()->routeIs('cari') ? request('q') : '' }}" placeholder="Cari pantai, rendang, randai…" class="input w-52 py-2 pl-9 xl:w-64">
            </label>
        </form>

        <div class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('tiket.cek') }}" class="btn-ghost btn-sm"><x-icon name="ticket" /> Cek Tiket</a>
            @auth
                <div class="relative" data-dropdown>
                    <button type="button" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" class="flex items-center gap-2 rounded-md py-1 pl-1 pr-2 transition hover:bg-arang/5">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-arang font-display text-sm text-krem">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="text-left leading-tight"><span class="block text-[13px] font-semibold">{{ Str::limit(auth()->user()->name, 16) }}</span><span class="block text-[11px] text-stone-500">{{ auth()->user()->role_label }}</span></span>
                        <x-icon name="chevron-down" class="text-stone-400" />
                    </button>
                    <div data-dropdown-menu class="absolute right-0 top-full z-50 mt-2 hidden w-56 rounded-lg border border-arang/10 bg-white p-1.5 shadow-[0_12px_32px_-12px_rgba(29,27,24,.25)]">
                        @if (auth()->user()->role !== 'wisatawan')
                            <a href="{{ auth()->user()->homeRoute() }}" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-sm hover:bg-krem"><x-icon name="grid" class="text-stone-500" /> Dashboard</a>
                        @endif
                        <a href="{{ route('tiket.saya') }}" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-sm hover:bg-krem"><x-icon name="ticket" class="text-stone-500" /> Tiket Saya</a>
                        <div class="my-1 border-t border-arang/10"></div>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-md px-3 py-2 text-left text-sm text-marawa-700 hover:bg-marawa-50"><x-icon name="logout" /> Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-ink btn-sm">Daftar</a>
            @endauth
        </div>

        <button type="button" class="btn-ghost -mr-2 ml-auto px-2 md:ml-0 lg:hidden" data-toggle="#mobile-nav" aria-controls="mobile-nav" aria-expanded="false" aria-label="Buka menu">
            <x-icon name="menu" size="h-6 w-6" />
        </button>
    </div>

    <div id="mobile-nav" class="hidden border-t border-arang/10 bg-krem lg:hidden">
        <div class="mx-auto max-w-7xl px-4 pb-5 pt-3 sm:px-6">
            <form action="{{ route('cari') }}" class="mb-3 md:hidden" role="search">
                <label class="relative block"><span class="sr-only">Cari</span>
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" />
                    <input name="q" placeholder="Cari pantai, rendang, randai…" class="input pl-9">
                </label>
            </form>
            <nav class="divide-y divide-arang/10 border-y border-arang/10" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="flex items-center justify-between py-3 font-display text-xl {{ request()->routeIs('home') ? 'text-marawa-700' : '' }}">Beranda <x-icon name="arrow-right" class="text-stone-400" /></a>
                @foreach ($nav as [$label, $route, $pattern])
                    <a href="{{ route($route) }}" class="flex items-center justify-between py-3 font-display text-xl {{ $aktif($pattern) ? 'text-marawa-700' : '' }}">{{ $label }} <x-icon name="arrow-right" class="text-stone-400" /></a>
                @endforeach
            </nav>
            <div class="mt-4 grid gap-2">
                <a href="{{ route('tiket.cek') }}" class="btn-outline justify-start"><x-icon name="ticket" /> Cek Tiket</a>
                @auth
                    @if (auth()->user()->role !== 'wisatawan')
                        <a href="{{ auth()->user()->homeRoute() }}" class="btn-outline justify-start"><x-icon name="grid" /> Dashboard</a>
                    @endif
                    <a href="{{ route('tiket.saya') }}" class="btn-outline justify-start"><x-icon name="ticket" /> Tiket Saya</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-ghost w-full justify-start text-marawa-700"><x-icon name="logout" /> Keluar ({{ auth()->user()->name }})</button></form>
                @else
                    <div class="grid grid-cols-2 gap-2"><a href="{{ route('login') }}" class="btn-outline">Masuk</a><a href="{{ route('register') }}" class="btn-ink">Daftar</a></div>
                @endauth
            </div>
        </div>
    </div>
</header>
