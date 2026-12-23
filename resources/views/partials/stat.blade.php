{{-- $label, $value, $ico (nama ikon x-icon; emoji lama diabaikan), $sub --}}
@php $iconName = (isset($ico) && preg_match('/^[a-z-]+$/', $ico)) ? $ico : null; @endphp
<div class="panel p-5">
    <div class="flex items-center justify-between gap-3">
        <span class="text-[13px] font-medium text-stone-500">{{ $label }}</span>
        @if ($iconName)<x-icon :name="$iconName" class="text-stone-400" />@endif
    </div>
    <div class="mt-3 font-display text-[2.1rem] leading-none tabular-nums">{{ $value }}</div>
    @isset($sub)<div class="mt-2 text-xs text-stone-500">{!! $sub !!}</div>@endisset
</div>
