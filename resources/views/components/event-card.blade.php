@props(['event'])
<a href="{{ route('events.show', $event) }}" class="group block">
    <div class="relative overflow-hidden rounded-[20px]">
        <img src="{{ $event->coverUrl(700, 480) }}" alt="" loading="lazy" class="aspect-[7/4.8] w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-ink backdrop-blur">{{ $event->category }}</span>
        @if ($event->remaining() === 0)<span class="absolute right-3 top-3 rounded-full bg-ink px-2.5 py-1 text-[11px] font-semibold text-white">Habis</span>@endif
    </div>
    <div class="mt-4 flex gap-4">
        <x-date-block :date="$event->starts_at" />
        <div class="min-w-0">
            <h3 class="font-display text-xl font-bold leading-tight tracking-tight group-hover:text-brand">{{ $event->title }}</h3>
            <p class="mt-1 truncate text-sm opacity-60">{{ $event->venue }}, {{ $event->city }}</p>
            @if ($event->fromPrice() !== null)<p class="mt-1 text-sm font-semibold">{{ $event->fromPrice() ? 'mulai '.rupiah($event->fromPrice()) : 'Gratis' }}</p>@endif
        </div>
    </div>
</a>
