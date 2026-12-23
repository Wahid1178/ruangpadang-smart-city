@extends('layouts.dashboard')
@section('title', 'Persetujuan Menu Kuliner')

@section('content')
<div class="space-y-4">
    <p class="text-sm text-on-surface-variant">Menu baru atau yang diubah pemilik usaha tampil di halaman publik setelah disetujui.</p>
    @forelse ($menus as $menu)
        <div class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm grid gap-4 md:grid-cols-3">
            <div class="md:col-span-2 flex gap-4">
                <img src="{{ $menu->foto_url ?? optional($menu->usaha)->foto_url }}" alt="" class="h-24 w-28 shrink-0 rounded-xl object-cover">
                <div>
                    <h3 class="font-semibold text-on-surface">{{ $menu->nama }} <span class="font-jakarta font-extrabold text-primary">· {{ $menu->harga_label }}</span></h3>
                    <p class="text-sm text-on-surface-variant">
                        Usaha: @if ($menu->usaha)<a href="{{ route('kuliner.show', $menu->usaha_id) }}" target="_blank" class="text-primary hover:underline">{{ $menu->usaha->nama }}</a>@else — @endif
                        @if ($menu->makananKhas) · Makanan khas: {{ $menu->makananKhas->nama }}@endif
                    </p>
                    <p class="mt-1 text-sm text-on-surface-variant">{{ $menu->deskripsi ?: 'Tanpa deskripsi.' }}</p>
                    <span class="badge badge-menunggu mt-2">Menunggu</span>
                </div>
            </div>
            <div class="space-y-2">
                <form method="POST" action="{{ route('admin.menu.setujui', $menu->id) }}" data-confirm="Setujui menu {{ $menu->nama }}?">
                    @csrf @method('PATCH')
                    <button class="btn-success w-full">Setujui</button>
                </form>
                <form method="POST" action="{{ route('admin.menu.tolak', $menu->id) }}" class="space-y-2">
                    @csrf @method('PATCH')
                    <textarea name="catatan_admin" rows="2" class="input" placeholder="Alasan penolakan…" required></textarea>
                    <button class="btn-danger w-full">Tolak</button>
                </form>
            </div>
        </div>
    @empty
        <div class="rounded-2xl bg-surface-container-lowest p-12 text-center shadow-sm">
            <span class="material-symbols-outlined text-4xl text-emerald-600">task_alt</span>
            <p class="mt-2 font-semibold">Tidak ada menu yang menunggu persetujuan.</p>
        </div>
    @endforelse
    {{ $menus->links() }}
</div>
@endsection
