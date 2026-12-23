@extends('layouts.app')
@section('title', 'Data Pemesan Tiket')

@section('content')
<section class="w-full bg-surface py-10">
    <div class="max-w-3xl mx-auto px-6">
        @include('pages.checkout.retribusi._langkah', ['aktif' => 2])
        <form method="POST" action="{{ route('retribusi.step2.store') }}" class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm space-y-4">
            @csrf
            <h1 class="font-headline-sm text-headline-sm font-bold">Data pemesan</h1>
            <p class="text-sm text-on-surface-variant">{{ $checkout['destinasi_nama'] }} · {{ $checkout['quantity'] }} tiket · Rp{{ number_format($checkout['total'], 0, ',', '.') }}</p>
            @php $p = $checkout['pemesan'] ?? []; @endphp
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="label" for="nama">Nama lengkap</label><input id="nama" name="nama" class="input" required value="{{ old('nama', $p['nama'] ?? auth()->user()->name ?? '') }}">@error('nama')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="label" for="nik">NIK (16 digit)</label><input id="nik" name="nik" class="input" required inputmode="numeric" maxlength="16" value="{{ old('nik', $p['nik'] ?? '') }}">@error('nik')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="label" for="email">Email</label><input id="email" name="email" type="email" class="input" required value="{{ old('email', $p['email'] ?? auth()->user()->email ?? '') }}">@error('email')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="label" for="phone">No. HP</label><input id="phone" name="phone" class="input" required value="{{ old('phone', $p['phone'] ?? '') }}">@error('phone')<p class="error">{{ $message }}</p>@enderror</div>
            </div>
            <div class="flex gap-2"><button class="btn-primary">Lanjut ke pembayaran</button><a href="{{ route('retribusi.step1', $checkout['destinasi_slug']) }}" class="btn-ghost">Kembali</a></div>
        </form>
    </div>
</section>
@endsection
