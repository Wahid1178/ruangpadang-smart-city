{{-- HEADER / NAVBAR - RuangPadang --}}
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-20 max-w-[1280px] mx-auto px-6 lg:px-margin flex items-center justify-between gap-space-md">

        {{-- Kiri: Logo + Nav Links --}}
        <div class="flex items-center gap-space-lg">
            <a class="flex items-center gap-space-sm focus:outline-none shrink-0" href="{{ route('home') }}">
                <img alt="Logo RuangPadang"
                     class="h-10 w-auto object-contain"
                     src="{{ asset('images/logo-ruangpadang.png') }}" />
            </a>

            <nav class="hidden xl:flex items-center gap-space-lg">
                <a href="{{ route('home') }}"
                   class="py-2 whitespace-nowrap transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Beranda
                </a>
                <a href="{{ route('wisata.index') }}"
                   class="py-2 whitespace-nowrap transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('wisata.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Wisata
                </a>
                <a href="{{ route('kuliner.index') }}"
                   class="py-2 whitespace-nowrap transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('kuliner.*') || request()->routeIs('usaha.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Kuliner Khas
                </a>
                <a href="{{ route('event.index') }}"
                   class="py-2 whitespace-nowrap transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('event.*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Event &amp; Budaya
                </a>
                <a href="{{ route('peta') }}"
                   class="py-2 whitespace-nowrap transition-colors font-label-lg text-label-lg
                   {{ request()->routeIs('peta') ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Peta
                </a>
            </nav>
        </div>

        {{-- Kanan: Aksi, Laporan & Auth --}}
        <div class="flex items-center gap-space-sm">
            {{-- Search --}}
            <button aria-label="Pencarian"
                    type="button"
                    class="p-2 text-on-surface-variant hover:text-on-surface rounded-lg hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined">search</span>
            </button>

            {{-- Bahasa --}}
            <div class="hidden sm:flex items-center px-space-xs py-1 rounded bg-surface-container font-label-caps text-label-caps text-on-surface-variant">
                ID
            </div>

            {{-- Buat Laporan --}}
            <a href="{{ route('laporan.index') }}"
               class="hidden md:inline-flex items-center gap-space-xs whitespace-nowrap bg-secondary text-on-secondary hover:bg-on-secondary-container px-4 py-2 rounded-lg font-label-lg text-label-lg transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">campaign</span>
                <span>Buat Laporan</span>
            </a>

            {{-- Auth Buttons --}}
            @auth
                @php
                    $role = Auth::user()->role ?? null;
                    $dashboardRoute = match ($role) {
                        'admin'     => Route::has('admin.dashboard') ? route('admin.dashboard') : route('dashboard'),
                        'pemilik'   => Route::has('pemilik.dashboard') ? route('pemilik.dashboard') : route('dashboard'),
                        'mitra'     => Route::has('mitra.dashboard') ? route('mitra.dashboard') : route('dashboard'),
                        'pengelola' => Route::has('pengelola.dashboard') ? route('pengelola.dashboard') : route('dashboard'),
                        default     => route('dashboard'),
                    };
                @endphp

                <div class="relative hidden sm:block">
                    <button id="user-menu-toggle"
                            type="button"
                            aria-expanded="false"
                            class="inline-flex items-center gap-1.5 whitespace-nowrap bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm">
                        <span>{{ Auth::user()->name ?? 'Dashboard' }}</span>
                        <span class="material-symbols-outlined text-[18px]">expand_more</span>
                    </button>

                    <div id="user-menu-dropdown"
                         class="hidden absolute right-0 mt-2 w-56 rounded-xl bg-surface-container-lowest shadow-lg border border-surface-container py-2 z-50">
                        <a href="{{ $dashboardRoute }}"
                           class="flex items-center gap-2 px-4 py-2 text-label-lg text-on-surface hover:bg-surface-container">
                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                            <span>Dashboard</span>
                        </a>

                        @if ($role === 'pemilik')
                            @if (Route::has('pemilik.dashboard'))
                                <a href="{{ route('pemilik.dashboard') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-label-lg text-on-surface hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                                    <span>Dashboard Pemilik</span>
                                </a>
                            @endif
                        @elseif ($role === 'pengelola')
                            @if (Route::has('pengelola.dashboard'))
                                <a href="{{ route('pengelola.dashboard') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-label-lg text-on-surface hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                                    <span>Dashboard Pengelola</span>
                                </a>
                            @endif
                        @elseif ($role === 'admin')
                            @if (Route::has('admin.menu.persetujuan'))
                                <a href="{{ route('admin.menu.persetujuan') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-label-lg text-on-surface hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[18px]">fact_check</span>
                                    <span>Persetujuan Menu</span>
                                </a>
                            @endif
                            @if (Route::has('admin.pengguna'))
                                <a href="{{ route('admin.pengguna') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-label-lg text-on-surface hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[18px]">group</span>
                                    <span>Kelola Pengguna</span>
                                </a>
                            @endif
                        @endif

                        <div class="my-1 border-t border-surface-container"></div>

                        <a href="{{ route('profil.index') }}"
                           class="flex items-center gap-2 px-4 py-2 text-label-lg text-on-surface hover:bg-surface-container">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                            <span>Profil Saya</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2 text-left text-label-lg text-error hover:bg-error-container/50">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>

                <a href="{{ $dashboardRoute }}"
                   title="Dashboard Saya"
                   class="w-9 h-9 rounded-full bg-primary hover:opacity-90 flex items-center justify-center transition-opacity shrink-0">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex items-center whitespace-nowrap bg-primary-container text-on-primary hover:bg-primary px-4 py-2 rounded-lg font-label-lg text-label-lg transition-colors shadow-sm">
                    Masuk / Daftar
                </a>
            @endauth

            {{-- Tombol Menu Mobile --}}
            <button id="mobile-menu-toggle"
                    type="button"
                    aria-label="Buka Menu"
                    aria-expanded="false"
                    class="xl:hidden p-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>

    {{-- Dropdown Menu Mobile / Tablet --}}
    <div id="mobile-menu" class="hidden xl:hidden border-t border-surface-container bg-surface-container-lowest/95 backdrop-blur-md px-6 py-4 space-y-2">
        <nav class="flex flex-col space-y-1">
            <a href="{{ route('home') }}"
               class="px-3 py-2 rounded-lg font-label-lg text-label-lg {{ request()->routeIs('home') ? 'bg-surface-container text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                Beranda
            </a>
            <a href="{{ route('wisata.index') }}"
               class="px-3 py-2 rounded-lg font-label-lg text-label-lg {{ request()->routeIs('wisata.*') ? 'bg-surface-container text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                Wisata
            </a>
            <a href="{{ route('kuliner.index') }}"
               class="px-3 py-2 rounded-lg font-label-lg text-label-lg {{ request()->routeIs('kuliner.*') || request()->routeIs('usaha.*') ? 'bg-surface-container text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                Kuliner Khas
            </a>
            <a href="{{ route('event.index') }}"
               class="px-3 py-2 rounded-lg font-label-lg text-label-lg {{ request()->routeIs('event.*') ? 'bg-surface-container text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                Event &amp; Budaya
            </a>
        </nav>

        <div class="pt-3 border-t border-surface-container flex flex-col gap-2">
            <a href="{{ route('laporan.index') }}"
               class="md:hidden inline-flex items-center justify-center gap-space-xs bg-secondary text-on-secondary px-4 py-2.5 rounded-lg font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">campaign</span>
                <span>Buat Laporan</span>
            </a>

            @auth
                <a href="{{ $dashboardRoute }}"
                   class="inline-flex items-center justify-center bg-primary-container text-on-primary px-4 py-2.5 rounded-lg font-label-lg text-label-lg">
                    Dashboard ({{ Auth::user()->name }})
                </a>

                @if ($role === 'pemilik')
                    @if (Route::has('pemilik.dashboard'))
                        <a href="{{ route('pemilik.dashboard') }}"
                           class="px-3 py-2 rounded-lg font-label-lg text-label-lg text-on-surface hover:bg-surface-container">
                            Dashboard Pemilik
                        </a>
                    @endif
                @elseif ($role === 'pengelola')
                    @if (Route::has('pengelola.dashboard'))
                        <a href="{{ route('pengelola.dashboard') }}"
                           class="px-3 py-2 rounded-lg font-label-lg text-label-lg text-on-surface hover:bg-surface-container">
                            Dashboard Pengelola
                        </a>
                    @endif
                @elseif ($role === 'admin')
                    @if (Route::has('admin.menu.persetujuan'))
                        <a href="{{ route('admin.menu.persetujuan') }}"
                           class="px-3 py-2 rounded-lg font-label-lg text-label-lg text-on-surface hover:bg-surface-container">
                            Persetujuan Menu
                        </a>
                    @endif
                    @if (Route::has('admin.pengguna'))
                        <a href="{{ route('admin.pengguna') }}"
                           class="px-3 py-2 rounded-lg font-label-lg text-label-lg text-on-surface hover:bg-surface-container">
                            Kelola Pengguna
                        </a>
                    @endif
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg bg-surface-container text-error font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="sm:hidden inline-flex items-center justify-center bg-primary-container text-on-primary px-4 py-2.5 rounded-lg font-label-lg text-label-lg">
                    Masuk / Daftar
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const userToggle = document.getElementById('user-menu-toggle');
        const userDropdown = document.getElementById('user-menu-dropdown');

        if (toggleBtn && mobileMenu) {
            toggleBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                toggleBtn.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        if (userToggle && userDropdown) {
            userToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = userDropdown.classList.toggle('hidden');
                userToggle.setAttribute('aria-expanded', String(!isHidden));
            });

            document.addEventListener('click', (e) => {
                if (!userDropdown.contains(e.target) && !userToggle.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                    userToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>
