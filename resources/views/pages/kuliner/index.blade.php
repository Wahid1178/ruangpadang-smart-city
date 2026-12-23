@extends('layouts.app')

@section('title', 'Kuliner Khas Minang')

@section('content')

<!-- Top Breadcrumb & Hero Masthead -->
<section class="w-full bg-surface-container-low/60 pb-space-xl">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin pt-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-6">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[16px]">home</span>
                <span>Beranda</span>
            </a>
            <span class="text-outline">/</span>
            <span class="text-primary font-bold">Kuliner Khas Minangkabau</span>
        </nav>

        <!-- Editorial Intro Header -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-end">
            <div class="lg:col-span-8 flex flex-col gap-space-sm">
                <div class="inline-flex items-center gap-space-xs px-3 py-1.5 rounded-full bg-secondary-fixed text-on-secondary-fixed text-label-caps font-label-caps w-fit tracking-wider uppercase shadow-sm">
                    <span class="material-symbols-outlined text-[16px] text-secondary">workspace_premium</span>
                    <span>Pusaka Gastronomi Nusantara &amp; Warisan Budaya Dunia UNESCO</span>
                </div>
                <h1 class="font-display-hero text-headline-xl lg:text-display-hero text-primary tracking-tight font-extrabold leading-tight">
                    Jelajahi Cita Rasa Otentik &amp; Rumah Makan Legendaris Ranah Minang
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed mt-1">
                    Dari rendang kayu bakar yang kaya rempah, gulai kepala kakap pesisir, teh talua berenergi, hingga kelembutan es durian legendaris di Kota Tua. Temukan direktori tempat makan terverifikasi dengan cita rasa asli warisan leluhur Minangkabau.
                </p>
            </div>

            <!-- Stats -->
            <div class="lg:col-span-4 flex flex-col gap-3">
                <div class="bg-surface-container-lowest p-5 rounded-xl shadow-md flex flex-col gap-3">
                    <div class="flex items-center justify-between pb-2">
                        <span class="font-label-caps text-label-caps uppercase text-secondary font-bold tracking-wider">Verifikasi Gastronomi Resmi</span>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span> Live Data
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-surface-container-low rounded-lg">
                            <div class="font-headline-sm text-headline-sm text-primary font-bold">{{ $totalKuliner ?? 0 }}+</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Kuliner Terdaftar</div>
                        </div>
                        <div class="p-3 bg-surface-container-low rounded-lg">
                            <div class="font-headline-sm text-headline-sm text-secondary font-bold">{{ $stats['legenda'] ?? 0 }}+</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Legenda &gt;30 Thn</div>
                        </div>
                        <div class="p-3 bg-surface-container-low rounded-lg">
                            <div class="font-headline-sm text-headline-sm text-primary font-bold">100%</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Halal Terverifikasi</div>
                        </div>
                        <div class="p-3 bg-surface-container-low rounded-lg">
                            <div class="font-headline-sm text-headline-sm text-secondary font-bold">{{ $stats['sentra'] ?? 0 }}</div>
                            <div class="font-body-sm text-body-sm text-on-surface-variant leading-tight">Sentra Kuliner Malam</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Search -->
