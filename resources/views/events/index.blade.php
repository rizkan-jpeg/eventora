<x-layouts.public title="Semua acara">
<main class="mx-auto max-w-[1240px] px-6 pt-12 pb-24">
    <h1 class="font-display text-5xl font-extrabold tracking-tight sm:text-6xl">{{ $filters['category'] ?? 'Semua acara' }}</h1>
    <form method="GET" class="mt-8 flex flex-wrap items-center gap-3">
        <input name="q" value="{{ $filters['q'] ?? '' }}" class="input max-w-xs" placeholder="Cari acara atau venue" aria-label="Cari">
        <select name="city" class="input w-auto" data-autosubmit aria-label="Kota">
            <option value="">Semua kota</option>
            @foreach ($cities as $c)<option @selected(($filters['city'] ?? null) === $c)>{{ $c }}</option>@endforeach
        </select>
        @if (! empty($filters['category']))<input type="hidden" name="category" value="{{ $filters['category'] }}">@endif
        <button class="btn btn-ghost">Cari</button>
        <span class="mx-2 hidden h-6 w-px bg-line sm:block"></span>
        <a href="{{ route('events.index', array_filter(['q' => $filters['q'] ?? null, 'city' => $filters['city'] ?? null])) }}" @class(['rounded-full px-3.5 py-1.5 text-sm', 'bg-ink text-white' => empty($filters['category']), 'hover:bg-ink/5' => ! empty($filters['category'])])>Semua</a>
        @foreach (\App\Models\Event::CATEGORIES as $c)
            <a href="{{ route('events.index', array_filter(['q' => $filters['q'] ?? null, 'city' => $filters['city'] ?? null, 'category' => $c])) }}" @class(['rounded-full px-3.5 py-1.5 text-sm', 'bg-ink text-white' => ($filters['category'] ?? null) === $c, 'hover:bg-ink/5' => ($filters['category'] ?? null) !== $c])>{{ $c }}</a>
        @endforeach
    </form>
    <div class="mt-12 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($events as $e)
            <x-event-card :event="$e" />
        @empty
            <div class="sm:col-span-2 lg:col-span-3"><x-empty title="Tidak ada acara yang cocok" icon="calendar">Coba kategori atau kota lain.</x-empty></div>
        @endforelse
    </div>
</main>
</x-layouts.public>
