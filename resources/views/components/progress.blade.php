@props(['value' => 0])
<div {{ $attributes->class(['flex items-center gap-2.5']) }}>
    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-ink/[.08]"><div class="h-full rounded-full bg-brand transition-all" style="width: {{ $value }}%"></div></div>
    <span class="w-9 text-right text-xs tabular-nums text-muted">{{ $value }}%</span>
</div>
