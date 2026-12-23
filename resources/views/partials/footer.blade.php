<footer class="mt-24 bg-arang text-krem/80">
    <div class="marawa-stripe h-1"></div>
    <div class="mx-auto max-w-7xl px-4 pb-10 pt-14 sm:px-6">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.svg') }}" class="h-9 w-9 bg-transparent" alt="">
                    <span class="font-display text-2xl font-semibold text-krem">Ruang<em class="font-normal text-emas-300">Padang</em></span>
                </a>
                <p class="mt-5 max-w-sm font-display text-xl leading-snug text-krem/90"><em>“Alam takambang jadi guru”</em> — alam yang terbentang menjadi guru.</p>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-krem/60">Panduan Kota Padang yang menghimpun destinasi wisata, kuliner khas Minang, dan agenda budaya — lengkap dengan peta, tiket, serta ulasan pengunjung.</p>
            </div>
            <nav class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3 lg:col-span-7" aria-label="Tautan footer">
                <div>
                    <h2 class="kicker font-sans text-emas-300">Jelajahi</h2>
                    <ul class="mt-4 space-y-2.5">
                        <li><a class="hover:text-krem" href="{{ route('wisata.index') }}">Destinasi wisata</a></li>
                        <li><a class="hover:text-krem" href="{{ route('kuliner.index') }}">Tempat makan</a></li>
                        <li><a class="hover:text-krem" href="{{ route('makanan.index') }}">Katalog makanan khas</a></li>
                        <li><a class="hover:text-krem" href="{{ route('event.index') }}">Agenda budaya</a></li>
                        <li><a class="hover:text-krem" href="{{ route('peta') }}">Peta terpadu</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="kicker font-sans text-emas-300">Tiket</h2>
                    <ul class="mt-4 space-y-2.5">
                        <li><a class="hover:text-krem" href="{{ route('tiket.cek') }}">Cek e-tiket</a></li>
                        @auth<li><a class="hover:text-krem" href="{{ route('tiket.saya') }}">Tiket saya</a></li>@endauth
                        <li><a class="hover:text-krem" href="{{ route('event.index', ['harga' => 'gratis']) }}">Event gratis</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="kicker font-sans text-emas-300">Mitra</h2>
                    <ul class="mt-4 space-y-2.5">
                        <li><a class="hover:text-krem" href="{{ route('register') }}">Daftarkan usaha kuliner</a></li>
                        <li><a class="hover:text-krem" href="{{ route('register') }}">Jadi penyedia event</a></li>
                        <li><a class="hover:text-krem" href="{{ route('login') }}">Masuk dashboard</a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="mt-14 flex flex-col gap-2 border-t border-krem/10 pt-6 text-xs text-krem/45 sm:flex-row sm:justify-between">
            <p>© {{ date('Y') }} RuangPadang · Proyek Inovasi II · D4 Sistem Informasi Kota Cerdas, Universitas Telkom</p>
            <p>Peta © <a href="https://www.openstreetmap.org/copyright" class="underline underline-offset-2 hover:text-krem/80" target="_blank" rel="noopener">OpenStreetMap</a> · Foto bawaan dari Wikimedia Commons (lisensi CC, atribusi di tiap halaman)</p>
        </div>
    </div>
</footer>
