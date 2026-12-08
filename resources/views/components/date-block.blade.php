@props(['date'])
<span {{ $attributes->class(['inline-grid w-14 shrink-0 place-items-center rounded-2xl bg-ink py-2 text-center leading-none text-white']) }}>
    <span class="text-[10px] font-semibold uppercase tracking-widest text-lilac">{{ $date->translatedFormat('M') }}</span>
    <span class="mt-1 font-display text-2xl font-bold">{{ $date->format('j') }}</span>
</span>
