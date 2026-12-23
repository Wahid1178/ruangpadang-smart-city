@extends('layouts.app')

@section('title', 'RuangPadang - Kuliner Padang')

@section('content')
<div class="kuliner-beranda">
    <section class="hero">
        <p class="eyebrow">KULINER KOTA PADANG</p>

        <h1 class="judul-halaman">
            Temukan Makanan Khas Padang dan Rumah Makan Terbaiknya
        </h1>

        <p class="meta">
            Cari usaha kuliner, lihat rating, dan temukan lokasinya.
        </p>

        {{-- Form pencarian --}}
        <form method="GET" action="{{ route('beranda') }}" class="form-cari">
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama usaha atau menu..."
                class="input"
            >

            <select name="kecamatan" class="input">
                <option value="">Semua kecamatan</option>

                @foreach ($daftarKecamatan as $namaKecamatan)
                    <option value="{{ $namaKecamatan }}"
                        @selected($kecamatan === $namaKecamatan)>
                        {{ $namaKecamatan }}
                    </option>
                @endforeach
            </select>

            <select name="rating" class="input">
                <option value="0" @selected($ratingMin == 0)>
                    Semua rating
                </option>
                <option value="4" @selected($ratingMin == 4)>
                    Minimal 4 bintang
                </option>
                <option value="4.5" @selected($ratingMin == 4.5)>
                    Minimal 4.5 bintang
                </option>
            </select>

            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </form>

        <div class="chip-baris">
            @foreach ($chips as $c)
                <a href="{{ route('beranda', ['q' => $c]) }}" class="chip">
                    {{ $c }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="bagian">
        <div class="bagian-judul">
            <div>
                <h2>Peta Kuliner</h2>
                <p class="meta">
                    Temukan lokasi usaha kuliner di Kota Padang.
                </p>
            </div>
        </div>

        @include('partials.peta', [
            'id' => 'peta-beranda',
            'titik' => $titikPeta,
            'tinggi' => 380,
            'zoom' => 13,
        ])
    </section>

    <section class="bagian">
        <div class="bagian-judul">
            <div>
                <h2>
                    @if ($q !== '')
                        Hasil Pencarian
                    @else
                        Rekomendasi Usaha Kuliner
                    @endif
                </h2>

                <p class="meta">
                    @if ($q !== '')
                        Hasil untuk "{{ $q }}"
                    @else
                        Jelajahi pilihan kuliner khas Kota Padang.
                    @endif
                </p>
            </div>

            <span class="meta">{{ $usaha->count() }} usaha</span>
        </div>

        <div class="grid-kartu">
            @forelse ($usaha as $u)
                <a
                    href="{{ route('usaha.detail', $u['id']) }}"
                    class="kartu kartu-gambar kartu-link kartu-modern"
                >
                    <div class="kartu-modern-foto">
                        @include('partials.foto', [
                            'path' => $u['foto'],
                            'alt' => $u['nama'],
                            'label' => 'Foto belum tersedia',
                            'kelas' => 'kartu-foto',
                        ])

                        <span class="label-kategori">
                            {{ $u['kategori'] ?? 'Kuliner' }}
                        </span>
                    </div>

                    <div class="kartu-isi">
                        <h3 class="judul-kartu">
                            {{ $u['nama'] }}
                        </h3>

                        <p class="lokasi-kartu">
                            <span>&#128205;</span>
                            {{ $u['kecamatan'] ?: 'Lokasi belum diketahui' }}
                        </p>

                        <div class="rating-kartu">
                            @if ($u['jumlah_ulasan'] > 0)
                                <span class="bintang">&#9733;</span>

                                <strong>
                                    {{ number_format($u['rating'], 1) }}
                                </strong>

                                <span class="meta">
                                    ({{ $u['jumlah_ulasan'] }} ulasan)
                                </span>
                            @else
                                <span class="meta">Belum ada ulasan</span>
                            @endif
                        </div>

                        <p class="deskripsi-kartu">
                            {{ $u['deskripsi'] ?: 'Informasi usaha kuliner di Kota Padang.' }}
                        </p>

                        <div class="kartu-footer">
                            <span>Lihat Detail Usaha</span>
                            <span>&#8594;</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="kotak-kosong">
                    <h3>Usaha tidak ditemukan</h3>

                    <p>
                        Maaf, belum ada usaha kuliner yang sesuai dengan
                        pencarian "{{ $q }}".
                    </p>

                    <a href="{{ route('beranda') }}" class="btn btn-primary">
                        Lihat Semua Usaha
                    </a>
                </div>
            @endforelse
        </div>
    </section>
</div>

<style>
.kuliner-beranda {
    --maroon: #800000;
    --maroon-tua: #5c0000;
    --maroon-tint: #f7e9e9;
    --maroon-garis: #e3c3c3;
    --putih: #ffffff;
    --teks: #2b2223;
    --teks-muda: #6e6163;
    --garis: #ebe1e1;
    --radius: 16px;
    --radius-kecil: 10px;
    --shadow: 0 1px 2px rgba(92, 0, 0, 0.04), 0 4px 16px rgba(92, 0, 0, 0.06);
    --shadow-hover: 0 14px 30px rgba(92, 0, 0, 0.14);
    max-width: 1200px;
    margin: 0 auto;
    padding: 104px 18px 64px;
    color: var(--teks);
    font-size: 15px;
    line-height: 1.6;
}

.kuliner-beranda .eyebrow {
    text-transform: uppercase;
    letter-spacing: 1.4px;
    font-size: 12px;
    font-weight: 700;
    margin: 0 0 8px;
}

.kuliner-beranda .meta {
    font-size: 13px;
    color: var(--teks-muda);
    margin: 2px 0;
}

/* Hero */
.kuliner-beranda .hero {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at 85% 20%, rgba(255, 255, 255, 0.12), transparent 40%),
        linear-gradient(135deg, var(--maroon-tua) 0%, var(--maroon) 100%);
    color: #fff;
    border-radius: 22px;
    padding: 44px 40px 36px;
    box-shadow: 0 16px 40px rgba(92, 0, 0, 0.28);
}

