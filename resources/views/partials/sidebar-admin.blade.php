<aside class="hidden lg:flex lg:flex-col fixed inset-y-0 left-0 w-64 bg-[#1E2124] text-white z-30">
    <div class="h-16 flex items-center px-6 border-b border-white/10">
        <span class="font-jakarta font-bold text-lg">RuangPadang</span>
        <span class="ml-2 text-[10px] uppercase tracking-wide bg-[#8B1E26] px-2 py-0.5 rounded-full">Admin</span>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Ringkasan Eksekutif
        </a>
        <a href="{{ route('admin.mitra.verifikasi.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.mitra.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Verifikasi Mitra
        </a>
        <a href="{{ route('admin.destinasi.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.destinasi.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Kurasi Destinasi
        </a>
        <a href="{{ route('admin.opd.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.opd.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Direktori OPD
        </a>
        <a href="{{ route('admin.event.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.event.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Event & E-Tiket
        </a>
        <a href="{{ route('admin.retribusi.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.retribusi.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Monitoring Retribusi
        </a>
        <a href="{{ route('admin.pengaduan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.pengaduan.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            SLA Pengaduan Warga
        </a>
        <a href="{{ route('admin.sistem.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.sistem.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Pengaturan Sistem
        </a>
    </nav>

    <div class="p-4 border-t border-white/10 text-sm">
        <p class="font-semibold">{{ auth()->user()->name }}</p>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="text-white/60 hover:text-white text-xs">Keluar</button>
        </form>
    </div>
</aside>
