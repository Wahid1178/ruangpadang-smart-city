@extends('layouts.app')

@section('title', 'Tulis Ulasan')

@section('content')
<div class="max-w-[1280px] w-full mx-auto px-6 lg:px-margin py-space-lg">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-body-sm text-on-surface-variant mb-space-md">
        <a href="{{ url('home') }}" class="hover:text-primary">Beranda</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface font-semibold">Tulis Ulasan</span>
    </nav>

    {{-- Header --}}
    <section class="relative mb-space-xl rounded-2xl bg-gradient-to-r from-surface-container-high via-surface-container to-surface-container-low p-8 lg:p-10">
        <div class="max-w-3xl flex flex-col gap-3">
            <span class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-secondary/15 text-secondary font-label-caps uppercase tracking-wider">
                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">award_star</span>
                Ulasan Terverifikasi & Komunitas
            </span>
            <h1 class="font-headline-xl text-primary font-bold">Bagikan Cerita & Pengalaman Anda</h1>
            <p class="font-body-lg text-on-surface-variant">Ulasan jujur Anda membantu wisatawan lain menemukan yang terbaik di Kota Padang.</p>
        </div>
    </section>

    @if (session('sukses'))
        <div class="mb-space-md p-4 rounded-xl bg-emerald-50 text-emerald-800 font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            {{ session('sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-space-md p-4 rounded-xl bg-red-50 text-error font-semibold">
            <p class="mb-1">Mohon periksa kembali isian Anda:</p>
            <ul class="list-disc pl-5 font-normal text-body-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ulasan.store') }}" method="POST" id="reviewForm" class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 sm:p-8 flex flex-col gap-space-xl">
        @csrf
        <input type="hidden" name="ulasanable_id" value="{{ $objek->id }}">
        <input type="hidden" name="ulasanable_type" value="{{ get_class($objek) }}">

        {{-- Bagian 1: Objek yang diulas --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-3.5 p-4 rounded-xl bg-surface-container-low">
            <img src="{{ $objek->foto_url ?? asset('images/placeholder.jpg') }}" class="w-16 h-16 rounded-xl object-cover shadow-xs">
            <div>
                <span class="font-title-md text-on-surface font-bold">{{ $objek->nama }}</span>
                @if (!empty($objek->alamat))
                    <p class="font-body-sm text-on-surface-variant flex items-center gap-1 mt-0.5">
                        <span class="material-symbols-outlined text-[14px] text-primary">location_on</span>
                        {{ $objek->alamat }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Bagian 2: Rating bintang (wajib diklik, tidak ada default) --}}
        <div class="flex flex-col gap-space-md">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold text-label-lg">1</span>
                <h2 class="font-headline-sm text-on-surface">Penilaian Kualitas & Kepuasan</h2>
            </div>
            <div class="p-6 rounded-2xl bg-surface-container-low flex flex-col items-center gap-2">
                <span class="font-label-caps uppercase text-secondary font-bold tracking-wider">Klik untuk memberi skor</span>
                <div class="flex items-center gap-1.5" id="starContainer">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" data-index="{{ $i }}"
                            class="star-btn text-surface-container-high text-[36px] hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[38px]">star</span>
                        </button>
                    @endfor
                </div>
                <span id="scoreLabel" class="font-body-md font-semibold text-on-surface-variant">Belum ada penilaian</span>
                <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating') }}">
            </div>
            @error('rating')
                <span class="text-error text-body-sm">{{ $message }}</span>
            @enderror
        </div>

        {{-- Bagian 3: Detail kunjungan --}}
        <div class="flex flex-col gap-space-md">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold text-label-lg">2</span>
                <h2 class="font-headline-sm text-on-surface">Detail Konteks Kunjungan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-2">
                    <label for="waktu_kunjungan" class="font-label-lg text-on-surface font-semibold">Kapan Anda berkunjung?</label>
                    <input type="month" name="waktu_kunjungan" id="waktu_kunjungan"
                        value="{{ old('waktu_kunjungan') }}"
                        max="{{ date('Y-m') }}"
                        class="w-full h-11 px-4 rounded-lg bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label-lg text-on-surface font-semibold">Estimasi pengeluaran per orang</label>
                    <div class="flex flex-wrap gap-2" id="pengeluaranGroup">
                        @php
                            $opsiPengeluaran = [
                                'kurang_25k' => '< Rp 25.000',
                                '25k_50k' => 'Rp 25k - 50k',
                                '50k_100k' => 'Rp 50k - 100k',
                                'lebih_100k' => '> Rp 100.000',
                            ];
                        @endphp
                        @foreach ($opsiPengeluaran as $value => $label)
                            <button type="button" data-value="{{ $value }}"
                                class="pill-btn px-3 py-2 rounded-lg bg-surface-container font-label-md text-on-surface-variant hover:bg-surface-container-high transition-colors {{ old('pengeluaran') === $value ? 'active bg-primary text-on-primary' : '' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="pengeluaran" id="pengeluaranInput" value="{{ old('pengeluaran') }}">
                </div>
            </div>

            <div class="flex flex-col gap-2 pt-2">
                <label class="font-label-lg text-on-surface font-semibold">Dengan siapa Anda berkunjung?</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5" id="rombonganGroup">
                    @php
                        $opsiRombongan = [
                            'keluarga' => ['family_restroom', 'Keluarga'],
                            'pasangan' => ['favorite', 'Pasangan'],
                            'solo' => ['person_pin_circle', 'Solo Traveler'],
                            'komunitas' => ['groups', 'Komunitas'],
                            'dinas' => ['work', 'Dinas / Bisnis'],
                        ];
                    @endphp
                    @foreach ($opsiRombongan as $value => [$icon, $label])
                        <button type="button" data-value="{{ $value }}"
                            class="pill-btn flex flex-col items-center justify-center p-3 rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all text-center {{ old('rombongan') === $value ? 'active bg-primary text-on-primary' : '' }}">
                            <span class="material-symbols-outlined text-[22px]">{{ $icon }}</span>
                            <span class="font-label-md mt-1">{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="rombongan" id="rombonganInput" value="{{ old('rombongan') }}">
            </div>
        </div>

        {{-- Bagian 4: Judul & isi ulasan (kosong, benar-benar diketik user) --}}
        <div class="flex flex-col gap-space-md">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold text-label-lg">3</span>
                <h2 class="font-headline-sm text-on-surface">Tulis Ulasan Anda</h2>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="judul" class="font-label-lg text-on-surface font-semibold">Judul Ulasan</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                    maxlength="150" required
                    placeholder="Ringkas pengalaman Anda dalam satu kalimat..."
                    class="w-full h-12 px-4 rounded-lg bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/20">
                @error('judul') <span class="text-error text-body-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between items-center">
                    <label for="isi" class="font-label-lg text-on-surface font-semibold">Ulasan Naratif Pengalaman</label>
                    <span id="charCounter" class="font-label-caps text-error font-bold">0 / minimal 50 karakter</span>
                </div>
                <textarea name="isi" id="isi" rows="6" required
                    placeholder="Ceritakan pengalaman Anda secara jujur: rasa, pelayanan, suasana, tips waktu berkunjung terbaik..."
                    class="w-full p-4 rounded-xl bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/20 leading-relaxed resize-y">{{ old('isi') }}</textarea>
                @error('isi') <span class="text-error text-body-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Bagian 5: Persetujuan --}}
        <div class="flex flex-col gap-2 p-5 rounded-2xl bg-surface-container-low">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" id="persetujuan" required class="mt-1 w-5 h-5 rounded accent-primary">
                <div class="flex flex-col">
                    <span class="font-title-md text-on-surface font-semibold">Integritas Ulasan Pengalaman Nyata</span>
                    <span class="font-body-sm text-on-surface-variant">Saya menyatakan ulasan ini murni berdasarkan kunjungan pribadi yang sebenarnya, tanpa afiliasi kepemilikan maupun finansial dengan pengelola tempat ini.</span>
                </div>
            </label>
        </div>

        {{-- Tombol kirim --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" id="submitBtn"
                class="px-7 py-3 rounded-xl bg-primary text-on-primary font-label-lg hover:bg-primary-container shadow-md transition-all flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <span>Kirim Ulasan Sekarang</span>
                <span class="material-symbols-outlined text-[18px]">send</span>
            </button>
        </div>
    </form>
</div>

<script>
    // Rating bintang
    const stars = document.querySelectorAll('#starContainer .star-btn');
    const ratingInput = document.getElementById('ratingInput');
    const scoreLabel = document.getElementById('scoreLabel');
    const labels = {1: 'Kurang', 2: 'Cukup', 3: 'Baik', 4: 'Sangat Baik', 5: 'Sangat Memuaskan'};

    function paintStars(value) {
        stars.forEach((btn, idx) => {
            btn.classList.toggle('text-secondary', idx < value);
            btn.classList.toggle('text-surface-container-high', idx >= value);
        });
    }

    stars.forEach(btn => {
        btn.addEventListener('click', () => {
            const val = parseInt(btn.dataset.index, 10);
            ratingInput.value = val;
            scoreLabel.textContent = val + '.0 / 5.0 — ' + labels[val];
            paintStars(val);
        });
    });
    if (ratingInput.value) paintStars(parseInt(ratingInput.value, 10));

    // Pill group generik (dipakai untuk pengeluaran & rombongan)
    function setupPillGroup(groupId, inputId) {
        const group = document.getElementById(groupId);
        const input = document.getElementById(inputId);
        group.querySelectorAll('.pill-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                group.querySelectorAll('.pill-btn').forEach(b => {
                    b.classList.remove('active', 'bg-primary', 'text-on-primary');
                    b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
                });
                btn.classList.add('active', 'bg-primary', 'text-on-primary');
                btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
                input.value = btn.dataset.value;
            });
        });
    }
    setupPillGroup('pengeluaranGroup', 'pengeluaranInput');
    setupPillGroup('rombonganGroup', 'rombonganInput');

    // Counter karakter isi ulasan
    const isiField = document.getElementById('isi');
    const charCounter = document.getElementById('charCounter');
    function updateCounter() {
        const len = isiField.value.length;
        charCounter.textContent = len + ' / minimal 50 karakter';
        charCounter.classList.toggle('text-error', len < 50);
        charCounter.classList.toggle('text-secondary', len >= 50);
    }
    isiField.addEventListener('input', updateCounter);
    updateCounter();

    // Validasi ringan sebelum submit: pastikan rating sudah dipilih
    document.getElementById('reviewForm').addEventListener('submit', function (e) {
        if (!ratingInput.value) {
            e.preventDefault();
            alert('Mohon berikan penilaian bintang terlebih dahulu.');
        }
    });
</script>
@endsection
