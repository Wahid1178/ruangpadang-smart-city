@extends('layouts.dashboard')

@php
    $dest = $d ?? ($destination ?? null);
    $isEdit = $dest && $dest->exists;
    $formAction = $isEdit
        ? (Route::has('admin.destinasi.update') ? route('admin.destinasi.update', $dest) : '#')
        : (Route::has('admin.destinasi.store') ? route('admin.destinasi.store') : '#');
@endphp

@section('title', $isEdit ? 'Ubah Destinasi' : 'Tambah Destinasi')

@section('content')
<div class="space-y-6">
    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm flex items-center justify-between gap-4">
        <div>
            <h1 class="font-jakarta text-2xl font-bold text-on-surface">
                {{ $isEdit ? 'Ubah Destinasi' : 'Tambah Destinasi Baru' }}
            </h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Lengkapi informasi wisata dan koordinat lokasi pada peta.</p>
        </div>
        @if (Route::has('admin.destinasi.index'))
            <a href="{{ route('admin.destinasi.index') }}"
               class="px-4 py-2 rounded-lg border border-outline-variant hover:bg-surface-container text-sm font-semibold text-on-surface transition">
                Kembali
            </a>
        @endif
    </div>

    @include('partials.destinasi-form', [
        'd' => $dest,
        'kategori' => $kategori ?? collect(),
        'pengelola' => $pengelola ?? collect(),
        'mode' => 'admin',
        'action' => $formAction,
        'method' => $isEdit ? 'PUT' : 'POST',
    ])
</div>
@endsection
