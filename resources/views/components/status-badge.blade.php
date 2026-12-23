@props(['status'])
@php
    $ok = 'bg-emerald-50 text-emerald-800 ring-emerald-700/20';
    $wait = 'bg-emas-50 text-emas-700 ring-emas-600/25';
    $bad = 'bg-marawa-50 text-marawa-700 ring-marawa-600/20';
    $mute = 'bg-stone-100 text-stone-600 ring-stone-400/25';
    $info = 'bg-laut-50 text-laut-700 ring-laut-500/25';
    $map = [
        'menunggu' => ['Menunggu verifikasi', $wait],
        'disetujui' => ['Disetujui', $ok],
        'ditolak' => ['Ditolak', $bad],
        'draft' => ['Draft', $mute],
        'terbit' => ['Terbit', $ok],
        'selesai' => ['Selesai', $info],
        'dibatalkan' => ['Dibatalkan', $mute],
        'menunggu_pembayaran' => ['Menunggu pembayaran', $wait],
        'kedaluwarsa' => ['Kedaluwarsa', $mute],
        'tampil' => ['Tampil', $ok],
        'disembunyikan' => ['Disembunyikan', $bad],
        'berhasil' => ['Berhasil', $ok],
        'gagal' => ['Gagal', $bad],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst(str_replace('_', ' ', $status)), $mute];
@endphp
<span {{ $attributes->merge(['class' => "badge ring-1 ring-inset $cls"]) }}><span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>{{ $label }}</span>
