
<div class="kartu kartu-form">
    <h1 class="judul-form">Tulis Ulasan</h1>
    <p class="meta">untuk {{ $usaha['nama'] }}</p>

    <p class="meta">
        Ulasan sebagai: <strong>{{ auth()->user()->name }}</strong>
    </p>

    @if ($errors->any())
        <div class="notifikasi">
            Ada data yang belum benar. Periksa kembali formulir di bawah.
        </div>
    @endif

    <form method="POST"
          action="{{ route('ulasan.store', $usaha['id']) }}"
          class="mt-16">
        @csrf

        <div class="form-grup">
            <label>Rating <span class="wajib">*</span></label>

            <div class="pilih-bintang">
                @for ($i = 5; $i >= 1; $i--)
                    <label class="bintang-opsi">
                        <input
                            type="radio"
                            name="rating"
                            value="{{ $i }}"
                            @checked(old('rating') == $i)
                        >
                        ★ {{ $i }}
                    </label>
                @endfor
            </div>

            @error('rating')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-grup">
            <label for="isi">
                Isi ulasan <span class="wajib">*</span>
            </label>

            <textarea
                name="isi"
                id="isi"
                rows="5"
                class="input input-area"
                placeholder="Ceritakan pengalaman Anda, minimal 20 karakter."
                required
            >{{ old('isi') }}</textarea>

            @error('isi')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="aksi">
            <a href="{{ route('usaha.detail', $usaha['id']) }}"
               class="btn btn-outline">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Kirim Ulasan
            </button>
        </div>
    </form>
</div>
