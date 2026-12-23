<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dampak Ekonomi Pariwisata Kota Padang — {{ $periodeLabel }}</title>
    <style>
        @page { size: A4 portrait; margin: 16mm 16mm 18mm 16mm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .no-print-bar {
            background: #1e293b;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }
        .no-print-bar button {
            background: #8b1e26;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        @media print {
            .no-print-bar { display: none !important; }
        }
        .container { max-width: 780px; margin: 0 auto; padding: 12px 18px; }

        /* Kop Surat Resmi */
        .kop {
            border-bottom: 3px double #1e293b;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }
        .kop .instansi-atas { font-size: 13px; font-weight: bold; letter-spacing: 0.06em; text-transform: uppercase; }
        .kop .instansi-utama { font-size: 16px; font-weight: bold; color: #8b1e26; letter-spacing: 0.04em; text-transform: uppercase; margin-top: 2px; }
        .kop .alamat { font-size: 10px; color: #475569; margin-top: 3px; }

        .doc-title { text-align: center; margin-bottom: 16px; }
        .doc-title h1 { font-size: 14px; text-transform: uppercase; margin: 0; letter-spacing: 0.03em; }
        .doc-title p { font-size: 11px; color: #475569; margin: 4px 0 0 0; }

        /* Ringkasan 4 KPI Utama */
        .kpi-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 16px -8px; }
        .kpi-box {
            width: 25%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 12px;
            background: #f8fafc;
            vertical-align: top;
        }
        .kpi-label { font-size: 9.5px; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .kpi-value { font-size: 15px; font-weight: bold; color: #0f172a; margin-top: 4px; }
        .kpi-sub { font-size: 9.5px; color: #475569; margin-top: 3px; }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #8b1e26;
            border-left: 4px solid #8b1e26;
            padding-left: 8px;
            margin: 18px 0 8px 0;
            text-transform: uppercase;
        }

        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 10.5px; }
        table.data-table th {
            background: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-padat { background: #fee2e2; color: #991b1b; }
        .badge-aktif { background: #dcfce7; color: #166534; }
        .badge-sepi  { background: #f1f5f9; color: #475569; }

        .ttd-wrap { width: 100%; margin-top: 24px; }
        .ttd-box { width: 240px; float: right; text-align: center; font-size: 11px; }
        .ttd-space { height: 58px; }
        .footer-note { clear: both; margin-top: 28px; padding-top: 8px; border-top: 1px solid #e2e8f0; font-size: 9.5px; color: #64748b; }
    </style>
</head>
<body>

@if(!empty($autoPrint))
<div class="no-print-bar">
    <span>Pratinjau Dokumen Resmi Siap Cetak — <strong>Periode {{ $periodeLabel }}</strong></span>
    <button type="button" onclick="window.print()">Simpan / Cetak PDF Sekarang</button>
</div>
@endif

<div class="container">
    {{-- KOP SURAT DINAS PARIWISATA KOTA PADANG --}}
    <div class="kop">
        <div class="instansi-atas">Pemerintah Kota Padang</div>
        <div class="instansi-utama">Dinas Pariwisata Kota Padang</div>
        <div class="alamat">Jl. Gandaria No. 56, Kel. Jati Baru, Kec. Padang Timur, Kota Padang, Sumatera Barat &bull; Sistem Informasi RuangPadang GIS</div>
    </div>

    <div class="doc-title">
        <h1>Laporan Dampak Ekonomi &amp; Kepariwisataan Bulanan</h1>
        <p>Periode Laporan: <strong>{{ $periodeLabel }}</strong> &bull; Dicetak pada: {{ $generatedAt }}</p>
    </div>

    {{-- 4 RINGKASAN INDIKATOR UTAMA (FE-15) --}}
    <table class="kpi-table">
        <tr>
            <td class="kpi-box">
                <div class="kpi-label">Total Event Terlaksana</div>
                <div class="kpi-value">{{ number_format($totalEventsMonth, 0, ',', '.') }} Agenda</div>
                <div class="kpi-sub">Terjadwal &amp; aktif bulan {{ $periodeLabel }}</div>
            </td>
            <td class="kpi-box">
                <div class="kpi-label">Pengunjung Terdaftar</div>
                <div class="kpi-value">{{ number_format($totalRegisteredVisitors, 0, ',', '.') }} Orang</div>
                <div class="kpi-sub">Check-in gate: {{ number_format($totalCheckedInVisitors, 0, ',', '.') }} tiket</div>
            </td>
            <td class="kpi-box">
                <div class="kpi-label">Rata-Rata Kepuasan</div>
                <div class="kpi-value">{{ $avgRating !== null ? number_format($avgRating, 2) . ' / 5,00' : 'Belum Ada Ulasan' }}</div>
                <div class="kpi-sub">Berdasarkan {{ number_format($totalReview, 0, ',', '.') }} ulasan pengunjung</div>
            </td>
            <td class="kpi-box">
                <div class="kpi-label">Perputaran E-Tiket</div>
                <div class="kpi-value">Rp {{ number_format($totalTicketRevenueMonth, 0, ',', '.') }}</div>
                <div class="kpi-sub">Transaksi e-tiket status lunas</div>
            </td>
        </tr>
    </table>

    {{-- BAGIAN 1: DAFTAR UMKM KULINER & WISATA PENERIMA RUJUKAN TERBANYAK DARI EVENT --}}
    <div class="section-title">1. Peringkat UMKM Kuliner &amp; Destinasi Wisata Penerima Rujukan Event</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Nama UMKM Kuliner / Destinasi</th>
                <th>Kategori</th>
                <th>Kecamatan</th>
                <th>Event Sumber Utama</th>
                <th class="text-right">Est. Rujukan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topUmkmReferrals as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $item['nama'] }}</strong><br><span style="font-size:9.5px;color:#64748b;">{{ $item['alamat'] }}</span></td>
                    <td>{{ $item['jenis'] }}</td>
                    <td>Kec. {{ $item['kecamatan'] }}</td>
                    <td>{{ $item['event_utama'] }} ({{ $item['event_terkait'] }} event sekitar)</td>
                    <td class="text-right"><strong>{{ number_format($item['estimasi_rujukan'], 0, ',', '.') }}</strong> kunj.</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data rujukan UMKM kuliner/wisata pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- BAGIAN 2: PEMERATAAN AGENDA & KEPADATAN WISATA PER 11 KECAMATAN --}}
    <div class="section-title">2. Evaluasi Pemerataan Agenda Budaya &amp; Wisata per Kecamatan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Kecamatan di Kota Padang</th>
                <th class="text-center">Jumlah Event</th>
                <th class="text-center">Destinasi Wisata</th>
                <th class="text-center">Sentra Kuliner</th>
                <th class="text-right">Pengunjung Event</th>
                <th class="text-center">Status Pemerataan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kecamatanRanking as $i => $kec)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td><strong>Kec. {{ $kec['nama'] }}</strong></td>
                    <td class="text-center">{{ $kec['event_cnt'] }}</td>
                    <td class="text-center">{{ $kec['destinasi'] }}</td>
                    <td class="text-center">{{ $kec['kuliner'] }}</td>
                    <td class="text-right">{{ number_format($kec['pengunjung'], 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($kec['event_cnt'] >= 3)
                            <span class="badge badge-padat">Padat / Menumpuk</span>
                        @elseif($kec['event_cnt'] >= 1)
                            <span class="badge badge-aktif">Aktif Merata</span>
                        @else
                            <span class="badge badge-sepi">Prioritas Pemerataan</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- BAGIAN 3: RINCIAN EVENT TERLAKSANA BULAN INI --}}
    <div class="section-title">3. Rekapitulasi Agenda Event Periode {{ $periodeLabel }}</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Nama Agenda Event</th>
                <th>Venue &amp; Kecamatan</th>
                <th>Tanggal Pelaksanaan</th>
                <th class="text-right">Pengunjung</th>
            </tr>
        </thead>
        <tbody>
            @forelse($eventsInMonth as $idx => $ev)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $ev->title }}</strong></td>
                    <td>{{ $ev->venue_name ?? '-' }} (Kec. {{ $ev->kecamatan_detected }})</td>
                    <td>{{ \Carbon\Carbon::parse($ev->start_date)->translatedFormat('d M Y') }}</td>
                    <td class="text-right">{{ number_format($ev->visitors_count, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada event terjadwal pada periode {{ $periodeLabel }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PENGESAHAN RESMI --}}
    <div class="ttd-wrap">
        <div class="ttd-box">
            <div>Padang, {{ now()->locale('id')->translatedFormat('d F Y') }}</div>
            <div><strong>Kepala Dinas Pariwisata Kota Padang</strong></div>
            <div class="ttd-space"></div>
            <div><strong><u>( .................................................... )</u></strong></div>
            <div>NIP. ........................................</div>
        </div>
    </div>

    <div class="footer-note">
        Dokumen ini dihasilkan secara otomatis oleh <strong>RuangPadang Smart City GIS Command Center</strong> berdasarkan transaksi e-tiket, validasi check-in gate, dan pemetaan spasial destinasi/UMKM Kota Padang.
    </div>
</div>

@if(!empty($autoPrint))
<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 400);
    });
</script>
@endif
</body>
</html>
