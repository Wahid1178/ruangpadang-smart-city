@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
    <div class="header-halaman">
        <div>
            <p class="eyebrow">Dashboard Pemilik Usaha</p>
            <h1 class="judul-halaman">Kelola Menu - {{ $usaha['nama'] }}</h1>
            <p class="meta">
                Status: <span class="badge">Disetujui</span> · Ulasan baru: 3
            </p>
        </div>
        <a href="#" class="btn btn-primary">+ Tambah Menu</a>
    </div>

    <div class="kartu kartu-tabel">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Nama menu</th>
                    <th>Makanan khas terkait</th>
                    <th>Harga</th>
                    <th>Tersedia</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usaha['menu'] as $m)
                    <tr>
                        <td><strong>{{ $m['nama'] }}</strong></td>
                        <td>{{ $m['kategori'] }}</td>
                        <td>Rp {{ number_format($m['harga'], 0, ',', '.') }}</td>
                        <td>
                            @if ($m['tersedia'])
                                <span class="badge">Ya</span>
                            @else
                                <span class="badge badge-abu">Tidak</span>
                            @endif
                        </td>
                        <td class="aksi-tombol">
                            <a href="#">Ubah</a>
                            <a href="#" class="hapus">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="meta catatan">Notifikasi: "Menu berhasil disimpan" / "Gagal menyimpan, periksa kembali isian"</p>
@endsection