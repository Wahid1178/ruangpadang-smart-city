@if (session('success') || session('error') || ($errors->any() && ! isset($noErrorFlash)))
    @php
        [$tone, $icon, $msg] = session('success')
            ? ['border-l-emerald-600', 'check-circle', session('success')]
            : (session('error') ? ['border-l-marawa-600', 'alert', session('error')] : ['border-l-marawa-600', 'alert', 'Periksa kembali isian formulir: ' . $errors->first()]);
    @endphp
    <div class="pointer-events-none fixed inset-x-0 top-20 z-50 flex justify-center px-4 sm:justify-end sm:px-6">
        <div data-flash role="status" aria-live="polite" class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-md border border-arang/10 border-l-4 {{ $tone }} bg-white px-4 py-3 text-sm shadow-[0_12px_32px_-12px_rgba(29,27,24,.3)] transition-opacity duration-500">
            <x-icon :name="$icon" size="h-5 w-5" class="{{ session('success') ? 'text-emerald-700' : 'text-marawa-700' }}" />
            <p class="flex-1 leading-snug">{{ $msg }}</p>
            <button type="button" data-flash-close class="-mr-1 rounded p-0.5 text-stone-400 hover:text-arang" aria-label="Tutup"><x-icon name="x" /></button>
        </div>
    </div>
@endif
