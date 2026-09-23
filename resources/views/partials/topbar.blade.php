<header class="h-16 flex items-center justify-between px-4 lg:px-8 bg-white/90 backdrop-blur border-b border-[#E2E8F0] sticky top-0 z-20">
    <div class="flex items-center gap-3">
        {{-- tombol buka sidebar mobile, opsional --}}
        <span class="font-jakarta font-semibold text-sm text-[#1E2124]">@yield('title', 'RuangPadang')</span>
    </div>

    <div class="flex items-center gap-4">
        @if (session('success'))
            <span class="text-xs text-[#15803D] bg-[#F0FDF4] border border-[#DCFCE7] px-3 py-1.5 rounded-full">
                {{ session('success') }}
            </span>
        @endif

        <div class="w-9 h-9 rounded-full bg-[#8B1E26] text-white flex items-center justify-center text-sm font-semibold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    </div>
</header>
