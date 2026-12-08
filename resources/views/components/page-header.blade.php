@props(['title', 'eyebrow' => null, 'subtitle' => null])
<div class="mb-8 flex flex-wrap items-end justify-between gap-4 fade-up">
    <div>
        @if ($eyebrow)<p class="eyebrow mb-2">{{ $eyebrow }}</p>@endif
        <h1 class="font-display text-[28px] font-semibold leading-tight tracking-tight sm:text-[32px]">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-1.5 text-sm text-muted">{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endisset
</div>
