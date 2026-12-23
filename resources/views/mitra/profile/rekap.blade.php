@extends('layouts.dashboard')

@section('title', 'Rekap Mutu & Pajak')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Rekap Mutu & Penyetoran Pajak</h1>

    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm mb-4">
        <h2 class="font-semibold mb-2">Sertifikasi Halal</h2>
        <p>Status: <span class="text-green-600 font-medium">Terverifikasi</span></p>
        <p>Masa berlaku: 18 November 2028</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm mb-4">
        <h2 class="font-semibold mb-2">SLHS (Higiene Sanitasi)</h2>
        <p>Grade: <span class="text-green-600 font-medium">A (Sangat Baik)</span></p>
        <p>Inspeksi terakhir: 14 Januari 2025</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm mb-6">
        <h2 class="font-semibold mb-2">E-PAD Pajak PB1</h2>
        <p>Status: Otomatis Aktif</p>
        <p>Pencairan: Harian (T+0)</p>
    </div>

    <a href="{{ route('mitra.profile.edit') }}" class="px-4 py-2 bg-primary text-white rounded-lg">
        Kembali
    </a>
</div>
@endsection
