<aside class="w-full min-h-full bg-surface-container-lowest flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="flex flex-col">
        {{-- Brand --}}
        <div class="px-space-lg pt-space-lg pb-space-md flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <img
                    alt="RuangPadang"
                    class="h-8 w-auto max-w-[125px] object-contain shrink-0"
                    src="{{ asset('images/logo-ruangpadang.png') }}"
                />
                <div class="flex flex-col min-w-0">
                    <span class="font-label-caps text-[10px] text-on-surface-variant tracking-wider uppercase leading-tight">
                        DISKOMINFO
                    </span>
                    <span class="font-label-caps text-[10px] text-primary font-bold tracking-wider uppercase leading-tight">
                        SUPER ADMIN
                    </span>
                </div>
            </div>
            <span class="shrink-0 px-1.5 py-0.5 rounded bg-primary-container text-on-primary font-label-caps text-[10px] tracking-wider uppercase">
                V2.4
            </span>
        </div>

        {{-- Wilayah --}}
        <div class="px-space-md py-space-xs">
            <div class="px-space-sm py-1.5 bg-surface-container-low rounded-lg flex items-center justify-between">
                <span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Wilayah Operasional</span>
                <span class="font-label-caps text-label-caps text-secondary font-semibold">Kota Padang</span>
            </div>
        </div>

        {{-- Navigasi --}}
        <nav class="flex flex-col gap-1 px-space-md py-space-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="group flex items-center justify-between px-space-md py-2.5 transition-all rounded-lg
                      {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span class="font-label-lg text-label-lg">Ringkasan Kota</span>
                </div>
                <span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span>
            </a>

            <a href="{{ route('admin.pengaduan.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.pengaduan.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">campaign</span>
                    <span class="font-label-lg text-label-lg">Pengaduan SP4N</span>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-caps text-label-caps">5 Baru</span>
            </a>

            <a href="{{ route('admin.wisata.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.wisata.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">travel_explore</span>
                    <span class="font-label-lg text-label-lg">Kurasi Destinasi</span>
                </div>
                <span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span>
            </a>

            <a href="{{ route('admin.event.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.event.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                    <span class="font-label-lg text-label-lg">Event &amp; E-Tiket</span>
                </div>
                <span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span>
            </a>

            <a href="{{ route('admin.mitra.verifikasi.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.mitra.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">storefront</span>
                    <span class="font-label-lg text-label-lg">UMKM &amp; Kuliner</span>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-caps text-label-caps font-bold">3 Pending</span>
            </a>

            <a href="{{ route('admin.opd.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.opd.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">account_balance</span>
                    <span class="font-label-lg text-label-lg">Direktori OPD</span>
                </div>
                <span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span>
            </a>

            <a href="{{ route('admin.retribusi.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.retribusi.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                    <span class="font-label-lg text-label-lg">Monitoring Retribusi</span>
                </div>
                <span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span>
            </a>

            <a href="{{ route('admin.sistem.index') }}"
               class="group flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all
                      {{ request()->routeIs('admin.sistem.*') ? 'bg-primary-container text-on-primary font-title-md shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                    <span class="font-label-lg text-label-lg">Pengaturan &amp; Audit</span>
                </div>
                <span class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100 transition-opacity">chevron_right</span>
            </a>
        </nav>
    </div>

    {{-- Status Smart City --}}
    <div class="p-space-md">
        <div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-space-xs">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary"></span>
                    </span>
                    <span class="font-title-md text-title-md text-on-surface font-semibold">Smart City 112</span>
                </div>
                <span class="font-label-caps text-label-caps px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-bold">Normal</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Uptime Node: <span class="font-semibold text-on-surface">99.98%</span>
            </p>
            <div class="flex items-center gap-space-xs mt-1 text-on-surface-variant">
                <span class="material-symbols-outlined text-[14px]">router</span>
                <span class="font-label-caps text-[10px] uppercase tracking-wide">Fiber Optik Command Center</span>
            </div>
        </div>
    </div>
</aside>
