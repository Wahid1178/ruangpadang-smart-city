@extends('layouts.dashboard')
@section('title', 'Kelola Pengguna & Akun')

@section('content')
<div class="space-y-6">
    {{-- Ringkasan per peran --}}
    <div class="grid gap-3 sm:grid-cols-3 xl:grid-cols-6">
        <a href="{{ route('admin.pengguna') }}" class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm hover:shadow-md {{ request('role') ? '' : 'ring-2 ring-primary' }}">
            <p class="font-jakarta text-2xl font-extrabold">{{ $jumlah->sum() }}</p><p class="text-xs text-on-surface-variant">Semua akun</p>
        </a>
        @foreach ($peran as $k => $l)
            <a href="{{ route('admin.pengguna', ['role' => $k]) }}" class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm hover:shadow-md {{ request('role') === $k ? 'ring-2 ring-primary' : '' }}">
                <p class="font-jakarta text-2xl font-extrabold">{{ $jumlah[$k] ?? 0 }}</p><p class="text-xs text-on-surface-variant">{{ $l }}</p>
            </a>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        {{-- Tambah akun --}}
        <form method="POST" action="{{ route('admin.pengguna.store') }}" class="panel h-fit space-y-3 p-6" id="form-akun">
            @csrf
            <h2 class="font-title-md text-title-md font-bold">Buat akun</h2>
            <div><label class="label" for="name">Nama *</label><input id="name" name="name" class="input" required value="{{ old('name') }}"></div>
            <div><label class="label" for="email">Email *</label><input id="email" name="email" type="email" class="input" required value="{{ old('email') }}"></div>
            <div><label class="label" for="role">Peran *</label>
                <select id="role" name="role" class="input" onchange="document.getElementById('blok-destinasi').hidden = this.value !== 'pengelola'">
                    @foreach ($peran as $k => $l)<option value="{{ $k }}" @selected(old('role', 'pengelola') === $k)>{{ $l }}</option>@endforeach
                </select></div>
            <div><label class="label" for="password">Kata sandi awal *</label><input id="password" name="password" type="text" class="input" required minlength="8" autocomplete="new-password" placeholder="min. 8 karakter"></div>
            <div id="blok-destinasi" @if (old('role', 'pengelola') !== 'pengelola') hidden @endif>
                <label class="label">Tautkan destinasi (opsional)</label>
                @if ($destinasiTanpaPengelola->isEmpty())
                    <p class="hint">Semua destinasi sudah punya pengelola.</p>
                @else
                    <div class="max-h-40 space-y-1 overflow-y-auto rounded-lg border border-outline-variant/40 p-2 text-sm">
                        @foreach ($destinasiTanpaPengelola as $d)
                            <label class="flex items-center gap-2"><input type="checkbox" name="destinasi_ids[]" value="{{ $d->id }}" class="accent-primary"> {{ $d->nama }}</label>
                        @endforeach
                    </div>
                @endif
            </div>
            <button class="btn-primary w-full">Buat akun</button>
        </form>

        {{-- Daftar akun --}}
        <div class="xl:col-span-2 space-y-3">
            <form method="GET" class="flex flex-wrap gap-2">
                <input name="cari" value="{{ request('cari') }}" class="input flex-1 min-w-48" placeholder="Cari nama atau email…">
                <select name="role" class="input !w-52"><option value="">Semua peran</option>@foreach ($peran as $k => $l)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $l }}</option>@endforeach</select>
                <button class="btn-primary btn-sm">Cari</button>
            </form>
            <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-x-auto">
                <table class="rp-table">
                    <thead><tr><th>Pengguna</th><th>Peran</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($pengguna as $p)
                        @php $diriSendiri = $p->id === auth()->id(); @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-on-primary font-bold">{{ strtoupper(mb_substr($p->name, 0, 1)) }}</span>
                                    <div class="min-w-0"><b class="block truncate">{{ $p->name }} @if ($diriSendiri)<span class="badge badge-netral">Anda</span>@endif</b>
                                        <span class="meta">{{ $p->email }} · sejak {{ $p->created_at?->format('d M Y') }}
                                            @if ($p->role === 'pengelola') · {{ $p->destinasi_dikelola_count }} destinasi @endif</span></div>
                                </div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.pengguna.role', $p->id) }}" class="flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="role" class="input !py-1.5 !w-44" @disabled($diriSendiri) aria-label="Peran {{ $p->name }}">
                                        @foreach ($peran as $k => $l)<option value="{{ $k }}" @selected($p->role === $k)>{{ $l }}</option>@endforeach
                                    </select>
                                    @unless ($diriSendiri)<button class="btn-outline btn-xs">Ubah</button>@endunless
                                </form>
                            </td>
                            <td><span class="badge {{ $p->is_active ? 'badge-disetujui' : 'badge-ditolak' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-right whitespace-nowrap">
                                @unless ($diriSendiri)
                                    <form method="POST" action="{{ route('admin.pengguna.aktif', $p->id) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button class="btn-ghost btn-xs">{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pengguna.hapus', $p->id) }}" class="inline" data-confirm="Hapus akun {{ $p->name }}? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf @method('DELETE')
                                        <button class="btn-danger btn-xs">Hapus</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-on-surface-variant">Tidak ada pengguna.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pengguna->links() }}
        </div>
    </div>
</div>
@endsection
