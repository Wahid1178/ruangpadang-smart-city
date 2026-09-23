@extends('layouts.dashboard')

@section('title', $mitra->business_name)

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="font-jakarta font-bold text-[24px]">{{ $mitra->business_name }}</h1>
            <p class="text-[#64748B] text-sm mt-1">{{ $mitra->category->name }} · {{ $mitra->kecamatan }} · Kelengkapan {{ $mitra->document_completeness }} berkas</p>
        </div>
    </div>

    {{-- TODO: detail dossier legalitas, skor AI Fit, form aksi verifikasi
         (approve/reject/request-revision ke route admin.mitra.verifikasi.*) --}}

    <form action="{{ route('admin.mitra.verifikasi.approve', $mitra) }}" method="POST" class="hidden">
        @csrf @method('PUT')
    </form>
@endsection
