@extends('layouts.dashboard')

@section('title', ($mitra->business_name ?? 'Gerai') . ' - Tampilan Publik')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">

        {{-- Cover --}}
        @if($mitra->cover_path)
            <img src="{{ asset('storage/'.$mitra->cover_path) }}"
                 class="w-full h-56 object-cover"
                 alt="{{ $mitra->business_name }}">
        @else
            <div class="w-full h-56 bg-surface-container flex items-center justify-center text-on-surface-variant">
                Belum ada foto cover
            </div>
        @endif

        <div class="p-6">
            <div class="flex items-start gap-4">
                @if($mitra->logo_path)
                    <img src="{{ asset('storage/'.$mitra->logo_path) }}"
                         class="w-20 h-20 rounded-xl object-cover border"
                         alt="Logo">
                @endif
                <div>
                    <h1 class="text-2xl font-bold">{{ $mitra->business_name }}</h1>
                    @if($mitra->brand_name)
                        <p class="text-on-surface-variant">{{ $mitra->brand_name }}</p>
                    @endif
                </div>
            </div>

            <div class="mt-6 space-y-2 text-sm">
                <p><strong>Pemilik:</strong> {{ $mitra->owner_name ?? '-' }}</p>
                <p><strong>Alamat:</strong> {{ $mitra->address ?? '-' }}{{ $mitra->kecamatan ? ', '.$mitra->kecamatan : '' }}</p>
                <p><strong>WhatsApp:</strong> {{ $mitra->whatsapp ?? '-' }}</p>
                <p><strong>Telepon:</strong> {{ $mitra->phone ?? '-' }}</p>

                @if($mitra->is_halal_certified)
                    <p class="text-green-600 font-medium">
                        ✓ Bersertifikat Halal
                        @if($mitra->halal_cert_number)
                            ({{ $mitra->halal_cert_number }})
                        @endif
                    </p>
                @endif
            </div>

            @if($mitra->description)
                <div class="mt-4 p-4 bg-surface-container-low rounded-lg">
                    <p class="text-sm">{{ $mitra->description }}</p>
                </div>
            @endif

            <div class="mt-6">
                <a href="{{ route('mitra.profile.edit') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-on-primary">
                    ← Kembali ke Pengaturan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
