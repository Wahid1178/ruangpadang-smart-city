@extends('layouts.dashboard')
@section('title', $opd->name)

@section('content')
<div class="panel max-w-3xl p-6">
    <dl class="grid gap-4 sm:grid-cols-2 text-sm">
        @foreach (['Singkatan' => $opd->acronym, 'Kategori' => $opd->category, 'Kepala OPD' => $opd->head_name, 'Telepon' => $opd->phone, 'Email' => $opd->email, 'Status integrasi' => $opd->integration_status, 'Endpoint API' => $opd->api_endpoint, 'Alamat' => $opd->address] as $l => $v)
            <div><dt class="text-on-surface-variant">{{ $l }}</dt><dd class="font-medium">{{ $v ?: '—' }}</dd></div>
        @endforeach
    </dl>
    <div class="mt-6 flex gap-2"><a href="{{ route('admin.opd.edit', $opd) }}" class="btn-primary btn-sm">Ubah</a><a href="{{ route('admin.opd.index') }}" class="btn-ghost btn-sm">Kembali</a></div>
</div>
@endsection
