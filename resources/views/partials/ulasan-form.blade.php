{{-- Formulir ulasan Wisata/Kuliner. $action (url store), $ulasanSaya, $min (karakter minimal), $jenisLabel --}}
@php $peranPengulas = \App\Http\Controllers\UlasanWisataController::PERAN_PENGULAS; @endphp
<div class="rounded-2xl bg-surface-container-low p-5 sm:p-6">
@auth
    @if (in_array(strtolower((string) auth()->user()->role), $peranPengulas, true))
        @if ($ulasanSaya)
            <div class="flex items-center justify-between gap-3">
                <p class="font-title-md text-title-md font-bold text-on-surface flex items-center gap-2">
                    Ulasan Anda
                    @if ($ulasanSaya->status === 'disembunyikan')
                        <span class="badge badge-disembunyikan">Disembunyikan admin</span>
                    @endif
                </p>
                <form method="POST" action="{{ route('wisata.ulasan.destroy', $ulasanSaya) }}" data-confirm="Hapus ulasan Anda?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-ghost btn-xs text-error"><span class="material-symbols-outlined text-[16px]">delete</span> Hapus</button>
                </form>
            </div>
            <form method="POST" action="{{ route('wisata.ulasan.update', $ulasanSaya) }}" class="mt-4 space-y-3">
                @csrf @method('PUT')
                @include('partials.star-input', ['value' => old('rating', $ulasanSaya->rating)])
                <textarea name="komentar" rows="3" class="input" minlength="{{ $min }}" maxlength="1000" required aria-label="Isi ulasan">{{ old('komentar', $ulasanSaya->komentar) }}</textarea>
                @error('komentar')<p class="error">{{ $message }}</p>@enderror
                <button type="submit" class="btn-primary btn-sm">Simpan perubahan</button>
            </form>
        @else
            <form method="POST" action="{{ $action }}" class="space-y-4">
                @csrf
                <p class="font-title-md text-title-md font-bold text-on-surface">Tulis ulasan untuk {{ $jenisLabel }}</p>
                @include('partials.star-input', ['value' => old('rating')])
                @error('rating')<p class="error">{{ $message }}</p>@enderror
                <textarea name="komentar" rows="4" class="input" minlength="{{ $min }}" maxlength="1000" required aria-label="Isi ulasan"
                          placeholder="Ceritakan pengalaman Anda (minimal {{ $min }} karakter)…">{{ old('komentar') }}</textarea>
                @error('komentar')<p class="error">{{ $message }}</p>@enderror
                <button type="submit" class="btn-primary"><span class="material-symbols-outlined text-[18px]">send</span> Kirim ulasan</button>
            </form>
        @endif
    @else
        <p class="text-sm text-on-surface-variant flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">info</span>Ulasan hanya dapat diberikan oleh akun pengunjung / wisatawan.</p>
    @endif
@else
    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-on-surface-variant">Pernah berkunjung? Bagikan pengalaman Anda untuk pengunjung berikutnya.</p>
        <a href="{{ route('login') }}" class="btn-primary btn-sm shrink-0">Masuk untuk memberi ulasan</a>
    </div>
@endauth
</div>
