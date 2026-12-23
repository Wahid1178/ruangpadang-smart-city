@php
    $src = $path
        ? \App\Http\Controllers\PageController::fotoUrl($path)
        : null;
@endphp

@if ($src)
    <img
        src="{{ $src }}"
        alt="{{ $alt }}"
        class="{{ $kelas }} foto-img"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
    >

    <div class="{{ $kelas }} foto-placeholder" style="display:none;">
        Foto belum tersedia
    </div>
@else
    <div class="{{ $kelas }} foto-placeholder">
        Foto belum tersedia
    </div>
@endif
