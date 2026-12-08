@props(['ticket', 'event'])
<div {{ $attributes->class(['relative grid overflow-hidden rounded-[22px] bg-ink text-white sm:grid-cols-[1fr_200px]']) }}>
    <div class="p-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-lilac">{{ $ticket->type->name }}</p>
        <p class="mt-1 font-display text-xl font-bold leading-tight">{{ $event->title }}</p>
        <p class="mt-2 text-sm text-white/60">{{ $event->starts_at->translatedFormat('D, j M Y · H.i') }} · {{ $event->venue }}</p>
        <p class="mt-3 text-sm">{{ $ticket->holder_name }}</p>
    </div>
    <div class="relative flex flex-col items-center justify-center gap-1 border-t border-dashed border-white/25 bg-brand p-5 text-center sm:border-l sm:border-t-0">
        <span class="absolute -left-3 -top-3 hidden size-6 rounded-full bg-paper sm:block"></span>
        <span class="absolute -bottom-3 -left-3 hidden size-6 rounded-full bg-paper sm:block"></span>
        <p class="text-[10px] uppercase tracking-[0.2em] text-white/70">Kode tiket</p>
        <p class="font-mono text-lg font-semibold tracking-wider">{{ $ticket->code }}</p>
        @if ($ticket->checked_in_at)<p class="text-[11px] text-white/80">Dipakai {{ $ticket->checked_in_at->translatedFormat('j M, H.i') }}</p>@endif
    </div>
</div>
