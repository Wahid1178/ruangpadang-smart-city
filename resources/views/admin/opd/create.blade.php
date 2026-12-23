@extends('layouts.dashboard')
@php $opd = $opd ?? new \App\Models\OpdDirectory(['integration_status' => 'pending']); @endphp
@section('title', $opd->exists ? 'Ubah OPD' : 'Tambah OPD')

@section('content')
<form method="POST" action="{{ $opd->exists ? route('admin.opd.update', $opd) : route('admin.opd.store') }}" class="panel max-w-3xl space-y-4 p-6">
    @csrf
    @if ($opd->exists) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="sm:col-span-2"><label class="label" for="name">Nama OPD *</label><input id="name" name="name" class="input" required value="{{ old('name', $opd->name) }}"></div>
        <div><label class="label" for="acronym">Singkatan</label><input id="acronym" name="acronym" class="input" value="{{ old('acronym', $opd->acronym) }}"></div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="label" for="category">Kategori</label><input id="category" name="category" class="input" value="{{ old('category', $opd->category) }}"></div>
        <div><label class="label" for="head_name">Kepala OPD</label><input id="head_name" name="head_name" class="input" value="{{ old('head_name', $opd->head_name) }}"></div>
        <div><label class="label" for="phone">Telepon</label><input id="phone" name="phone" class="input" value="{{ old('phone', $opd->phone) }}"></div>
        <div><label class="label" for="email">Email</label><input id="email" name="email" type="email" class="input" value="{{ old('email', $opd->email) }}"></div>
    </div>
    <div><label class="label" for="address">Alamat</label><textarea id="address" name="address" rows="2" class="input">{{ old('address', $opd->address) }}</textarea></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="label" for="integration_status">Status integrasi *</label>
            <select id="integration_status" name="integration_status" class="input">
                @foreach (['connected' => 'Terhubung', 'pending' => 'Proses', 'disconnected' => 'Terputus'] as $k => $l)<option value="{{ $k }}" @selected(old('integration_status', $opd->integration_status) === $k)>{{ $l }}</option>@endforeach
            </select></div>
        <div><label class="label" for="api_endpoint">Endpoint API</label><input id="api_endpoint" name="api_endpoint" type="url" class="input" value="{{ old('api_endpoint', $opd->api_endpoint) }}"></div>
    </div>
    <div class="flex gap-2"><button class="btn-primary">Simpan</button><a href="{{ route('admin.opd.index') }}" class="btn-ghost">Batal</a></div>
</form>
@endsection
