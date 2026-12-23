{{-- FOOTER - RuangPadang (sesuai desain asli) --}}
<footer class="w-full bg-surface-container-low mt-space-xl">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-space-xl">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-space-lg mb-space-xl">

            {{-- Brand --}}
            <div class="lg:col-span-2 flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                    <img alt="Logo RuangPadang"class="h-10 w-auto object-contain"src="{{ asset('images/logo-ruangpadang.png') }}" />
                    <div class="flex flex-col">
                        <span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold">RuangPadang</span>
                        <span class="font-label-caps text-label-caps text-secondary font-bold">Jelajahi Padang, Temukan Ceritanya</span>
                    </div>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-sm">
                    Pusat portal digital modern Kota Padang untuk penjelajahan pariwisata, kekayaan kuliner Minangkabau, agenda budaya, serta kanal aspirasi layanan warga yang terintegrasi.
                </p>
                <div class="flex items-center gap-space-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px] text-primary">pin_drop</span>
                    <span class="font-body-sm text-body-sm">Jl. Bagindo Aziz Chan No. 1, Aie Pacah, Kota Padang</span>
                </div>
            </div>

            {{-- Eksplorasi --}}
            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-md text-title-md text-on-surface font-bold">Eksplorasi</h4>
                <div class="flex flex-col gap-space-xs">
                    <a href="{{ route('wisata.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Destinasi Wisata</a>
                    <a href="{{ route('kuliner.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Kuliner Minang</a>
                    <a href="{{ route('event.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Agenda & Festival</a>
                    <a href="{{ route('wisata.index', ['kategori' => 'budaya']) }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Budaya & Warisan</a>
                </div>
            </div>

            {{-- Layanan Publik --}}
            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-md text-title-md text-on-surface font-bold">Layanan Publik</h4>
                <div class="flex flex-col gap-space-xs">
                    <a href="{{ route('laporan.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Laporan Aspirasi Warga</a>
                    <a href="{{ route('event.tiket') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Cek Tiket Event</a>
                    <a href="{{ route('panduan') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Panduan Wisatawan</a>
                    <a href="{{ route('peta') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Peta Terpadu</a>
                </div>
            </div>

            {{-- Kontak & Darurat --}}
            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-md text-title-md text-on-surface font-bold">Kontak & Darurat</h4>
                <div class="flex flex-col gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-[18px] text-error">emergency</span>
                        <span class="font-bold text-on-surface">Padang Siaga 112</span>
                    </div>
                    <p>Dinas Pariwisata Kota Padang</p>
                    <p>info@ruangpadang.go.id</p>
                    <div class="flex items-center gap-space-sm pt-space-xs">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant hover:text-primary cursor-pointer">public</span>
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant hover:text-primary cursor-pointer">share</span>
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant hover:text-primary cursor-pointer">chat</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="pt-space-lg flex flex-col md:flex-row items-center justify-between gap-space-md font-body-sm text-body-sm text-on-surface-variant">
            <p>© {{ date('Y') }} Pemerintah Kota Padang & Komunitas Kreatif RuangPadang. Hak Cipta Dilindungi.</p>
            <div class="flex items-center gap-space-lg">
                <a href="{{ route('tentang.index') }}#privasi" class="hover:text-primary transition-colors">Kebijakan Privasi</a>
                <a href="{{ route('tentang.index') }}#ketentuan" class="hover:text-primary transition-colors">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>
