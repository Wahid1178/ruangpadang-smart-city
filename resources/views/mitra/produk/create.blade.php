@extends('layouts.dashboard')

@section('title', isset($product) ? 'Ubah Menu' : 'Tambah Menu Baru')

@php $product = $product ?? null; @endphp

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('mitra.produk.index') }}" class="text-sm text-on-surface-variant hover:text-primary">← Kembali</a>
        <h1 class="text-2xl font-bold mt-2">{{ $product ? 'Ubah Menu' : 'Tambah Menu Baru' }}</h1>
    </div>

    <form method="POST" action="{{ $product ? route('mitra.produk.update', $product) : route('mitra.produk.store') }}" enctype="multipart/form-data"
          class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-4">
        @csrf
        @if ($product) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium mb-1">Nama Menu *</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                   class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Harga (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" required min="0"
                       class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $product->category ?? '') }}" placeholder="Contoh: Lauk Ayam"
                       class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">SKU (opsional)</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
                       class="w-full px-4 py-2.5 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Foto Menu</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm">
        </div>

        <div class="flex items-center gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available ?? true)) class="w-4 h-4 accent-primary">
                <span class="text-sm">Tersedia di menu</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_signature" value="1" @checked(old('is_signature', $product->is_signature ?? false)) class="w-4 h-4 accent-primary">
                <span class="text-sm">Signature / Andalan</span>
            </label>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('mitra.produk.index') }}" class="px-4 py-2 rounded-lg bg-surface-container">Batal</a>
            <button type="submit" class="px-6 py-2 rounded-lg bg-primary text-on-primary font-medium">Simpan Menu</button>
        </div>
    </form>
</div>
@endsection
