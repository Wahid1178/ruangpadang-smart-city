@php
    $selected = (int) ($value ?? 0);
    $uid = 'star-rating-' . uniqid();
@endphp

<div class="star-input-group flex items-center gap-2" data-star-group id="{{ $uid }}">
    <div class="flex items-center gap-1" role="radiogroup" aria-label="Pilih rating">
        @for ($i = 1; $i <= 5; $i++)
            <label class="cursor-pointer p-0.5 text-stone-300 transition-colors" data-star-label="{{ $i }}" title="{{ $i }} bintang">
                <input type="radio"
                       name="rating"
                       value="{{ $i }}"
                       class="sr-only"
                       @checked($selected === $i)
                       @if ($i === 1) required @endif>
                <svg class="h-7 w-7 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            </label>
        @endfor
    </div>
    <span class="text-xs font-medium text-stone-500" data-star-text>
        {{ $selected > 0 ? $selected . ' / 5 bintang' : 'Pilih rating' }}
    </span>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-star-group]').forEach((group) => {
        const labels = group.querySelectorAll('[data-star-label]');
        const text = group.querySelector('[data-star-text]');

        const getSelected = () => {
            const checked = group.querySelector('input[name="rating"]:checked');
            return checked ? parseInt(checked.value, 10) : 0;
        };

        const paint = (val) => {
            labels.forEach((lbl) => {
                const n = parseInt(lbl.dataset.starLabel, 10);
                lbl.style.color = n <= val ? '#eab308' : '#d6d3d1';
            });
            if (text) {
                text.textContent = val > 0 ? `${val} / 5 bintang` : 'Pilih rating';
            }
        };

        labels.forEach((lbl) => {
            const n = parseInt(lbl.dataset.starLabel, 10);
            const radio = lbl.querySelector('input[type="radio"]');

            lbl.addEventListener('mouseenter', () => paint(n));
            lbl.addEventListener('mouseleave', () => paint(getSelected()));
            radio.addEventListener('change', () => paint(n));
        });

        paint(getSelected());
    });
});
</script>
@endonce