.kuliner-beranda .hero .eyebrow {
    color: #f3d6d6;
}

.kuliner-beranda .hero .judul-halaman {
    color: #fff;
    font-size: 32px;
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -0.3px;
    margin: 0 0 10px;
}

.kuliner-beranda .hero p {
    color: #f3dede;
    margin: 0;
}

/* Form Pencarian */
.kuliner-beranda .form-cari {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: stretch;
    background: #fff;
    padding: 12px;
    border-radius: 16px;
    margin-top: 26px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
}

.kuliner-beranda .input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #d9c8c8;
    border-radius: var(--radius-kecil);
    font: inherit;
    font-size: 14px;
    background: #fff;
    color: var(--teks);
    transition: border-color 0.15s, box-shadow 0.15s;
}

.kuliner-beranda .input:focus {
    outline: none;
    border-color: var(--maroon);
    box-shadow: 0 0 0 3px var(--maroon-tint);
}

.kuliner-beranda .form-cari > input.input { flex: 2 1 260px; }
.kuliner-beranda .form-cari > select.input { flex: 1 1 170px; }
.kuliner-beranda .form-cari > .btn { flex: 0 0 auto; }

.kuliner-beranda .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 11px 20px;
    border-radius: var(--radius-kecil);
    border: 1px solid transparent;
    font: inherit;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.2;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
}

.kuliner-beranda .btn-primary {
    background: var(--maroon);
    color: #fff;
    box-shadow: 0 4px 12px rgba(128, 0, 0, 0.25);
}

.kuliner-beranda .btn-primary:hover {
    background: var(--maroon-tua);
    color: #fff;
}

/* Chips */
.kuliner-beranda .chip-baris {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 16px;
}

.kuliner-beranda .chip {
    padding: 7px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.6);
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
}

.kuliner-beranda .chip:hover {
    background: #fff;
    color: var(--maroon);
}

