@props(['tone' => 'neutral'])
@php
$tones = [
    'neutral' => 'bg-ink/[.06] text-ink/75',
    'brand' => 'bg-brand/12 text-brand',
    'ok' => 'bg-ok/12 text-ok',
    'warn' => 'bg-warn/12 text-warn',
    'danger' => 'bg-danger/12 text-danger',
];
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium whitespace-nowrap', $tones[$tone] ?? $tones['neutral']]) }}><span class="size-1.5 rounded-full bg-current"></span>{{ $slot }}</span>
