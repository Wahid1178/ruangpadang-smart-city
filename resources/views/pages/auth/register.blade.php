@extends('layouts.app')

@section('title', 'Daftar Akun Warga - RuangPadang')

@section('content')
<main class="w-full pt-20 bg-surface min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-margin py-6 lg:py-10 w-full">

        <!-- Breadcrumb -->
        <div class="flex items-center justify-between gap-4 mb-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>Beranda</span>
                </a>
                <span class="text-outline-variant">/</span>
                <span class="text-primary font-bold">Daftar Akun Warga &amp; Wisatawan</span>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- KOLOM KIRI (5 kolom) -->
            <div class="lg:col-span-5 relative flex flex-col justify-between overflow-hidden rounded-2xl bg-primary-container p-6 sm:p-8 lg:p-10 text-on-primary shadow-xl">
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, #ffffff 1px, transparent 0); background-size: 24px 24px;"></div>

                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-on-primary/15 backdrop-blur-md mb-6 border border-on-primary/20">
                        <span class="material-symbols-outlined text-secondary-fixed text-[18px]">person_add</span>
                        <span class="font-label-caps text-label-caps text-secondary-fixed uppercase tracking-wider">Registrasi Wisatawan &amp; Warga</span>
                    </div>

                    <h1 class="font-headline-xl text-headline-xl text-on-primary tracking-tight font-bold mb-3 leading-tight">
                        Mulai Jelajahi Kota Padang dengan Satu Akun
                    </h1>
                    <p class="font-body-md text-body-md text-on-primary/85 mb-8 leading-relaxed">
                        Daftarkan akun pribadi Anda untuk memesan tiket event budaya, membayar retribusi wisata, dan menyampaikan aspirasi warga.
                    </p>

                    @if (Route::has('mitra.register'))
                    <div class="p-4 rounded-xl bg-on-primary/10 border border-on-primary/15">
                        <p class="font-title-md text-title-md text-on-primary font-bold mb-1">Ingin Mendaftarkan Usaha / UMKM?</p>
                        <p class="font-body-sm text-body-sm text-on-primary/80 mb-3">
                            Gunakan formulir pendaftaran khusus mitra agar usaha Anda dapat diverifikasi oleh admin.
                        </p>
                        <a href="{{ route('mitra.register') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-secondary text-on-secondary font-label-md font-bold hover:opacity-90 transition">
                            <span>Ke Pendaftaran Mitra</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                    @endif
                </div>

                <div class="relative z-10 mt-8 pt-4 border-t border-on-primary/15 text-xs text-on-primary/75">
                    RuangPadang • Pendaftaran Akun Publik Gratis
                </div>
            </div>

            <!-- KOLOM KANAN: Form Register Breeze (7 kolom) -->
            <div class="lg:col-span-7 flex flex-col justify-between bg-surface-container-lowest rounded-2xl p-6 sm:p-8 lg:p-10 shadow-sm">
                <div>
                    <div class="pb-6">
                        <span class="font-label-caps text-label-caps text-primary tracking-widest uppercase font-bold">Formulir Pendaftaran</span>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Buat Akun Baru</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi data diri berikut untuk membuat akun wisatawan/warga.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 p-4 rounded-xl bg-error-container text-on-error-container">
                            <ul class="list-disc list-inside font-body-sm text-body-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="space-y-4" method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nama Lengkap --}}
                        <div class="space-y-1.5">
                            <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="name">
                                Nama Lengkap
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[20px]">badge</span>
                                </div>
                                <input
                                    class="w-full pl-10 pr-4 py-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap Anda"
                                    required
                                    autofocus
                                    autocomplete="name"
                                />
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="space-y-1.5">
                            <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="email">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <input
                                    class="w-full pl-10 pr-4 py-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    autocomplete="username"
                                />
                            </div>
                        </div>

                        {{-- Password & Konfirmasi --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="password">
                                    Kata Sandi
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[20px]">key</span>
                                    </div>
                                    <input
                                        class="w-full pl-10 pr-10 py-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                        id="password"
                                        name="password"
                                        type="password"
                                        placeholder="Minimal 8 karakter"
                                        required
                                        autocomplete="new-password"
                                    />
                                    <button type="button" onclick="toggleRegPassword('password', 'reg-eye-1')"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-on-surface-variant hover:text-on-surface">
                                        <span class="material-symbols-outlined text-[18px]" id="reg-eye-1">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block font-label-lg text-label-lg text-on-surface font-semibold" for="password_confirmation">
                                    Konfirmasi Kata Sandi
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[20px]">lock_reset</span>
                                    </div>
                                    <input
                                        class="w-full pl-10 pr-10 py-3 rounded-xl bg-surface-container-low border border-surface-container-highest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        placeholder="Ulangi kata sandi"
                                        required
                                        autocomplete="new-password"
                                    />
                                    <button type="button" onclick="toggleRegPassword('password_confirmation', 'reg-eye-2')"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-on-surface-variant hover:text-on-surface">
                                        <span class="material-symbols-outlined text-[18px]" id="reg-eye-2">visibility</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3">
                            <button class="w-full py-3.5 px-6 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-headline-sm text-headline-sm transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 cursor-pointer group"
                                    type="submit">
                                <span>Daftar Sekarang</span>
                                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="pt-6 mt-6 border-t border-surface-container flex items-center justify-between gap-4">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Sudah memiliki akun?
                        <a class="font-label-lg text-label-lg text-primary font-bold hover:underline ml-1" href="{{ route('login') }}">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function toggleRegPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }
</script>
@endsection
