@extends('layouts.dashboard')

@section('title', 'Detail Menu')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.produk.index') }}" class="text-sm text-on-surface-variant hover:text-primary">
            ← Kembali
        </a>
        <h1 class="text-2xl font-bold mt-2">{{ $product->name }}</h1>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-surface-container flex items-center justify-center">
                        <span class="text-on-surface-variant">Tidak ada foto</span>
                    </div>
                @endif
            </div>

            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-semibold">Informasi Menu</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-on-surface-variant">Harga</p>
                        <p class="font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">Stok</p>
                        <p class="font-medium">{{ $product->stock ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">Kategori</p>
                        <p class="font-medium">{{ $product->category ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">SKU</p>
                        <p class="font-medium">{{ $product->sku ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">Status</p>
                        <p class="font-medium">
                            {{ $product->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">Signature</p>
                        <p class="font-medium">{{ $product->is_signature ? 'Ya' : 'Tidak' }}</p>
                    </div>
                </div>

                @if($product->description)
                    <div class="pt-4 border-t border-surface-container">
                        <p class="text-on-surface-variant text-sm mb-1">Deskripsi</p>
                        <p class="text-sm whitespace-pre-line">{{ $product->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 space-y-3">
                <h2 class="text-lg font-semibold">Aksi</h2>

                <form action="{{ route('admin.produk.toggle', $product) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-2.5 rounded-lg font-medium {{ $product->is_available ? 'bg-amber-100 text-amber-800' : 'bg-green-600 text-white' }}">
                        {{ $product->is_available ? 'Nonaktifkan Menu' : 'Aktifkan Menu' }}
                    </button>
                </form>

                <form action="{{ route('admin.produk.destroy', $product) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus menu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-2.5 rounded-lg bg-red-50 text-red-600 font-medium hover:bg-red-100">
                        Hapus Menu
                    </button>
                </form>
            </div>

            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold mb-3">Mitra</h2>
                @if($product->mitra)
                    <p class="font-medium">{{ $product->mitra->name ?? $product->mitra->nama ?? '-' }}</p>
                @else
                    <p class="text-sm text-on-surface-variant">-</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
