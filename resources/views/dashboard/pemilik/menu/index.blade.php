
@extends('layouts.dashboard')

@section('title', 'Kelola Menu - ' . $usaha->nama)

@section('content')
<div class="menu-container">

    <a href="{{ route('pemilik.usaha.kelola', $usaha->id) }}" class="btn-kembali">
        &larr; Kembali ke Pengelolaan Usaha
    </a>

    <div class="menu-header">
        <h1>Kelola Menu</h1>
        <p>{{ $usaha->nama }}</p>
    </div>

    @if(session('sukses'))
        <div class="pesan-sukses">{{ session('sukses') }}</div>
    @endif

    @if($errors->any())
        <div class="pesan-error">
            Periksa kembali data yang kamu masukkan.
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="menu-panel">
        <div class="panel-heading">
            <h2>Daftar Menu Usaha</h2>
            <a href="{{ route('pemilik.menu.create', $usaha->id) }}" class="btn-tambah">
                + Tambah Menu
            </a>
        </div>

        @forelse($menus as $menu)
            <div class="menu-item">
                <div class="menu-detail">
                    <h3>{{ $menu->nama }}</h3>
                    <p>{{ $menu->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                    <strong>Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong>

                    <p class="status">
                        Status:
                        <span class="status-{{ $menu->status }}">
                            {{ ucfirst($menu->status) }}
                        </span>
                    </p>

                    @if($menu->catatan_admin)
                        <p class="catatan">
                            Catatan Admin: {{ $menu->catatan_admin }}
                        </p>
                    @endif
                </div>

                <div class="menu-actions">
                    <a href="{{ route('pemilik.menu.edit', [$usaha->id, $menu->id]) }}"
                       class="btn-edit">Edit</a>

                    <form action="{{ route('pemilik.menu.destroy', [$usaha->id, $menu->id]) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Belum ada menu untuk usaha ini. Silakan tambahkan menu pertama.</p>
        @endforelse
    </div>
</div>

<style>
.menu-container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 15px;
}
.btn-kembali {
    display: inline-block;
    margin-bottom: 20px;
    color: #690000;
    text-decoration: none;
}
.menu-header {
    background: #690000;
    color: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 20px;
}
.menu-header h1 { color: white; margin: 0 0 8px; }
.menu-header p { margin: 0; }
.menu-panel {
    background: white;
    border: 1px solid #eadede;
    border-radius: 12px;
    padding: 22px;
}
.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}
.panel-heading h2 { color: #690000; }
.btn-tambah, .btn-edit, .btn-hapus {
    display: inline-block;
    border: 0;
    padding: 9px 15px;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
}
.btn-tambah, .btn-edit {
    background: #690000;
    color: white;
}
.btn-hapus {
    background: #b42318;
    color: white;
}
.menu-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 18px 0;
    border-bottom: 1px solid #eee;
}
.menu-detail h3 { color: #690000; margin: 0 0 8px; }
.menu-detail p { margin: 6px 0; }
.menu-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.status-menunggu { color: #a66a00; }
.status-disetujui { color: #16803c; }
.status-ditolak { color: #b42318; }
.catatan { color: #b42318; }
.pesan-sukses, .pesan-error {
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.pesan-sukses { background: #e5f7e9; color: #176b2c; }
.pesan-error { background: #fde8e7; color: #a12622; }
@media(max-width:600px) {
    .menu-item { align-items: flex-start; flex-direction: column; }
}
</style>
@endsection
