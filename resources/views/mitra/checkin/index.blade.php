@extends('layouts.dashboard')

@section('title', 'Scan & Check-In E-Tiket - Portal Mitra')

@section('content')
<div class="w-full bg-surface min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container/60">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-primary">Operasional Gate Event</span>
                <h1 class="text-2xl font-extrabold text-on-surface mt-0.5">Validasi &amp; Check-In E-Tiket</h1>
                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                    Pindai QR Code pada e-tiket pengunjung atau masukkan ID E-Tiket secara manual di pintu masuk.
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if(\Illuminate\Support\Facades\Route::has('mitra.event.index'))
                    <a href="{{ route('mitra.event.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container text-on-surface text-xs font-bold hover:bg-surface-container-high transition">
                        <span class="material-symbols-outlined text-[17px]">event_note</span>
                        <span>Event Saya</span>
                    </a>
                @endif
                @if(\Illuminate\Support\Facades\Route::has('mitra.dashboard'))
                    <a href="{{ route('mitra.dashboard') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container text-on-surface text-xs font-bold hover:bg-surface-container-high transition">
                        <span class="material-symbols-outlined text-[17px]">dashboard</span>
                        <span>Dashboard</span>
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
            roleLabel="Mitra Event"
        />

    </div>
</div>
@endsection
