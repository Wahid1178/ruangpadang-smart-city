{{-- Topbar dashboard bersama (semua peran). Setiap tombol mengarah ke halaman yang benar-benar ada. --}}
@php
    $u = auth()->user();
    $role = $u->role ?? '';
    $aksi = match ($role) {
        'admin' => [['Tambah Destinasi', 'add_location_alt', 'admin.destinasi.create'], ['Buat Event', 'add_circle', 'admin.event.create']],
        'mitra' => [['Buat Event', 'add_circle', 'mitra.event.create']],
        'pengelola' => [['Ajukan Destinasi', 'add_location_alt', 'pengelola.destinasi.create']],
        'pemilik' => [['Daftarkan Usaha', 'add_business', 'pemilik.usaha.create']],
        default => [],
    };
    $dash = ['admin' => 'admin.dashboard', 'mitra' => 'mitra.dashboard', 'pengelola' => 'pengelola.dashboard', 'pemilik' => 'pemilik.dashboard'][$role] ?? 'home';
@endphp
<header class="h-16 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-16 w-full px-6 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="font-label-caps text-[10px] uppercase tracking-widest text-on-surface-variant">Dashboard</p>
            <h1 class="font-title-md text-title-md font-bold text-on-surface truncate">@yield('title', 'RuangPadang')</h1>
        </div>
        <div class="flex items-center gap-2">
            @foreach ($aksi as [$label, $icon, $route])
                @if (Route::has($route))
                    <a href="{{ route($route) }}" class="btn-primary btn-sm hidden sm:inline-flex">
                        <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>{{ $label }}
                    </a>
                @endif
            @endforeach
            <a href="{{ route($dash) }}" class="flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-surface-container" title="Dashboard">
                <span class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary font-bold">{{ strtoupper(mb_substr($u->name ?? 'U', 0, 1)) }}</span>
                <span class="hidden md:block text-left leading-tight">
                    <span class="block font-label-md text-label-md text-on-surface">{{ \Illuminate\Support\Str::limit($u->name, 22) }}</span>
                    <span class="block text-[10px] uppercase text-on-surface-variant">{{ $role }}</span>
                </span>
            </a>
        </div>
    </div>
</header>
