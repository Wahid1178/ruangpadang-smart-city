<aside class="sidebar-ruangpadang">
    <div class="sidebar-brand">
        <div class="sidebar-logo">RP</div>
        <div>
            <h2>RuangPadang</h2>
            <small>Platform Kuliner Minang</small>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ ucfirst(auth()->user()->role) }}</small>
        </div>
    </div>

    <nav class="sidebar-menu">
        <p class="sidebar-heading">MENU UTAMA</p>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                <span>▦</span> Dashboard Admin
            </a>

            <a href="{{ route('admin.pengguna') }}"
               class="{{ request()->routeIs('admin.pengguna*') ? 'sidebar-active' : '' }}">
                <span>♙</span> Kelola Pengguna
            </a>

            <p class="sidebar-heading">WEBSITE</p>
        @elseif (auth()->user()->role === 'pemilik')
            <a href="{{ route('pemilik.dashboard') }}"
               class="{{ request()->routeIs('pemilik.dashboard') || request()->routeIs('pemilik.usaha.*') || request()->routeIs('pemilik.menu.*') ? 'sidebar-active' : '' }}">
                <span>▦</span> Dashboard Pemilik
            </a>

            <p class="sidebar-heading">WEBSITE</p>
        @else
            <a href="{{ \Illuminate\Support\Facades\Route::has('pengunjung.dashboard') ? route('pengunjung.dashboard') : route('kuliner.index') }}"
               class="{{ request()->routeIs('pengunjung.dashboard') || request()->routeIs('kuliner.index') ? 'sidebar-active' : '' }}">
                <span>▦</span> Dashboard Saya
            </a>

            <p class="sidebar-heading">JELAJAHI</p>
        @endif

        <a href="{{ route('beranda') }}"
           class="{{ request()->routeIs('beranda') ? 'sidebar-active' : '' }}">
            <span>⌂</span> Beranda
        </a>

        <a href="{{ route('peta') }}"
           class="{{ request()->routeIs('peta') ? 'sidebar-active' : '' }}">
            <span>◎</span> Peta Kuliner
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <span>⇥</span> Logout
            </button>
        </form>
    </div>
</aside>
