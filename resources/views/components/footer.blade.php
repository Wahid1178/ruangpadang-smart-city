
<footer class="w-full bg-surface-container-low border-t border-surface-container mt-16">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8">

            {{-- Brand --}}
            <div class="lg:col-span-2 flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                    <img alt="Logo RuangPadang" class="h-8 w-auto object-contain"
                         src="https://lh3.googleusercontent.com/aida/AEtjO1UalgpmU81USAAlE-HwkGjhdmBKkHxKkeIYJ6TzYcQVCvcmRFloUteRddHR0jwowUfuaOiP0LMdlFhgGnT87SAswzDF6RFS5SVrCkj7od3LGDAnu0etusGMzwvoLrHa-UWBpJcnC0xvEHDMWhAHoV_xtq5pJ684aA0cIQ1spacZ06WeIRtE_FZ5SP1bcarK84mP9jD6F3Y2UUXLTpSVZMMugsSvvgTK0bQVpXBPX7N--XkorlmzB-ItT1Kk"/>
                    <div class="flex flex-col">
                        <span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">RuangPadang</span>
                        <span class="font-label-caps text-label-caps text-on-surface-variant tracking-wider uppercase">Kota Padang</span>
                    </div>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-sm leading-relaxed">
                    Platform digital resmi Kota Padang yang menghubungkan warga, wisatawan, dan pelaku usaha dengan layanan publik, destinasi, serta kuliner khas Minangkabau.
                </p>
            </div>

            {{-- Jelajahi --}}
            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-md text-title-md text-on-surface font-bold">Jelajahi</h4>
                <div class="flex flex-col gap-space-xs">
                    <a href="{{ route('destinasi.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Destinasi Wisata</a>
                    <a href="{{ route('kuliner.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Kuliner Legendaris</a>
                    <a href="{{ route('event.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Agenda & Festival</a>
                    <a href="{{ route('tentang.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Budaya & Warisan</a>
                </div>
            </div>

            {{-- Layanan Publik --}}
            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-md text-title-md text-on-surface font-bold">Layanan Publik</h4>
                <div class="flex flex-col gap-space-xs">
                    <a href="{{ route('laporan.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Laporan Aspirasi Warga</a>
                    <a href="{{ route('event.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Cek Tiket Event</a>
                    <a href="{{ route('tentang.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Panduan Wisatawan</a>
                    <a href="{{ route('mitra.register') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Portal Mitra Usaha</a>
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

        {{-- Bottom Bar --}}
        <div class="pt-space-lg mt-10 border-t border-surface-container flex flex-col md:flex-row items-center justify-between gap-space-md font-body-sm text-body-sm text-on-surface-variant">
            <p>© {{ date('Y') }} Pemerintah Kota Padang & Komunitas Kreatif RuangPadang. Hak Cipta Dilindungi.</p>
            <div class="flex items-center gap-space-lg">
                <a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>
