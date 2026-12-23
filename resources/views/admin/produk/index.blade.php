@extends('layouts.dashboard')

@section('title', 'Manajemen Menu Mitra')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Manajemen Menu Mitra</h1>
        <p class="text-sm text-on-surface-variant">Kelola semua menu yang ditambahkan oleh mitra</p>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter --}}
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('admin.produk.index') }}"
           class="px-4 py-1.5 rounded-full text-sm font-medium {{ ($status ?? 'all') === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-container hover:opacity-80' }}">
            Semua
        </a>
        <a href="{{ route('admin.produk.index', ['status' => 'available']) }}"
           class="px-4 py-1.5 rounded-full text-sm font-medium {{ ($status ?? '') === 'available' ? 'bg-green-600 text-white' : 'bg-surface-container hover:opacity-80' }}">
            Tersedia
        </a>
        <a href="{{ route('admin.produk.index', ['status' => 'unavailable']) }}"
           class="px-4 py-1.5 rounded-full text-sm font-medium {{ ($status ?? '') === 'unavailable' ? 'bg-red-600 text-white' : 'bg-surface-container hover:opacity-80' }}">
            Tidak Tersedia
        </a>
    </div>

    {{-- Stats --}}
    @isset($stats)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm">
            <p class="text-sm text-on-surface-variant">Total Menu</p>
            <p class="text-2xl font-bold mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm">
            <p class="text-sm text-on-surface-variant">Tersedia</p>
            <p class="text-2xl font-bold mt-1 text-green-600">{{ $stats['available'] }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm">
            <p class="text-sm text-on-surface-variant">Tidak Tersedia</p>
            <p class="text-2xl font-bold mt-1 text-red-600">{{ $stats['unavailable'] }}</p>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-4 shadow-sm">
            <p class="text-sm text-on-surface-variant">Signature</p>
            <p class="text-2xl font-bold mt-1 text-amber-600">{{ $stats['signature'] }}</p>
        </div>
    </div>
    @endisset

    {{-- Tabel --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-surface-container-low text-left">
                    <tr>
                        <th class="px-5 py-3 font-medium">Menu</th>
                        <th class="px-5 py-3 font-medium">Harga</th>
                        <th class="px-5 py-3 font-medium">Stok</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Mitra</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container">
                    @forelse($products as $product)
                        <tr class="hover:bg-surface-container-low/50 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/' . $product->image_path) }}"
                                             alt="{{ $product->name }}"
                                             class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0">
                                            <span class="text-xs text-on-surface-variant">No Img</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium truncate">
                                            {{ $product->name }}
                                            @if($product->is_signature)
                                                <span class="ml-1 text-xs text-amber-600">★</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-on-surface-variant truncate">
                                            {{ $product->category ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $product->stock ?? 0 }}
                            </td>
                            <td class="px-5 py-4">
                                @if($product->is_available)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                {{ $product->mitra->name ?? $product->mitra->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.produk.show', $product) }}"
                                       class="px-3 py-1.5 rounded-lg bg-surface-container text-xs font-medium hover:opacity-80">
                                        Lihat
                                    </a>

                                    <form action="{{ route('admin.produk.toggle', $product) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $product->is_available ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $product->is_available ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.produk.destroy', $product) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Yakin hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-medium hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-on-surface-variant">
                                Belum ada menu dari mitra.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="px-5 py-4 border-t border-surface-container">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
