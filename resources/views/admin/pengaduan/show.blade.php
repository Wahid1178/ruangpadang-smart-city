@extends('layouts.dashboard')

@section('title', $laporan->ticket_code)

@section('content')
<div class="max-w-3xl space-y-6">
    <a href="{{ route('admin.pengaduan.index') }}" class="text-sm text-primary hover:underline">← Kembali ke daftar</a>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono font-bold text-primary text-lg">{{ $laporan->ticket_code }}</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-surface-container">{{ $laporan->status }}</span>
        </div>

        <h1 class="text-xl font-bold">{{ $laporan->title }}</h1>
        <p class="text-on-surface-variant whitespace-pre-line">{{ $laporan->description }}</p>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div><dt class="text-on-surface-variant">Pelapor</dt><dd class="font-semibold">{{ $laporan->is_anonymous ? 'Anonim' : ($laporan->reporter_name ?? '-') }}</dd></div>
            <div><dt class="text-on-surface-variant">WhatsApp</dt><dd class="font-semibold">{{ $laporan->phone_number ?? '-' }}</dd></div>
            <div><dt class="text-on-surface-variant">Lokasi</dt><dd class="font-semibold">{{ $laporan->address_note ?? '-' }}</dd></div>
            <div><dt class="text-on-surface-variant">Dibuat</dt><dd class="font-semibold">{{ $laporan->created_at?->format('d/m/Y H:i') }}</dd></div>
        </dl>

        @if ($laporan->photo)
            <div>
                <p class="text-sm text-on-surface-variant mb-1">Foto</p>
                <img src="{{ asset('storage/' . $laporan->photo) }}" alt="Bukti" class="rounded-lg max-h-64 object-cover">
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-bold mb-3">Ubah Status</h2>
        <form action="{{ route('admin.pengaduan.updateStatus', $laporan) }}" method="POST" class="flex flex-wrap gap-2 items-center">
            @csrf
            @method('PATCH')
            <select name="status" class="h-10 px-3 rounded-lg border border-outline-variant text-sm">
                @foreach (['submitted','verified','disposition','in_progress','resolved','closed'] as $s)
                    <option value="{{ $s }}" @selected($laporan->status === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-10 px-4 rounded-lg bg-primary text-white text-sm font-semibold">Simpan</button>
        </form>
    </div>
</div>
@endsection
