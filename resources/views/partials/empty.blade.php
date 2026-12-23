{{-- Keadaan kosong: $icon, $title, $text, $action = [url, label] (opsional) --}}
<div class="flex flex-col items-center rounded-lg border border-dashed border-arang/20 px-6 py-14 text-center">
    <span class="grid h-12 w-12 place-items-center rounded-full bg-krem-200 text-stone-500"><x-icon :name="$icon ?? 'info'" size="h-5 w-5" /></span>
    <p class="mt-4 font-display text-xl">{{ $title }}</p>
    @isset($text)<p class="mt-1 max-w-sm text-sm text-stone-500">{{ $text }}</p>@endisset
    @isset($action)<a href="{{ $action[0] }}" class="btn-outline btn-sm mt-5">{{ $action[1] }}</a>@endisset
</div>