<section class="w-full -mt-7 relative z-20">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="bg-surface-container-lowest rounded-xl shadow-xl p-5 md:p-6 flex flex-col gap-space-md">
            <!-- Search -->
            <form method="GET" action="{{ route('kuliner.index') }}" class="flex flex-col md:flex-row items-center gap-3">
                <div class="relative flex-1 w-full">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px]">search</span>
                    <input class="w-full h-12 pl-12 pr-4 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-all"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari rendang, gulai tunjang, sate padang, katupek pitalah, es durian, ayam pop..."
                           type="text"/>
                </div>
                <button class="w-full md:w-auto h-12 px-7 bg-primary-container text-on-primary hover:bg-primary rounded-lg font-label-lg text-label-lg transition-all shadow-md flex items-center justify-center gap-2" type="submit">
                    <span class="material-symbols-outlined text-[20px]">manage_search</span>
                    <span>Cari Kuliner</span>
                </button>
            </form>

            <!-- Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                <a href="{{ route('kuliner.index') }}"
                   class="whitespace-nowrap px-4 py-2 rounded-full {{ !request('kategori') ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }} font-label-md text-label-md flex items-center gap-1.5 transition-colors">
                    <span>Semua Ragam</span>
                    <span class="{{ !request('kategori') ? 'bg-secondary text-on-secondary' : 'text-on-surface-variant' }} px-2 py-0.5 rounded-full text-[11px] font-bold">{{ $totalKuliner ?? 0 }}</span>
                </a>
                @foreach($kategoriList ?? [] as $kat)
                <a href="{{ route('kuliner.index', ['kategori' => $kat]) }}"
                   class="whitespace-nowrap px-4 py-2 rounded-full {{ request('kategori') === $kat ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }} font-label-md text-label-md transition-colors flex items-center gap-1.5">
                    <span>{{ $kat }}</span>
                </a>
                @endforeach
            </div>

            <!-- Advanced Filters -->
            <form method="GET" action="{{ route('kuliner.index') }}" class="grid grid-cols-2 md:grid-cols-5 gap-3 pt-2">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif

                <div class="flex flex-col gap-1 col-span-2 sm:col-span-1">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Kawasan / Sentra</label>
                    <select name="kawasan" onchange="this.form.submit()" class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
                        <option value="">Semua Kawasan</option>
                        @foreach($kawasanList ?? [] as $kawasan)
                            <option value="{{ $kawasan }}" {{ request('kawasan') == $kawasan ? 'selected' : '' }}>{{ $kawasan }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Rentang Harga</label>
                    <select name="harga" onchange="this.form.submit()" class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
                        <option value="">Semua Harga</option>
                        <option value="budget" {{ request('harga') == 'budget' ? 'selected' : '' }}>Hemat (&lt; Rp 30rb)</option>
                        <option value="mid" {{ request('harga') == 'mid' ? 'selected' : '' }}>Menengah (Rp 30 - 70rb)</option>
                        <option value="lux" {{ request('harga') == 'lux' ? 'selected' : '' }}>Eksklusif (&gt; Rp 70rb)</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Ciri Khas</label>
                    <select name="ciri" onchange="this.form.submit()" class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
                        <option value="">Semua Ciri Khas</option>
                        <option value="legend" {{ request('ciri') == 'legend' ? 'selected' : '' }}>Legendaris &gt;40 Tahun</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Status Jam Buka</label>
                    <select name="status_buka" onchange="this.form.submit()" class="h-10 px-3 rounded-lg bg-surface text-on-surface font-body-sm text-body-sm focus:outline-none">
                        <option value="">Semua Jam</option>
                        <option value="24h" {{ request('status_buka') == '24h' ? 'selected' : '' }}>Buka 24 Jam</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Urutkan</label>
                    <select name="sort" onchange="this.form.submit()" class="h-10 px-3 rounded-lg bg-surface font-body-sm text-body-sm focus:outline-none font-semibold text-primary">
                        <option value="populer" {{ request('sort', 'populer') == 'populer' ? 'selected' : '' }}>Rekomendasi Warga</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    </select>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Katalog Tempat Makan -->
<section class="w-full py-10">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 gap-3">
            <div>
                <span class="font-label-caps text-label-caps text-primary font-bold uppercase tracking-wider">Direktori Resmi RuangPadang</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Rekomendasi Rumah Makan Legendaris Kota Padang</h2>
            </div>
            <div class="flex items-center gap-2">
                <span class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan <strong class="text-on-surface">{{ $kuliners->count() ?? 0 }}</strong> dari {{ $totalKuliner ?? 0 }} Tempat Makan
                </span>
            </div>
        </div>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($kuliners ?? [] as $kuliner)
            @php
                // Gambar
                $gambar = $kuliner->logo_path
                    ? asset('storage/' . $kuliner->logo_path)
                    : ($kuliner->photo_path
                        ? asset('storage/' . $kuliner->photo_path)
                        : asset('images/placeholder-kuliner.jpg'));

                // Slug fallback (penting!)
                $slug = $kuliner->slug
                    ?? \Illuminate\Support\Str::slug($kuliner->business_name)
                    ?? $kuliner->id;
            @endphp

            <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex flex-col group">
                <div class="relative w-full h-56 overflow-hidden">
                    <img alt="{{ $kuliner->business_name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         src="{{ $gambar }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                        @if($kuliner->is_halal_certified ?? false)
                        <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-800 font-label-caps text-label-caps font-bold shadow-sm">
                            ✓ Halal
                        </span>
                        @endif
                    </div>

                    <button aria-label="Simpan ke Favorit"
                            class="absolute top-3 right-3 w-8 h-8 rounded-full bg-surface-container-lowest/90 backdrop-blur-md flex items-center justify-center text-on-surface hover:text-primary transition-colors"
                            type="button">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>

                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-on-primary">
                        <span class="inline-flex items-center gap-1 font-label-caps text-label-caps bg-emerald-700/90 px-2 py-0.5 rounded text-white font-semibold">
                            @if($kuliner->jam_buka && $kuliner->jam_tutup)
                                {{ $kuliner->jam_buka }} - {{ $kuliner->jam_tutup }}
                            @else
                                Buka
                            @endif
                        </span>
                        <span class="font-label-md text-label-md font-bold bg-black/40 backdrop-blur-sm px-2 py-0.5 rounded">
                            {{ $kuliner->rentang_harga ?? '-' }}
                        </span>
                    </div>
                </div>

                <div class="p-5 flex flex-col flex-1 gap-space-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[12px] font-bold text-secondary tracking-wide uppercase">
                                {{ $kuliner->kecamatan ?? 'Kuliner' }}
                            </span>
                            <h3 class="font-title-md text-[18px] text-on-surface font-bold group-hover:text-primary transition-colors">
                                {{ $kuliner->business_name }}
                            </h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                {{ $kuliner->owner_name ?? '' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-[13px]">
                        <span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
                        <span class="truncate">
                            {{ $kuliner->alamat ?? $kuliner->kecamatan ?? '-' }}
                        </span>
                    </div>

                    <div class="mt-auto pt-4 grid grid-cols-2 gap-2">
    <a href="{{ route('kuliner.show', $kuliner->id) }}"
       class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1">
        <span class="material-symbols-outlined text-[16px]">menu_book</span>
        <span>Lihat Menu</span>
    </a>
    <a href="{{ route('kuliner.show', $kuliner->id) }}"
       class="h-10 px-3 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center justify-center gap-1">
        <span class="material-symbols-outlined text-[16px]">directions</span>
        <span>Peta Rute</span>
    </a>
</div>
             </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl mb-4 block">restaurant</span>
                <p class="font-headline-sm text-headline-sm font-bold text-on-surface mb-2">Belum ada data kuliner</p>
                <p class="font-body-md">Data rumah makan / kuliner belum tersedia atau tidak sesuai filter yang dipilih.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(isset($kuliners) && method_exists($kuliners, 'hasPages') && $kuliners->hasPages())
        <div class="flex justify-center pt-10">
            {{ $kuliners->withQueryString()->links() }}
        </div>
        @endif
    </div>
</section>

<!-- Banner Promosi -->
<section class="w-full pb-space-xl">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="bg-surface-container-low rounded-2xl p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 shadow-sm">
                    <span class="material-symbols-outlined text-[36px]">store</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pemilik Usaha Kuliner di Kota Padang?</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
                        Daftarkan warung, kedai, atau restoran Anda ke direktori resmi <strong>RuangPadang Kuliner</strong>. Dapatkan kurasi sertifikasi rasa dan fasilitasi promosi wisata gratis dari Pemerintah Kota.
                    </p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center gap-3 shrink-0 w-full md:w-auto">
                <a class="w-full sm:w-auto px-6 py-3 bg-secondary text-on-secondary hover:bg-on-secondary-container rounded-lg font-label-lg text-label-lg transition-all text-center shadow-sm flex items-center justify-center gap-2" href="#">
                    <span class="material-symbols-outlined text-[18px]">add_business</span>
                    <span>Daftarkan Usaha Kuliner</span>
                </a>
                <a class="w-full sm:w-auto px-5 py-3 bg-surface-container-lowest text-primary hover:bg-surface-container rounded-lg font-label-lg text-label-lg transition-all text-center" href="#">
                    Panduan Kurasi
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
