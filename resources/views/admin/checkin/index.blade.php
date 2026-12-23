@extends('layouts.dashboard')

@section('title', 'Validasi & Check-In E-Tiket — Smart City Command Center')

@section('content')
<div class="flex flex-col w-full space-y-space-lg">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
        <div>
            <div class="flex items-center gap-space-xs text-primary font-label-caps text-label-caps uppercase tracking-wider mb-1">
                <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                <span>Kontrol Gate Pusat • Administrator</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">
                Validasi QR &amp; Check-In E-Tiket Pengunjung
            </h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Gunakan kamera perangkat untuk memindai QR Code e-tiket atau ketik ID E-Tiket secara manual untuk seluruh event di platform.
            </p>
        </div>

        <div class="flex items-center gap-space-sm shrink-0">
            @if(\Illuminate\Support\Facades\Route::has('admin.events.index'))
                <a href="{{ route('admin.events.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition">
                    <span class="material-symbols-outlined text-[18px]">festival</span>
                    <span>Manajemen Event</span>
                </a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition">
                    <span class="material-symbols-outlined text-[18px]">dashboard</span>
                    <span>Command Center</span>
                </a>
            @endif
        </div>
    </div>

    <x-ticket-scanner
        :events="$events"
        :selectedEventId="$selectedEventId"
        :recentCheckIns="$recentCheckIns"
        :lookupUrl="$lookupUrl"
        :confirmUrl="$confirmUrl"
        roleLabel="Administrator"
    />

</div>
@endsection
