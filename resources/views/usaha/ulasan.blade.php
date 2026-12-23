@extends('layouts.app')

@section('title', 'Tulis Ulasan - ' . $usaha['nama'])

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

.kuliner-halaman .mt-16 {
    margin-top: 16px;
}

.kuliner-halaman .meta {
    font-size: 13px;
    color: var(--teks-muda);
    margin: 2px 0;
}

.kuliner-halaman .kartu {
    background: var(--putih);
    border: 1px solid var(--garis);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.kuliner-halaman .kartu-form {
    max-width: 680px;
    margin: 0 auto;
    padding: 30px;
}

.kuliner-halaman .judul-form {
    font-size: 24px;
    font-weight: 800;
    line-height: 1.25;
    color: var(--maroon-tua);
    margin: 0 0 4px;
}

.kuliner-halaman .notifikasi {
    padding: 12px 16px;
    border-radius: var(--radius-kecil);
    background: var(--maroon-tint);
    color: var(--maroon-tua);
    border-left: 4px solid var(--maroon);
    margin: 16px 0 20px;
    font-size: 14px;
}

.kuliner-halaman .form-grup {
    margin-bottom: 22px;
}

.kuliner-halaman .form-grup > label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--teks);
}

.kuliner-halaman .wajib {
    color: var(--maroon);
}

.kuliner-halaman .error {
    color: #b00020;
    font-size: 13px;
    margin: 6px 0 0;
}

.kuliner-halaman .pilih-bintang {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.kuliner-halaman .bintang-opsi {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: 1px solid #d9c8c8;
    border-radius: 999px;
    background: #fff;
    font-size: 14px;
    cursor: pointer;
    user-select: none;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.kuliner-halaman .bintang-opsi input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.kuliner-halaman .bintang-opsi:has(input:checked) {
    background: var(--maroon);
    border-color: var(--maroon);
    color: #fff;
}

.kuliner-halaman .bintang-opsi:has(input:focus-visible) {
    box-shadow: 0 0 0 3px var(--maroon-tint);
}

.kuliner-halaman .input {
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

.kuliner-halaman .input:focus {
    outline: none;
    border-color: var(--maroon);
    box-shadow: 0 0 0 3px var(--maroon-tint);
}

.kuliner-halaman .input-area {
    resize: vertical;
}

.kuliner-halaman .aksi {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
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
    transition: background 0.15s, color 0.15s, border-color 0.15s;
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

.kuliner-halaman .btn-outline {
    background: #fff;
    color: var(--maroon);
    border-color: var(--maroon);
}

.kuliner-halaman .btn-outline:hover {
    background: var(--maroon-tint);
    color: var(--maroon-tua);
}

@media (max-width: 640px) {
    .kuliner-halaman {
        padding: 20px 14px 48px;
    }

    .kuliner-halaman .kartu-form {
        padding: 22px;
    }
}
</style>
@endpush

@section('content')
<div class="kuliner-halaman">
    <nav class="breadcrumb">
        <a href="{{ route('beranda') }}">Beranda</a> /
        <a href="{{ route('usaha.detail', $usaha['id']) }}">{{ $usaha['nama'] }}</a> /
        <span>Tulis Ulasan</span>
    </nav>

    @include('partials.form-ulasan', [
        'usaha' => $usaha,
    ])
</div>
@endsection
