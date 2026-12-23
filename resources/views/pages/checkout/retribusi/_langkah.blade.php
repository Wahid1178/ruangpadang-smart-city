{{-- Penanda langkah e-retribusi. $aktif: 1..4 --}}
<ol class="mb-8 grid grid-cols-4 gap-2 text-center text-xs font-semibold">
    @foreach (['Jumlah tiket', 'Data pemesan', 'Pembayaran', 'E-tiket'] as $i => $l)
        <li class="rounded-full px-3 py-2 {{ $i + 1 <= $aktif ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">{{ $i + 1 }}. {{ $l }}</li>
    @endforeach
</ol>
