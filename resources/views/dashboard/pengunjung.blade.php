@extends('layouts.app')

@section('title', 'Dashboard Pengunjung - RuangPadang')

@section('content')
<div class="container" style="max-width:1100px; margin:40px auto; padding:20px;">

    <div style="background:#800000; color:white; padding:30px; border-radius:12px; margin-bottom:25px;">
        <h1 style="margin:0 0 10px;">Selamat Datang, {{ Auth::user()?->name ?? 'Pengunjung' }}!</h1>
        <p style="margin:0;">
            Selamat menjelajahi kuliner khas Minang bersama RuangPadang.
        </p>
    </div>

    @if(session('sukses'))
        <div style="background:#d1e7dd; color:#0f5132; padding:15px; border-radius:8px; margin-bottom:20px;">
            {{ session('sukses') }}
        </div>
    @endif

    <h2 style="color:#800000;">Dashboard Pengunjung</h2>
    <p>Berikut beberapa fitur yang bisa kamu gunakan:</p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-top:25px;">

        <a href="{{ route('beranda') }}" style="text-decoration:none; color:#333;">
            <div style="border:1px solid #ddd; padding:25px; border-radius:12px; height:140px;">
                <h3 style="color:#800000;">Jelajahi Kuliner</h3>
                <p>Cari dan temukan berbagai usaha kuliner khas Minang di Kota Padang.</p>
            </div>
        </a>

        <a href="{{ route('peta') }}" style="text-decoration:none; color:#333;">
            <div style="border:1px solid #ddd; padding:25px; border-radius:12px; height:140px;">
                <h3 style="color:#800000;">Peta Kuliner</h3>
                <p>Temukan lokasi usaha kuliner melalui peta interaktif.</p>
            </div>
        </a>

        <div style="border:1px solid #ddd; padding:25px; border-radius:12px;">
            <h3 style="color:#800000;">Ulasan dan Rating</h3>
            <p>Berikan penilaian dan ulasan terhadap usaha kuliner yang dikunjungi.</p>
        </div>

        <div style="border:1px solid #ddd; padding:25px; border-radius:12px;">
            <h3 style="color:#800000;">Voucher</h3>
            <p>Lihat dan manfaatkan voucher dari event kuliner RuangPadang.</p>
        </div>

    </div>

    @auth
        <div style="margin-top:30px; padding:20px; background:#f8f8f8; border-radius:10px;">
            <h3>Informasi Akun</h3>
            <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst(Auth::user()->role) }}</p>
        </div>
    @else
        <div style="margin-top:30px; padding:20px; background:#f8f8f8; border-radius:10px;">
            <h3>Informasi Akun</h3>
            <p style="margin-bottom:12px;">Anda sedang menjelajah sebagai tamu. Masuk untuk melihat detail akun dan menulis ulasan.</p>
            <a href="{{ route('login') }}" style="display:inline-block; background:#800000; color:#fff; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
                Masuk ke Akun
            </a>
        </div>
    @endauth

</div>
@endsection
