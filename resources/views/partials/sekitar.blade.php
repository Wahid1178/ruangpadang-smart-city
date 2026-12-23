{{--
    Blok integrasi antarmodul: rekomendasi Wisata / Kuliner / Event di sekitar suatu lokasi.
    $judul, $radius (km), $kelompok = ['wisata' => Collection, 'kuliner' => Collection, 'event' => Collection]
--}}
@php
    $info = [
        'wisata' => ['Destinasi Wisata Terdekat', 'landscape', route('wisata.index'), 'Belum ada destinasi lain di sekitar lokasi ini.'],
        'kuliner' => ['Kuliner Khas Terdekat', 'restaurant', route('kuliner.index'), 'Belum ada usaha kuliner terverifikasi di sekitar lokasi ini.'],
        'event' => ['Event Mendatang Terdekat', 'confirmation_number', route('event.index'), 'Tidak ada agenda mendatang di sekitar lokasi ini.'],
    ];
    $kelompok = collect($kelompok)->filter(fn ($v) => $v !== null);
@endphp
<section class="w-full py-12 lg:py-16 bg-surface-container-low" id="sekitar">
    <div class="max-w-[1280px] mx-auto px-6 lg:px-margin">
        <div class="flex items-center gap-2 text-primary mb-1">
            <span class="material-symbols-outlined text-[20px]">hub</span>
            <span class="font-label-caps text-label-caps tracking-widest uppercase font-bold">Terhubung antar-modul</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">{{ $judul }}</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Dihitung dari titik koordinat dalam radius {{ $radius }} km (rumus Haversine).</p>

        <div class="mt-10 space-y-12">
            @foreach ($kelompok as $jenis => $list)
                @php [$t, $ikon, $semua, $kosong] = $info[$jenis]; @endphp
                <div>
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <h3 class="flex items-center gap-2 font-headline-sm text-headline-sm font-bold text-on-surface">
                            <span class="material-symbols-outlined text-primary">{{ $ikon }}</span>{{ $t }}
                            <span class="px-2 py-0.5 rounded-full bg-surface-container-lowest text-xs font-bold text-on-surface-variant">{{ $list->count() }}</span>
                        </h3>
                        <a href="{{ $semua }}" class="inline-flex items-center gap-1 text-sm font-bold text-primary hover:underline">
                            Lihat semua <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                    @if ($list->isEmpty())
                        <div class="rounded-2xl bg-surface-container-lowest p-8 text-center text-sm text-on-surface-variant">{{ $kosong }}</div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($list as $k)
                                @include('partials.kartu', ['k' => $k, 'compact' => true])
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
