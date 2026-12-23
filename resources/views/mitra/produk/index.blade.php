@extends('layouts.dashboard')

@section('title', 'Manajemen Produk & Stok')

@section('content')
<div class="flex flex-col w-full gap-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 text-green-800 border border-green-200 flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-1">
                <a href="{{ route('mitra.dashboard') }}" class="hover:text-primary">Dasbor Mitra</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-primary font-semibold">Manajemen Menu</span>
            </div>
            <h1 class="text-2xl font-bold">Manajemen Menu & Stok</h1>
            <p class="text-sm text-on-surface-variant mt-1">{{ $mitra->business_name ?? 'Gerai Anda' }}</p>
        </div>
        <a href="{{ route('mitra.produk.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary font-medium shadow-sm hover:opacity-90">
            <span class="material-symbols-outlined text-[20px]">add_circle</span>
            Tambah Menu Baru
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Total Menu</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Tersedia</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['available'] }}</p>
        </div>
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Stok Menipis</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['low'] }}</p>
        </div>
        <div class="p-4 rounded-xl bg-surface-container-lowest shadow-sm">
            <p class="text-xs uppercase text-on-surface-variant">Habis / Nonaktif</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['out'] }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="bg-surface-container-lowest p-4 rounded-xl shadow-sm flex flex-col sm:flex-row gap-3 items-center">
        <div class="relative flex-1 w-full">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama menu / SKU..."
                   class="w-full pl-10 pr-4 py-2 rounded-lg bg-surface-container-low border-0 focus:ring-2 focus:ring-primary">
        </div>
        <select name="category" class="px-3 py-2 rounded-lg bg-surface-container-low border-0">
            <option value="all">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="stock" class="px-3 py-2 rounded-lg bg-surface-container-low border-0">
            <option value="all" @selected($stock === 'all')>Semua Stok</option>
            <option value="ready" @selected($stock === 'ready')>Tersedia Banyak</option>
            <option value="low" @selected($stock === 'low')>Stok Menipis</option>
            <option value="out" @selected($stock === 'out')>Habis / Nonaktif</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-medium">Filter</button>
    </form>

    {{-- List Produk --}}
    <div class="flex flex-col gap-3">
        @forelse($products as $product)
            <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4
                {{ !$product->is_available || $product->stock <= 0 ? 'opacity-75' : '' }}">

                <div class="flex items-start sm:items-center gap-4 min-w-0">
                    <div class="w-20 h-20 rounded-lg overflow-hidden bg-surface-container shrink-0">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover" alt="">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-outline">
                                <span class="material-symbols-outlined text-[28px]">restaurant</span>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            @if($product->is_signature)
                                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-xs font-medium">Signature</span>
                            @endif
                            @if($product->category)
                                <span class="px-2 py-0.5 rounded-full bg-surface-container-low text-xs">{{ $product->category }}</span>
                            @endif
                            @if($product->sku)
                                <span class="text-xs text-on-surface-variant">{{ $product->sku }}</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-on-surface truncate">{{ $product->name }}</h3>
                        <p class="text-sm text-on-surface-variant line-clamp-1">{{ Str::limit($product->description, 80) }}</p>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if($product->stock <= 0 || !$product->is_available)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-700">Habis / Nonaktif</span>
                            @elseif($product->stock <= 10)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Sisa {{ $product->stock }}</span>
                            @else
                                <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Tersedia ({{ $product->stock }})</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    {{-- Toggle --}}
                    <form method="POST" action="{{ route('mitra.produk.toggle', $product) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="flex flex-col items-end gap-0.5" title="Ubah ketersediaan">
                            <div class="w-11 h-6 rounded-full relative transition-colors
                                {{ $product->is_available ? 'bg-primary' : 'bg-surface-container-high' }}">
                                <span class="absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition-all
                                    {{ $product->is_available ? 'left-5' : 'left-0.5' }}"></span>
                            </div>
                            <span class="text-[10px] {{ $product->is_available ? 'text-primary' : 'text-outline' }}">
                                {{ $product->is_available ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </button>
                    </form>

                    <a href="{{ route('mitra.produk.edit', $product) }}"
                       class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high" title="Edit">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </a>

                    <form method="POST" action="{{ route('mitra.produk.destroy', $product) }}"
                          onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg bg-surface-container-low hover:bg-red-50 text-on-surface-variant hover:text-red-600" title="Hapus">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 rounded-xl bg-surface-container-lowest text-center text-on-surface-variant">
                Belum ada menu. Klik <strong>Tambah Menu Baru</strong> untuk mulai.
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
