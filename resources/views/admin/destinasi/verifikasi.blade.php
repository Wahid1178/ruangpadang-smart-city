@extends('layouts.dashboard')

@section('title', 'Verifikasi Destinasi')

@section('content')
<div class="space-y-6">
    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm flex items-center justify-between gap-4">
        <div>
            <h1 class="font-jakarta text-2xl font-bold text-on-surface">Verifikasi Pengajuan Destinasi</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Tinjau kelengkapan data, foto, dan lokasi peta sebelum dipublikasikan.</p>
        </div>
        @if (Route::has('admin.destinasi.index'))
            <a href="{{ route('admin.destinasi.index') }}"
               class="px-4 py-2 rounded-lg border border-outline-variant hover:bg-surface-container text-sm font-semibold text-on-surface transition">
                Kembali ke Daftar
            </a>
        @endif
    </div>

    @if ($antrian->isEmpty())
        <div class="bg-surface-container-lowest rounded-xl p-12 text-center shadow-sm">
            <span class="material-symbols-outlined text-[40px] text-emerald-600">task_alt</span>
            <p class="mt-2 font-jakarta text-lg font-semibold text-on-surface">Tidak ada destinasi yang menunggu verifikasi.</p>
        </div>
    @endif

    <div class="space-y-6">
        @foreach ($antrian as $d)
            <div class="bg-surface-container-lowest rounded-xl shadow-sm grid gap-6 p-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-secondary-fixed text-on-secondary-fixed">Menunggu</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container text-on-surface">{{ $d->kategori->nama ?? '-' }}</span>
                        <span class="text-xs text-on-surface-variant">
                            Diajukan {{ $d->pengelola->name ?? '-' }} · {{ optional($d->updated_at)->diffForHumans() }}
                        </span>
                    </div>

                    <h2 class="font-jakarta text-2xl font-bold text-on-surface">{{ $d->nama }}</h2>
                    <p class="text-sm leading-relaxed text-on-surface-variant">{{ $d->deskripsi }}</p>

                    <dl class="grid gap-3 text-sm sm:grid-cols-2 pt-2 border-t border-outline-variant/30">
                        <div>
                            <dt class="text-xs text-on-surface-variant">Alamat</dt>
                            <dd class="font-medium text-on-surface">{{ $d->alamat }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-on-surface-variant">Koordinat</dt>
                            <dd class="font-mono text-xs text-on-surface">{{ $d->latitude }}, {{ $d->longitude }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-on-surface-variant">Jam Operasional</dt>
                            <dd class="font-medium text-on-surface">{{ $d->jam_operasional ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-on-surface-variant">Harga / Kontak</dt>
                            <dd class="font-medium text-on-surface">{{ $d->harga_tiket ?: '-' }} · {{ $d->kontak ?: '-' }}</dd>
                        </div>
                    </dl>

                    @if (!empty($d->foto) && $d->foto->isNotEmpty())
                        <div class="pt-2 flex gap-2 overflow-x-auto">
                            @foreach ($d->foto as $f)
                                <img src="{{ $f->url }}" class="h-20 w-28 shrink-0 rounded-lg object-cover border border-outline-variant/30" alt="">
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="space-y-3">
                    <div class="h-48 overflow-hidden rounded-lg border border-outline-variant/40 bg-surface-container-low"
                         data-map-view
                         data-zoom="15"
                         data-markers="{{ json_encode([['lat' => $d->latitude, 'lng' => $d->longitude, 'nama' => $d->nama, 'jenis' => 'wisata']]) }}">
                    </div>

                    @if (Route::has('admin.destinasi.setujui'))
                        <form method="POST" action="{{ route('admin.destinasi.setujui', $d) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition">
                                Setujui &amp; Publikasikan
                            </button>
                        </form>
                    @endif

                    @if (Route::has('admin.destinasi.tolak'))
                        <form method="POST" action="{{ route('admin.destinasi.tolak', $d) }}" class="space-y-2">
                            @csrf
                            <textarea name="catatan_verifikasi" rows="2" required minlength="5"
                                      placeholder="Catatan penolakan (wajib)..."
                                      class="w-full p-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-lg bg-error hover:opacity-95 text-on-error text-sm font-semibold transition">
                                Tolak
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
