<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Penyelenggara" title="Penjualan tiket" :subtitle="now()->translatedFormat('l, j F Y')">
        <x-slot:actions><a href="{{ route('admin.checkin') }}" class="btn btn-ghost"><x-icon name="ticket" /> Check-in</a><a href="{{ route('admin.events.create') }}" class="btn btn-primary"><x-icon name="plus" /> Acara baru</a></x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid gap-4 lg:grid-cols-[1.5fr_1fr]">
        <section class="rounded-[var(--radius-panel)] bg-ink p-6 text-white">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div><p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lilac">Pendapatan lunas</p><p class="mt-2 font-display text-5xl font-extrabold tracking-tight">{{ rupiah($stats['revenue']) }}</p></div>
                <p class="text-xs text-white/50">14 hari terakhir</p>
            </div>
            @php $max = max(1, $series->max('total')); @endphp
            <div class="mt-8 flex h-36 items-end gap-1.5" role="img" aria-label="Pendapatan harian 14 hari terakhir">
                @foreach ($series as $d)
                    <div class="group relative flex h-full flex-1 flex-col justify-end">
                        <span @class(['block rounded-t-md', 'bg-brand' => $loop->last, 'bg-white/25 group-hover:bg-lilac' => ! $loop->last]) style="height: {{ max(3, round($d['total'] / $max * 100)) }}%"></span>
                        <span class="pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded-md bg-white px-2 py-0.5 text-[11px] text-ink group-hover:block">{{ rupiah($d['total'], true) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[11px] text-white/40"><span>{{ $series->first()['date']->translatedFormat('j M') }}</span><span>Hari ini</span></div>
        </section>
        <div class="grid grid-cols-1 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line sm:grid-cols-3 lg:grid-cols-1">
            <x-stat class="bg-surface p-5" label="Tiket terjual" :value="$stats['tickets']" />
            <x-stat class="bg-surface p-5" label="Menunggu bayar" :value="$stats['pending']" hint="pesanan, kuota masih dikunci" />
            <x-stat class="bg-surface p-5" label="Sudah check-in" :value="$stats['checked']" />
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Acara mendatang · keterisian</p>
            @foreach ($events as $e)
                @php $quota = $e->ticketTypes->sum('quota'); $sold = $e->ticketTypes->sum('sold'); @endphp
                <a href="{{ route('admin.orders.index', ['event' => $e->slug]) }}" class="flex items-center gap-4 border-b border-line px-5 py-4 last:border-0 hover:bg-paper/60">
                    <x-date-block :date="$e->starts_at" class="w-12 py-1.5 [&>span:last-child]:text-lg" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium">{{ $e->title }}</p>
                        <x-progress class="mt-1.5" :value="$quota ? round($sold / $quota * 100) : 0" />
                    </div>
                    <span class="w-20 text-right text-xs tabular-nums text-muted">{{ $sold }}/{{ $quota }}</span>
                </a>
            @endforeach
        </section>
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Pesanan terbaru</p><a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brand">Semua →</a></div>
            @foreach ($latest as $o)
                <div class="flex items-center gap-3 border-b border-line px-5 py-3 text-sm last:border-0">
                    <div class="min-w-0 flex-1"><p class="truncate font-medium">{{ $o->user->name }}</p><p class="truncate text-xs text-muted">{{ $o->event->title }} · {{ $o->created_at->diffForHumans() }}</p></div>
                    <span class="tabular-nums">{{ rupiah($o->total) }}</span>
                    <x-badge :tone="\App\Models\Order::TONES[$o->status]">{{ \App\Models\Order::STATUSES[$o->status] }}</x-badge>
                </div>
            @endforeach
        </section>
    </div>
</x-layouts.app>
