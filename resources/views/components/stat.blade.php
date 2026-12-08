@props(['label', 'value', 'hint' => null])
<div {{ $attributes }}>
    <p class="eyebrow">{{ $label }}</p>
    <p class="mt-2 font-display text-[34px] font-semibold leading-none tracking-tight tabular-nums">{{ $value }}</p>
    @if ($hint)<p class="mt-2 text-xs text-muted">{{ $hint }}</p>@endif
</div>
