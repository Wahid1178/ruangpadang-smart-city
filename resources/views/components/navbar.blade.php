<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-20 max-w-[1280px] mx-auto px-6 lg:px-margin flex items-center justify-between gap-space-md">

        {{-- Logo --}}
        <div class="flex items-center gap-space-lg">
            <a href="{{ route('home') }}" class="flex items-center gap-space-sm focus:outline-none">
                <img alt="Logo RuangPadang" class="h-8 w-auto object-contain"
                     src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/>
                
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden xl:flex items-center gap-space-lg">
                <a href="{{ route('home') }}"
                   class="py-2 transition-colors {{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary' : 'font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface' }}">
                    Beranda
                </a>
                <a href="{{ route('destinasi.index') }}"
                   class="py-2 transition-colors {{ request()->routeIs('destinasi.*') ? 'text-primary font-bold border-b-2 border-primary' : 'font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface' }}">
                    Destinasi Wisata
                </a>
                <a href="{{ route('kuliner.index') }}"
                   class="py-2 transition-colors {{ request()->routeIs('kuliner.*') ? 'text-primary font-bold border-b-2 border-primary' : 'font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface' }}">
                    Kuliner Khas
                </a>
                <a href="{{ route('event.index') }}"
                   class="py-2 transition-colors {{ request()->routeIs('event.*') ? 'text-primary font-bold border-b-2 border-primary' : 'font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface' }}">
                    Event & Budaya
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="py-2 transition-colors {{ request()->routeIs('laporan.*') ? 'text-primary font-bold border-b-2 border-primary' : 'font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface' }}">
                    Laporan Warga
                </a>
                <a href="{{ route('tentang.index') }}"
                   class="py-2 transition-colors {{ request()->routeIs('tentang.*') || request()->routeIs('kontak') ? 'text-primary font-bold border-b-2 border-primary' : 'font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface' }}">
                    Tentang Kami
                </a>
            </nav>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-space-sm">
            <a href="{{ route('mitra.register') }}"
               class="hidden md:inline-flex items-center gap-space-xs bg-secondary text-on-secondary hover:bg-on-secondary-container px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">storefront</span>
                Portal Mitra
            </a>

            <a href="{{ route('login') }}"
               class="inline-flex items-center bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm">
                Masuk / Daftar
            </a>

            {{-- Mobile Menu Button --}}
            <button type="button"
                    class="xl:hidden p-2 rounded-lg hover:bg-surface-container-low transition-colors"
                    onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                <span class="material-symbols-outlined text-[24px]">menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden xl:hidden border-t border-surface-container bg-surface-container-lowest">
        <div class="max-w-[1280px] mx-auto px-6 py-4 flex flex-col gap-1">
            <a href="{{ route('home') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Beranda
            </a>
            <a href="{{ route('destinasi.index') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('destinasi.*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Destinasi Wisata
            </a>
            <a href="{{ route('kuliner.index') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('kuliner.*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Kuliner Khas
            </a>
            <a href="{{ route('event.index') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('event.*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Event & Budaya
            </a>
            <a href="{{ route('event.kalender') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('event.kalender') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Kalender Event
            </a>
            <a href="{{ route('laporan.index') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('laporan.*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Laporan Warga
            </a>
            <a href="{{ route('laporan.lacak') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('laporan.lacak') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Lacak Aduan
            </a>
            <a href="{{ route('tentang.index') }}"
               class="py-2.5 font-label-lg text-label-lg {{ request()->routeIs('tentang.*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Tentang Kami
            </a>
            <a href="{{ route('mitra.register') }}"
               class="py-2.5 font-label-lg text-label-lg text-secondary font-bold">
                Portal Mitra
            </a>
            <a href="{{ route('login') }}"
               class="py-2.5 font-label-lg text-label-lg text-primary font-bold">
                Masuk / Daftar
            </a>
            <a href="{{ route('profil.index') }}"
               class="py-2.5 font-label-lg text-label-lg text-on-surface-variant">
                Profil Saya
            </a>
        </div>
    </div>
</header>
