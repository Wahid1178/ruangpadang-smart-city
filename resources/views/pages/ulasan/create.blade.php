@extends('layouts.app')

@section('title', 'Beri Ulasan - ' . ($objek->title ?? $objek->nama ?? $objek->name ?? 'RuangPadang'))

@section('content')
@php
    $isEvent    = ($tipe === 'event');
    $objekTitle = $objek->title ?? $objek->nama ?? $objek->name ?? 'Agenda / Lokasi';

    if ($isEvent && Route::has('event.show')) {
        $backUrl = route('event.show', $objek->slug);
    } elseif ($tipe === 'kuliner' && Route::has('kuliner.show')) {
        $backUrl = route('kuliner.show', $objek->id);
    } elseif ($tipe === 'wisata' && Route::has('destinasi.show')) {
        $backUrl = route('destinasi.show', $objek->id);
    } else {
        $backUrl = route('home');
    }

    $currentRating = old('rating', '');
    $currentIsi    = old('isi', '');
@endphp

<div class="relative w-full overflow-hidden">
    <div class="absolute -top-24 right-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-80 -left-16 w-80 h-80 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[820px] mx-auto px-5 sm:px-6 pt-6 pb-20 relative">

        <!-- Breadcrumb & Tombol Kembali -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary transition-colors inline-flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>Beranda</span>
                </a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <a class="hover:text-primary transition-colors truncate max-w-[180px] sm:max-w-xs" href="{{ $backUrl }}">
                    {{ $objekTitle }}
                </a>
                <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
                <span class="text-primary font-bold">Beri Ulasan</span>
            </nav>

            <a href="{{ $backUrl }}"
               class="inline-flex items-center gap-1.5 self-start sm:self-auto px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container-low border border-surface-container-highest/70 text-xs font-bold text-on-surface-variant hover:text-primary transition">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Card Utama Form Ulasan -->
        <div class="rounded-3xl bg-surface-container-lowest border border-surface-container-highest/60 shadow-sm p-6 sm:p-9 space-y-6">

            <div class="border-b border-surface-container pb-5">
                <div class="inline-flex items-center gap-1.5 text-amber-700 text-[11px] font-bold uppercase tracking-widest mb-1.5">
                    <span class="material-symbols-outlined text-[17px]">rate_review</span>
                    <span>{{ $isEvent ? 'Ulasan Peserta Terverifikasi Tiket' : 'Ulasan Pengunjung' }}</span>
                </div>
                <h1 class="font-headline-sm text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                    Beri Ulasan untuk {{ $objekTitle }}
                </h1>
                @if($isEvent)
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1.5">
                        Masukkan kode tiket/booking dan email pemesan yang terdaftar pada event ini. Setiap tiket hanya dapat mengirim 1 ulasan.
                    </p>
                @endif
            </div>

            <!-- Alert Error Session / Validasi -->
            @if(session('error'))
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[19px] text-red-600 shrink-0 mt-0.5">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm space-y-1">
                    <div class="font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[19px] text-red-600">warning</span>
                        <span>Periksa kembali isian ulasan Anda:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs sm:text-sm space-y-0.5 pl-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ulasan.store') }}" method="POST" novalidate class="space-y-5">
                @csrf
                <input type="hidden" name="ulasanable_id" value="{{ $objek->id }}">
                <input type="hidden" name="ulasanable_type" value="{{ get_class($objek) }}">
                <input type="hidden" name="tipe" value="{{ $tipe }}">

                @if($isEvent)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="ticket_code" class="block text-xs font-bold text-on-surface mb-1.5">
                                Kode Tiket / Kode Booking <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   id="ticket_code"
                                   name="ticket_code"
                                   value="{{ old('ticket_code') }}"
                                   placeholder="Contoh: TKT-XXXXXXXX atau RP-XXXXXX-XXXXXX"
                                   class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm font-mono text-on-surface focus:outline-none focus:border-primary">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-on-surface mb-1.5">
                                Email Pemesan <span class="text-red-600">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="email@contoh.com"
                                   class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface focus:outline-none focus:border-primary">
                        </div>
                    </div>
                @endif

                <!-- Rating (Bintang + Input Angka agar mudah diuji 1-5 maupun nilai batas) -->
                <div>
                    <label for="rating-input" class="block text-xs font-bold text-on-surface mb-2">
                        Rating Pengalaman (1 – 5 Bintang) <span class="text-red-600">*</span>
                    </label>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-1" id="star-picker">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                        data-star-value="{{ $i }}"
                                        class="star-btn p-1 rounded-lg hover:bg-amber-50 transition cursor-pointer"
                                        title="Beri {{ $i }} bintang">
                                    <span class="material-symbols-outlined text-[28px] {{ (is_numeric($currentRating) && (int)$currentRating >= $i) ? 'text-amber-500' : 'text-outline-variant' }}">star</span>
                                </button>
                            @endfor
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="number"
                                   id="rating-input"
                                   name="rating"
                                   value="{{ $currentRating }}"
                                   placeholder="1-5"
                                   class="w-20 h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm font-bold text-center text-on-surface focus:outline-none focus:border-primary">
                            <span class="text-xs text-on-surface-variant">skor (1–5)</span>
                        </div>
                    </div>
                </div>

                <!-- Judul Ulasan -->
                <div>
                    <label for="judul" class="block text-xs font-bold text-on-surface mb-1.5">
                        Judul Singkat {{ $isEvent ? '(Opsional)' : '*' }}
                    </label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           value="{{ old('judul') }}"
                           placeholder="Ringkasan pengalaman Anda"
                           class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface focus:outline-none focus:border-primary">
                </div>

                <!-- Komentar Ulasan (tanpa maxlength HTML agar validasi server 1000 vs 1001 karakter bekerja) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="isi-ulasan" class="block text-xs font-bold text-on-surface">
                            Komentar Ulasan <span class="text-red-600">*</span>
                        </label>
                        <span id="char-counter" class="text-[11px] font-semibold text-on-surface-variant">
                            {{ mb_strlen((string) $currentIsi) }} / 1.000 karakter
                        </span>
                    </div>
                    <textarea id="isi-ulasan"
                              name="isi"
                              rows="5"
                              placeholder="{{ $isEvent ? 'Tuliskan ulasan Anda tentang pelaksanaan event ini (maksimal 1.000 karakter)...' : 'Tuliskan ulasan lengkap minimal 50 karakter...' }}"
                              class="w-full p-3.5 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface leading-relaxed focus:outline-none focus:border-primary">{{ $currentIsi }}</textarea>
                </div>

                @if(! $isEvent)
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="waktu_kunjungan" class="block text-xs font-bold text-on-surface mb-1.5">Waktu Kunjungan</label>
                            <input type="text" id="waktu_kunjungan" name="waktu_kunjungan" value="{{ old('waktu_kunjungan') }}"
                                   placeholder="Misal: Desember 2026"
                                   class="w-full h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface">
                        </div>
                        <div>
                            <label for="pengeluaran" class="block text-xs font-bold text-on-surface mb-1.5">Kisaran Pengeluaran</label>
                            <select id="pengeluaran" name="pengeluaran" class="w-full h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface">
                                <option value="">Pilih...</option>
                                <option value="kurang_25k" {{ old('pengeluaran') === 'kurang_25k' ? 'selected' : '' }}>&lt; Rp 25.000</option>
                                <option value="25k_50k" {{ old('pengeluaran') === '25k_50k' ? 'selected' : '' }}>Rp 25.000 – 50.000</option>
                                <option value="50k_100k" {{ old('pengeluaran') === '50k_100k' ? 'selected' : '' }}>Rp 50.000 – 100.000</option>
                                <option value="lebih_100k" {{ old('pengeluaran') === 'lebih_100k' ? 'selected' : '' }}>&gt; Rp 100.000</option>
                            </select>
                        </div>
                        <div>
                            <label for="rombongan" class="block text-xs font-bold text-on-surface mb-1.5">Rombongan</label>
                            <select id="rombongan" name="rombongan" class="w-full h-10 px-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-sm text-on-surface">
                                <option value="">Pilih...</option>
                                <option value="solo" {{ old('rombongan') === 'solo' ? 'selected' : '' }}>Solo</option>
                                <option value="pasangan" {{ old('rombongan') === 'pasangan' ? 'selected' : '' }}>Pasangan</option>
                                <option value="keluarga" {{ old('rombongan') === 'keluarga' ? 'selected' : '' }}>Keluarga</option>
                                <option value="komunitas" {{ old('rombongan') === 'komunitas' ? 'selected' : '' }}>Komunitas</option>
                                <option value="dinas" {{ old('rombongan') === 'dinas' ? 'selected' : '' }}>Dinas</option>
                            </select>
                        </div>
                    </div>
                @endif

                <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                    <a href="{{ $backUrl }}"
                       class="px-5 py-3 rounded-xl bg-surface-container hover:bg-surface-container-highest text-on-surface text-sm font-bold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-sm font-bold shadow-sm transition cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        <span>Kirim Ulasan</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ratingInput = document.getElementById('rating-input');
    const starBtns    = document.querySelectorAll('.star-btn');
    const isiTextarea = document.getElementById('isi-ulasan');
    const charCounter = document.getElementById('char-counter');

    const paintStars = (val) => {
        const num = parseInt(val, 10);
        starBtns.forEach((btn) => {
            const starVal = parseInt(btn.getAttribute('data-star-value'), 10);
            const icon    = btn.querySelector('.material-symbols-outlined');
            if (!isNaN(num) && num >= starVal) {
                icon.classList.remove('text-outline-variant');
                icon.classList.add('text-amber-500');
            } else {
                icon.classList.remove('text-amber-500');
                icon.classList.add('text-outline-variant');
            }
        });
    };

    starBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = btn.getAttribute('data-star-value');
            ratingInput.value = val;
            paintStars(val);
        });
    });

    if (ratingInput) {
        ratingInput.addEventListener('input', () => paintStars(ratingInput.value));
    }

    if (isiTextarea && charCounter) {
        const updateCount = () => {
            const len = Array.from(isiTextarea.value).length;
            charCounter.textContent = `${len.toLocaleString('id-ID')} / 1.000 karakter`;
            if (len > 1000) {
                charCounter.className = 'text-[11px] font-bold text-red-600';
            } else {
                charCounter.className = 'text-[11px] font-semibold text-on-surface-variant';
            }
        };
        isiTextarea.addEventListener('input', updateCount);
        updateCount();
    }
});
</script>
@endsection
