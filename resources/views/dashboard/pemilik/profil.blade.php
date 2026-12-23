
@extends('layouts.dashboard')

@section('title', 'Profil Usaha - RuangPadang')

@section('content')
<div class="profil-usaha">
    <div class="profil-header">
        <div>
            <h1>Profil Usaha</h1>
            <p>Informasi usaha kuliner yang kamu kelola.</p>
        </div>
        <a href="{{ route('pemilik.usaha.profil.edit', $usaha->id) }}" class="btn-profil">
    Edit Profil
</a>
    </div>

    @if (session('sukses'))
        <div class="notifikasi">{{ session('sukses') }}</div>
    @endif

    <div class="profil-kartu">
        <h2>{{ $usaha->nama }}</h2>
        <p><strong>Kategori:</strong> {{ $usaha->kategori ?? '-' }}</p>
        <p><strong>Alamat:</strong> {{ $usaha->alamat ?? '-' }}</p>
        <p><strong>Kecamatan:</strong> {{ $usaha->kecamatan ?? '-' }}</p>
        <p><strong>Telepon:</strong> {{ $usaha->telepon ?? '-' }}</p>
        <p><strong>Website:</strong> {{ $usaha->website ?? '-' }}</p>
        <p><strong>Deskripsi:</strong></p>
        <p>{{ $usaha->deskripsi ?? 'Belum ada deskripsi usaha.' }}</p>
    </div>
</div>

<style>
.profil-usaha { max-width: 900px; margin: 20px auto; }
.profil-header { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:25px; }
.profil-header h1 { margin:0; color:#5c0000; }
.profil-header p { color:#777; }
.btn-profil { background:#5c0000; color:white; padding:11px 18px; border-radius:8px; text-decoration:none; }
.profil-kartu { background:white; padding:25px; border-radius:12px; box-shadow:0 3px 15px #00000012; }
.profil-kartu h2 { color:#5c0000; margin-top:0; }
.profil-kartu p { line-height:1.7; }
.notifikasi { background:#e5f5e9; padding:12px; margin-bottom:15px; border-radius:8px; }
@media(max-width:600px) {
    .profil-header { align-items:flex-start; flex-direction:column; }
}
</style>
@endsection
