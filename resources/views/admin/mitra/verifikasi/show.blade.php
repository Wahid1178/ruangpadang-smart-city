@extends('layouts.dashboard')

@section('title', 'Detail Mitra — ' . ($mitra->business_name ?? ''))

@section('content')
<div class="max-w-4xl mx-auto px-6 py-6 space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div>
        <a href="{{ route('admin.mitra.verifikasi.index') }}" class="text-sm text-on-surface-variant hover:text-primary">← Kembali ke daftar</a>
        <h1 class="text-2xl font-bold mt-2">{{ $mitra->business_name }}</h1>
        <p class="text-sm text-on-surface-variant">{{ $mitra->owner_name }} • {{ $mitra->kecamatan }}</p>
    </div>

    {{-- Status --}}
    @php
        $badge = match($mitra->verification_status ?? 'pending') {
            'approved' => ['bg-green-100 text-green-800', 'Disetujui'],
            'rejected' => ['bg-red-100 text-red-800', 'Ditolak'],
            default    => ['bg-amber-100 text-amber-800', 'Menunggu Verifikasi'],
        };
    @endphp
    <div class="flex items-center gap-3">
        <span class="px-3 py-1 rounded-full text-sm font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
        @if($mitra->verified_at)
            <span class="text-xs text-on-surface-variant">Disetujui: {{ $mitra->verified_at->format('d M Y H:i') }}</span>
        @endif
    </div>

    @if($mitra->rejection_reason)
        <div class="p-4 rounded-xl bg-red-50 text-red-800 text-sm">
            <strong>Catatan / Alasan:</strong><br>
            {{ $mitra->rejection_reason }}
        </div>
    @endif

    {{-- Data Usaha --}}
    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm space-y-3">
        <h2 class="font-semibold text-lg">Data Usaha</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div><span class="text-on-surface-variant">Nama Usaha</span><br><strong>{{ $mitra->business_name }}</strong></div>
            <div><span class="text-on-surface-variant">Pemilik</span><br><strong>{{ $mitra->owner_name }}</strong></div>
            <div><span class="text-on-surface-variant">Bentuk Usaha</span><br><strong>{{ $mitra->business_type ?? '-' }}</strong></div>
            <div><span class="text-on-surface-variant">NIB</span><br><strong>{{ $mitra->nib ?? '-' }}</strong></div>
            <div><span class="text-on-surface-variant">Kecamatan</span><br><strong>{{ $mitra->kecamatan ?? '-' }}</strong></div>
            <div><span class="text-on-surface-variant">WhatsApp</span><br><strong>{{ $mitra->whatsapp ?? $mitra->phone ?? '-' }}</strong></div>
            <div class="sm:col-span-2"><span class="text-on-surface-variant">Alamat</span><br><strong>{{ $mitra->address ?? '-' }}</strong></div>
            @if($mitra->description)
                <div class="sm:col-span-2"><span class="text-on-surface-variant">Deskripsi</span><br>{{ $mitra->description }}</div>
            @endif
            @if($mitra->is_halal_certified)
                <div class="sm:col-span-2 text-green-700 font-medium">
                    ✓ Bersertifikat Halal
                    @if($mitra->halal_cert_number) ({{ $mitra->halal_cert_number }}) @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Dokumen --}}
    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
        <h2 class="font-semibold text-lg mb-3">Dokumen ({{ $mitra->documents->count() }})</h2>
        @forelse($mitra->documents as $doc)
            <div class="flex items-center justify-between py-2 border-b border-surface-container-low last:border-0">
                <div>
                    <p class="font-medium capitalize">{{ str_replace('_', ' ', $doc->document_type) }}</p>
                    <p class="text-xs text-on-surface-variant">{{ $doc->file_name }} • {{ $doc->status ?? 'pending' }}</p>
                </div>
                @if($doc->file_path)
                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank"
                       class="text-primary text-sm hover:underline">Lihat</a>
                @endif
            </div>
        @empty
            <p class="text-sm text-on-surface-variant">Belum ada dokumen diunggah.</p>
        @endforelse
    </div>

    {{-- Aksi --}}
    @if(($mitra->verification_status ?? 'pending') !== 'approved')
        <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm space-y-4">
            <h2 class="font-semibold text-lg">Aksi Verifikasi</h2>

            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.mitra.verifikasi.approve', $mitra) }}">
                    @csrf
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-primary text-on-primary font-medium hover:opacity-90"
                            onclick="return confirm('Setujui mitra ini? Akun akan aktif di publik.')">
                        ✓ Setujui & Aktifkan
                    </button>
                </form>
            </div>

            {{-- Tolak --}}
            <form method="POST" action="{{ route('admin.mitra.verifikasi.reject', $mitra) }}" class="space-y-2">
                @csrf
                <label class="block text-sm font-medium">Tolak dengan alasan</label>
                <textarea name="rejection_reason" rows="2" required
                          class="w-full px-3 py-2 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary text-sm"
                          placeholder="Jelaskan alasan penolakan..."></textarea>
                <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium"
                        onclick="return confirm('Tolak mitra ini?')">
                    Tolak Mitra
                </button>
            </form>

            {{-- Minta Revisi --}}
            <form method="POST" action="{{ route('admin.mitra.verifikasi.revisi', $mitra) }}" class="space-y-2">
                @csrf
                <label class="block text-sm font-medium">Minta revisi / dokumen tambahan</label>
                <textarea name="rejection_reason" rows="2" required
                          class="w-full px-3 py-2 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary text-sm"
                          placeholder="Dokumen / data apa yang perlu dilengkapi..."></textarea>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-medium">
                    Kirim Permintaan Revisi
                </button>
            </form>
        </div>
    @else
        <div class="p-4 rounded-xl bg-green-50 text-green-800 text-sm font-medium">
            Mitra ini sudah disetujui dan tampil di publik.
        </div>
    @endif
</div>
@endsection
