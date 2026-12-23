@extends('layouts.app')
@section('title', 'Tiket Masuk ' . $destinasi->nama)

@section('content')
<section class="w-full bg-surface py-10">
    <div class="max-w-3xl mx-auto px-6">
        @include('pages.checkout.retribusi._langkah', ['aktif' => 1])
        <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
            <img src="{{ $destinasi->sampul_url }}" alt="" class="h-48 w-full object-cover">
            <form method="POST" action="{{ route('retribusi.step1.store', $destinasi->slug) }}" class="p-6 space-y-4">
                @csrf
                <p class="kicker text-primary">E-Retribusi Tiket Masuk</p>
                <h1 class="font-headline-sm text-headline-sm font-bold">{{ $destinasi->nama }}</h1>
                <p class="text-sm text-on-surface-variant">{{ $destinasi->alamat }} · {{ $destinasi->jam_operasional ?: 'Jam operasional menyesuaikan' }}</p>
                <p class="text-sm">Harga resmi: <b>{{ $destinasi->harga_tiket }}</b> per orang</p>
                <div>
                    <label class="label" for="quantity">Jumlah tiket (maks. 20)</label>
                    <input id="quantity" name="quantity" type="number" min="1" max="20" value="{{ old('quantity', 1) }}" class="input !w-40" required data-harga="{{ $destinasi->harga_angka }}" oninput="document.getElementById('total').textContent = 'Rp' + ((parseInt(this.value) || 0) * this.dataset.harga).toLocaleString('id-ID')">
                    @error('quantity')<p class="error">{{ $message }}</p>@enderror
                </div>
                <p class="text-lg">Total: <b class="font-jakarta text-primary" id="total">Rp{{ number_format($destinasi->harga_angka, 0, ',', '.') }}</b></p>
                <div class="flex gap-2"><button class="btn-primary">Lanjut</button><a href="{{ route('wisata.show', $destinasi) }}" class="btn-ghost">Batal</a></div>
            </form>
        </div>
    </div>
</section>
@endsection
