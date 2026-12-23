@extends('layouts.app')

@section('title', 'Dashboard Admin - RuangPadang')

@section('content')
<div class="admin-dashboard">

    <div class="dashboard-header">
        <div>
            <p class="dashboard-label">RUANGPADANG ADMINISTRATOR</p>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, {{ Auth::user()->name }}. Kelola seluruh aktivitas RuangPadang.</p>
        </div>
        <span class="role-badge">Administrator</span>
    </div>

    <div class="admin-menu-grid">
        <a href="{{ route('admin.pengguna') }}" class="admin-menu-card">
            <span class="admin-icon">👥</span>
            <h3>Kelola Pengguna</h3>
            <p>Data akun pemilik usaha dan pengunjung.</p>
        </a>

        <a href="#usaha" class="admin-menu-card">
            <span class="admin-icon">🍽️</span>
            <h3>Kelola Usaha</h3>
            <p>Kelola informasi usaha kuliner Padang.</p>
        </a>

        <a href="{{ route('admin.menu.index') }}" class="admin-menu-card">
            <span class="admin-icon">📋</span>
            <h3>Persetujuan Menu</h3>
            <p>Periksa dan setujui menu dari pemilik usaha.</p>
        </a>

        <a href="#event" class="admin-menu-card">
            <span class="admin-icon">🎉</span>
            <h3>Kelola Event</h3>
            <p>Kelola informasi event dan kegiatan.</p>
        </a>

        <a href="#voucher" class="admin-menu-card">
            <span class="admin-icon">🎟️</span>
            <h3>Kelola Voucher</h3>
            <p>Kelola voucher dan promo kuliner.</p>
        </a>

        <a href="#ulasan" class="admin-menu-card">
            <span class="admin-icon">⭐</span>
            <h3>Monitoring Ulasan</h3>
            <p>Pantau ulasan dan rating pengunjung.</p>
        </a>
    </div>

    <div class="kartu admin-info">
        <h2>Informasi Dashboard</h2>
        <p>
            Gunakan menu di atas untuk mengelola data pengguna,
            usaha kuliner, menu, event, voucher, serta ulasan.
        </p>
        <p class="admin-note">
            Fitur pengelolaan akan dihubungkan ke database pada tahap berikutnya.
        </p>
    </div>

</div>
@endsection

@push('head')
<style>
.admin-dashboard {
    max-width: 1100px;
    margin: 10px auto;
}

.dashboard-header {
    background: linear-gradient(120deg, #800000, #5c0000);
    color: white;
    padding: 32px;
    border-radius: 16px;
    margin-bottom: 26px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.dashboard-header h1 {
    color: white;
    font-size: 28px;
    margin: 5px 0 10px;
}

.dashboard-header p {
    color: #f5dddd;
}

.dashboard-label {
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: bold;
}

.role-badge {
    background: white;
    color: #800000;
    padding: 8px 15px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: bold;
    white-space: nowrap;
}

.admin-menu-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.admin-menu-card {
    background: white;
    padding: 24px;
    border: 1px solid #ebe1e1;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(92,0,0,.05);
    transition: .2s;
    color: #2b2223;
}

.admin-menu-card:hover {
    transform: translateY(-4px);
    border-color: #800000;
    box-shadow: 0 8px 22px rgba(92,0,0,.12);
}

.admin-icon {
    font-size: 30px;
}

.admin-menu-card h3 {
    color: #800000;
    font-size: 17px;
    margin: 15px 0 8px;
}

.admin-menu-card p {
    color: #6e6163;
    font-size: 13px;
    margin: 0;
}

.admin-info {
    margin-top: 25px;
}

.admin-info h2 {
    color: #800000;
}

.admin-note {
    color: #6e6163;
    font-size: 13px;
}

@media (max-width: 750px) {
    .admin-menu-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-header {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .admin-menu-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush
