{{-- HEADER / NAVBAR - RuangPadang (sesuai desain asli) --}}
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-20 max-w-[1280px] mx-auto px-6 lg:px-margin flex items-center justify-between gap-space-md">

        {{-- Logo + Nav Links --}}
        <div class="flex items-center gap-space-lg">
            <a class="flex items-center gap-space-sm focus:outline-none" href="{{ route('home') }}">
                <img alt="Logo RuangPadang"class="h-10 w-auto object-contain"src="{{ asset('images/logo-ruangpadang.png') }}" />

            </a>

            <nav class="hidden xl:flex items-center gap-space-lg">
                <a href="{{ route('home') }}"
                   class="py-2 transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Beranda
                </a>
                <a href="{{ route('destinasi.index') }}"
                   class="py-2 transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('destinasi.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Destinasi Wisata
                </a>
                <a href="{{ route('kuliner.index') }}"
                   class="py-2 transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('kuliner.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Kuliner Khas
                </a>
                <a href="{{ route('event.index') }}"
                   class="py-2 transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('event.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Event & Budaya
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="py-2 transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('laporan.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Laporan Warga
                </a>
                <a href="{{ route('tentang.index') }}"
                   class="py-2 transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('tentang.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Tentang Kami
                </a>
            </nav>
        </div>

        {{-- Tombol Kanan --}}
<div class="flex items-center gap-space-sm">
    {{-- Search --}}
    <button aria-label="Pencarian" class="p-2 text-on-surface-variant hover:text-on-surface rounded-lg hover:bg-surface-container transition-colors" type="button">
        <span class="material-symbols-outlined">search</span>
    </button>

    {{-- Bahasa --}}
    <div class="hidden sm:flex items-center px-space-xs py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant">
        ID
    </div>

    {{-- Buat Laporan --}}
    <a href="{{ route('laporan.index') }}"
       class="hidden md:inline-flex items-center gap-space-xs bg-secondary text-on-secondary hover:bg-on-secondary-container px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all shadow-sm">
        <span class="material-symbols-outlined text-[18px]">campaign</span>
        <span>Buat Laporan</span>
    </a>

    {{-- Auth Buttons --}}
    @auth
        {{-- Sudah Login --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm">
                {{ Auth::user()->name ?? 'Dashboard' }}
            </a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-surface-container hover:bg-error-container text-on-surface hover:text-error font-label-md text-label-md transition-colors">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    @else
        {{-- Belum Login --}}
        <a href="{{ route('login') }}"
           class="inline-flex items-center bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm">
            Masuk / Daftar
        </a>
    @endauth

    {{-- Avatar --}}
    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
        <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
    </div>
</div>

            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
            </div>
        </div>
    </div>
</header>
