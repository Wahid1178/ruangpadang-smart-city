@extends('layouts.app')

@section('title', $usaha['nama'] . ' - RuangPadang')

@push('styles')
<style>
.kuliner-halaman {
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
    max-width: 1200px;
    margin: 0 auto;
    padding: 28px 18px 64px;
    color: var(--teks);
    font-size: 15px;
    line-height: 1.6;
}

.kuliner-halaman .breadcrumb {
    font-size: 13px;
    color: var(--teks-muda);
    margin-bottom: 18px;
}

.kuliner-halaman .breadcrumb a {
    color: var(--maroon);
    font-weight: 600;
    text-decoration: none;
}

.kuliner-halaman .breadcrumb a:hover {
    color: var(--maroon-tua);
    text-decoration: underline;
}

.kuliner-halaman .notifikasi {
    padding: 12px 16px;
    border-radius: var(--radius-kecil);
    background: var(--maroon-tint);
    color: var(--maroon-tua);
    border-left: 4px solid var(--maroon);
    margin-bottom: 20px;
    font-size: 14px;
}

.kuliner-halaman .detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
    gap: 24px;
    align-items: start;
}

.kuliner-halaman .detail-kanan {
    position: sticky;
    top: 96px;
}

.kuliner-halaman .kartu {
    background: var(--putih);
    border: 1px solid var(--garis);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 22px;
    margin-bottom: 20px;
}

.kuliner-halaman .detail-kiri .kartu:last-child,
.kuliner-halaman .detail-kanan .kartu:last-child {
    margin-bottom: 0;
}

.kuliner-halaman .kartu h2 {
    font-size: 18px;
    font-weight: 700;
    color: var(--maroon-tua);
    margin: 0 0 14px;
}

.kuliner-halaman .foto-besar,
.kuliner-halaman .foto-besar.foto-img,
.kuliner-halaman .foto-besar.foto-placeholder {
    height: 340px;
    width: 100%;
    border-radius: var(--radius);
    object-fit: cover;
    background: linear-gradient(135deg, #f3e2e2, #e6cccc);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--maroon-tua);
    font-weight: 600;
    margin-bottom: 20px;
}

.kuliner-halaman .judul-usaha {
    font-size: 28px;
    font-weight: 800;
    line-height: 1.25;
    color: var(--maroon-tua);
    margin: 0 0 10px;
    letter-spacing: -0.3px;
}

.kuliner-halaman .info-baris {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 10px 0 14px;
    align-items: center;
}

.kuliner-halaman .badge {
    display: inline-block;
    background: var(--maroon-tint);
    color: var(--maroon);
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.3;
    white-space: nowrap;
}

.kuliner-halaman .pill {
    display: inline-block;
    border: 1px solid var(--maroon-garis);
    color: var(--teks-muda);
    background: #fff;
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 13px;
}

.kuliner-halaman p {
    margin: 0 0 10px;
}

.kuliner-halaman .meta {
    font-size: 13px;
    color: var(--teks-muda);
    margin: 2px 0;
}

.kuliner-halaman .peta-kotak {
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

.kuliner-halaman .daftar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.kuliner-halaman .daftar-menu li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--garis);
}

.kuliner-halaman .daftar-menu li:last-child {
    border-bottom: none;
}

.kuliner-halaman .harga {
    font-weight: 700;
    color: var(--maroon-tua);
    white-space: nowrap;
}

.kuliner-halaman .promo {
    border-left: 4px solid #c77700;
    background: #fff7ea;
    padding: 12px 14px;
    border-radius: var(--radius-kecil);
    margin-bottom: 10px;
}

.kuliner-halaman .promo-tombol {
    width: 100%;
    background: none;
    border: none;
    padding: 0;
    text-align: left;
    cursor: pointer;
    font: inherit;
    color: inherit;
}

.kuliner-halaman .promo strong {
    display: block;
    color: var(--teks);
}

.kuliner-halaman .promo p {
    margin: 4px 0 0;
}

.kuliner-halaman .kode-promo-panel {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px dashed #e2b872;
}

.kuliner-halaman .kode-promo-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    background: #ffffff;
    border: 1px solid #e2b872;
    border-radius: 8px;
    padding: 8px 10px;
    margin-bottom: 8px;
}

.kuliner-halaman .kode-promo-teks {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 13px;
    font-weight: 800;
    color: var(--maroon-tua);
    letter-spacing: 0.4px;
}

.kuliner-halaman .btn-salin-kode {
    background: var(--maroon);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
}

.kuliner-halaman .btn-salin-kode:hover {
    background: var(--maroon-tua);
}

.kuliner-halaman .promo-aksi-link {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 12px;
    font-weight: 700;
}

