<aside class="hidden lg:flex lg:flex-col fixed inset-y-0 left-0 w-64 bg-[#1E2124] text-white z-30">
    <div class="h-16 flex items-center px-6 border-b border-white/10">
        <span class="font-jakarta font-bold text-lg">RuangPadang</span>
        <span class="ml-2 text-[10px] uppercase tracking-wide bg-[#D4A017] text-[#1E2124] px-2 py-0.5 rounded-full">Mitra</span>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
        <a href="{{ route('mitra.profile.edit') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('mitra.profile.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Profil & Operasional
        </a>
        <a href="{{ route('mitra.produk.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('mitra.produk.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Produk & Layanan
        </a>
        <a href="{{ route('mitra.pesanan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('mitra.pesanan.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Pesanan & Reservasi
        </a>
        <a href="{{ route('mitra.event.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('mitra.event.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Event & Tiket
        </a>
        <a href="{{ route('mitra.ulasan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('mitra.ulasan.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Ulasan & Reputasi
        </a>
        <a href="{{ route('mitra.keuangan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('mitra.keuangan.*') ? 'bg-[#8B1E26] text-white' : 'text-white/70 hover:bg-white/5' }}">
            Laporan Keuangan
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