/* Bagian & Peta */
.kuliner-beranda .bagian {
    margin-top: 44px;
}

.kuliner-beranda .bagian-judul {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.kuliner-beranda .bagian-judul h2 {
    font-size: 22px;
    font-weight: 700;
    color: var(--maroon-tua);
    margin: 0 0 4px;
}

.kuliner-beranda .peta-kotak {
    width: 100%;
    min-height: 200px;
    border: 1px solid var(--garis);
    border-radius: var(--radius);
    overflow: hidden;
    background: #e8e4df;
    box-shadow: var(--shadow);
    position: relative;
    z-index: 0;
}

/* Grid & Kartu Modern */
.kuliner-beranda .grid-kartu {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 22px;
}

.kuliner-beranda .kartu-modern {
    background: var(--putih);
    border: 1px solid #eee2e2;
    border-radius: 18px;
    overflow: hidden;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    height: 100%;
    text-decoration: none;
    color: inherit;
    box-shadow: var(--shadow);
    transition: transform .25s ease, box-shadow .25s ease;
}

.kuliner-beranda .kartu-modern:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
    color: inherit;
}

.kuliner-beranda .kartu-modern-foto {
    position: relative;
    width: 100%;
    height: 190px;
    overflow: hidden;
    background: #f3e2e2;
}

.kuliner-beranda .kartu-modern-foto .kartu-foto,
.kuliner-beranda .kartu-modern-foto .foto-img,
.kuliner-beranda .kartu-modern-foto .foto-placeholder {
    width: 100%;
    height: 190px;
    object-fit: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f3e2e2, #e6cccc);
    color: var(--maroon-tua);
    font-size: 13px;
    font-weight: 600;
    transition: transform .35s ease;
}

.kuliner-beranda .kartu-modern:hover .kartu-foto {
    transform: scale(1.05);
}

.kuliner-beranda .label-kategori {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 5px 12px;
    background: var(--maroon);
    color: #fff;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.kuliner-beranda .kartu-modern .kartu-isi {
    padding: 18px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.kuliner-beranda .kartu-modern .judul-kartu {
    font-size: 17px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--maroon-tua);
    margin: 0 0 10px;
    min-height: 44px;
}

.kuliner-beranda .lokasi-kartu {
    font-size: 13px;
    color: #75696a;
    margin: 0 0 10px;
}

.kuliner-beranda .rating-kartu {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    margin-bottom: 12px;
}

.kuliner-beranda .bintang {
    color: #e6a000;
    font-size: 18px;
    line-height: 1;
}

.kuliner-beranda .deskripsi-kartu {
    color: #75696a;
    font-size: 13px;
    line-height: 1.6;
    margin: 0 0 14px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 62px;
}

.kuliner-beranda .kartu-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #f0e5e5;
    padding-top: 13px;
    margin-top: auto;
    color: var(--maroon);
    font-size: 13px;
    font-weight: 700;
}

.kuliner-beranda .kotak-kosong {
    grid-column: 1 / -1;
    text-align: center;
    padding: 28px 20px;
    background: #fdfafa;
    border: 1px dashed var(--maroon-garis);
    border-radius: var(--radius);
    color: var(--teks-muda);
}

.kuliner-beranda .kotak-kosong h3 {
    margin: 0 0 8px;
    color: var(--maroon-tua);
}

.kuliner-beranda .kotak-kosong p {
    margin: 0 0 14px;
}

@media (max-width: 1000px) {
    .kuliner-beranda .grid-kartu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .kuliner-beranda {
        padding: 96px 14px 48px;
    }
    .kuliner-beranda .hero {
        padding: 28px 20px;
        border-radius: 18px;
    }
    .kuliner-beranda .hero .judul-halaman {
        font-size: 24px;
    }
    .kuliner-beranda .form-cari {
        flex-direction: column;
    }
    .kuliner-beranda .form-cari > * {
        width: 100% !important;
        flex: none !important;
    }
    .kuliner-beranda .grid-kartu {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