.kuliner-halaman .promo-aksi-link a {
    color: var(--maroon);
    text-decoration: underline;
}

.kuliner-halaman .promo-aksi-link a:hover {
    color: var(--maroon-tua);
}

.kuliner-halaman .btn {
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

.kuliner-halaman .btn-primary {
    background: var(--maroon);
    color: #fff;
    box-shadow: 0 4px 12px rgba(128, 0, 0, 0.25);
}

.kuliner-halaman .btn-primary:hover {
    background: var(--maroon-tua);
    color: #fff;
}

.kuliner-halaman .btn-block {
    display: flex;
    width: 100%;
    margin-top: 14px;
}

.kuliner-halaman .daftar-ulasan {
    margin-top: 20px;
}

.kuliner-halaman .item-ulasan {
    padding: 16px 0;
    border-bottom: 1px solid #e5e5e5;
}

.kuliner-halaman .item-ulasan:last-child {
    border-bottom: none;
}

.kuliner-halaman .ulasan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.kuliner-halaman .rating-ulasan {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 8px 0;
    color: #e6a000;
    font-size: 16px;
}

.kuliner-halaman .rating-ulasan small {
    color: #777;
    font-size: 12px;
}

.kuliner-halaman .item-ulasan p {
    margin: 8px 0;
    line-height: 1.6;
    color: #444;
}

@media (max-width: 900px) {
    .kuliner-halaman .detail-layout {
        grid-template-columns: 1fr;
    }

    .kuliner-halaman .detail-kanan {
        position: static;
    }
}

@media (max-width: 640px) {
    .kuliner-halaman {
        padding: 20px 14px 48px;
    }

    .kuliner-halaman .judul-usaha {
        font-size: 23px;
    }

    .kuliner-halaman .foto-besar,
    .kuliner-halaman .foto-besar.foto-img,
    .kuliner-halaman .foto-besar.foto-placeholder {
        height: 220px;
    }
}
</style>
@endpush

@section('content')
<div class="kuliner-halaman">
    <nav class="breadcrumb">
        <a href="{{ route('beranda') }}">Beranda</a> /
        <span>{{ $usaha['nama'] }}</span>
    </nav>

    @if (session('sukses'))
        <div class="notifikasi">{{ session('sukses') }}</div>
    @endif

    <div class="detail-layout">
        <div class="detail-kiri">

            {{-- Foto Usaha --}}
            @include('partials.foto', [
                'path' => $usaha['foto'],
                'alt' => $usaha['nama'],
                'label' => 'Foto utama usaha',
                'kelas' => 'foto-besar',
            ])

            {{-- Informasi Usaha --}}
            <div class="kartu">
                <h1 class="judul-usaha">{{ $usaha['nama'] }}</h1>

                <div class="info-baris">
                    <span class="badge">
                        ★ {{ number_format($usaha['rating'], 1) }}
                        ({{ $usaha['jumlah_ulasan'] }} ulasan)
                    </span>

                    <span class="pill">
                        {{ $usaha['kecamatan'] }}
                    </span>

                    <span class="pill">
                        Jam {{ $usaha['jam'] }}
                    </span>
                </div>

                <p>{{ $usaha['alamat'] }}</p>

                <p class="meta">
                    {{ $usaha['deskripsi'] }}
                </p>
            </div>

            {{-- Lokasi Usaha --}}
            <div class="kartu">
                <h2>Lokasi</h2>

                @include('partials.peta', [
                    'id' => 'peta-usaha',
                    'titik' => $titik,
                    'tinggi' => 300,
                    'pusat' => [$usaha['lat'], $usaha['lng']],
                    'zoom' => 16,
                ])
            </div>

        </div>

        <aside class="detail-kanan">

            {{-- Menu dan Harga --}}
            <div class="kartu">
                <h2>Menu &amp; Harga</h2>

                <ul class="daftar-menu">
                    @forelse ($usaha['menu'] as $m)
                        <li>
                            <span>
                                {{ $m['nama'] }}

                                @if ($m['kategori'] !== '-')
                                    <small class="meta">
                                        ({{ $m['kategori'] }})
                                    </small>
                                @endif
                            </span>

                            <span class="harga">
                                Rp {{ number_format($m['harga'], 0, ',', '.') }}
                            </span>
                        </li>
                    @empty
                        <li class="meta">
                            Menu belum tersedia.
                        </li>
                    @endforelse
                </ul>
            </div>

            {{-- Promo Event --}}
            <div class="kartu">
                <h2>Promo Event</h2>

                @forelse ($promoEvent as $idx => $p)
                    @php
                        $eventParam = $p['event']['slug'] ?? $p['event']['id'];
                        $kodeVoucher = $p['kode'] ?? null;
                    @endphp
                    <div class="promo">
                        <button type="button"
                                class="promo-tombol"
                                onclick="toggleKodeVoucher('kode-voucher-{{ $idx }}')">
                            <strong>{{ $p['promo'] }}</strong>

                            <span class="meta">
                                · Diskon {{ $p['diskon'] }}%
                            </span>

                            <p class="meta">
                                {{ $p['event']['nama'] }}
                                · Klik untuk melihat kode promo
                            </p>
                        </button>

                        <div id="kode-voucher-{{ $idx }}" class="kode-promo-panel" style="display: none;">
                            @if ($kodeVoucher)
                                <div class="kode-promo-box">
                                    <span class="kode-promo-teks">{{ $kodeVoucher }}</span>
                                    <button type="button"
                                            class="btn-salin-kode"
                                            onclick="salinKodeVoucher(this, '{{ $kodeVoucher }}')">
                                        Salin Kode
                                    </button>
                                </div>
                            @else
                                <p class="meta">Kode voucher belum tersedia untuk promo ini.</p>
                            @endif

                            <div class="promo-aksi-link">
                                <a href="{{ route('event.show', $eventParam) }}">
                                    Lihat Halaman Event
                                </a>
                                @if (!empty($p['event']['slug']))
                                    <a href="{{ url('/checkout/' . $p['event']['slug'] . '/step1') }}">
                                        Beli Tiket &amp; Pakai Kode
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="meta">Belum ikut event atau promo.</p>
                @endforelse
            </div>

            {{-- Wisata Terdekat --}}
            <div class="kartu">
                <h2>Wisata Terdekat</h2>

                @forelse ($wisataTerdekat as $w)
                    <div style="margin-bottom: 14px;">
                        <button
                            type="button"
                            onclick="fokusWisata({{ (float) $w['lat'] }}, {{ (float) $w['lng'] }}, '{{ addslashes($w['nama']) }}')"
                            style="
                                border: none;
                                background: none;
                                padding: 0;
                                color: #15803d;
                                font-weight: bold;
                                cursor: pointer;
                                text-align: left;
                            "
                        >
                            {{ $w['nama'] }}
                        </button>

                        <div class="meta">
                            {{ $w['lokasi'] }}
                            · {{ number_format($w['jarak'], 1) }} km dari usaha
                        </div>
                    </div>
                @empty
                    <p class="meta">
                        Belum ada data wisata terdekat.
                    </p>
                @endforelse
            </div>

            {{-- Ulasan dan Rating --}}
            <div class="kartu">
                <h2>Ulasan &amp; Rating</h2>

                <p class="meta">
                    Rata-rata ★
                    {{ number_format($usaha['rating'], 1) }}
                    dari {{ $usaha['jumlah_ulasan'] }} ulasan
                </p>

                <a href="{{ route('usaha.ulasan', $usaha['id']) }}"
                   class="btn btn-primary btn-block">
                    Tulis Ulasan
                </a>

                <div class="daftar-ulasan">
                    @forelse ($ulasans as $ulasan)
                        <div class="item-ulasan">
                            <div class="ulasan-header">
                                <strong>
                                    {{ $ulasan->user->name ?? 'Pengguna' }}
                                </strong>

                                <small class="meta">
                                    {{ $ulasan->created_at ? $ulasan->created_at->format('d M Y') : '-' }}
                                </small>
                            </div>

                            <div class="rating-ulasan">
                                <span>
                                    {{ str_repeat('★', $ulasan->rating) }}{{ str_repeat('☆', 5 - $ulasan->rating) }}
                                </span>

                                <small>
                                    {{ $ulasan->rating }}/5
                                </small>
                            </div>

                            <p>{{ $ulasan->isi }}</p>
                        </div>
                    @empty
                        <p class="meta">
                            Belum ada ulasan untuk usaha kuliner ini.
                            Jadilah yang pertama memberikan ulasan!
                        </p>
                    @endforelse
                </div>
            </div>

        </aside>
    </div>
</div>

<script>
function toggleKodeVoucher(panelId) {
    const panel = document.getElementById(panelId);
    if (!panel) return;
    panel.style.display = (panel.style.display === 'none' || panel.style.display === '')
        ? 'block'
        : 'none';
}

function salinKodeVoucher(btn, kode) {
    if (!kode) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(kode).catch(() => {});
    }
    const labelAsli = btn.textContent;
    btn.textContent = 'Tersalin!';
    setTimeout(() => {
        btn.textContent = labelAsli;
    }, 1800);
}
</script>
@endsection
