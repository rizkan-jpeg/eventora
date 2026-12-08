<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Akun saya" :title="'Halo, '.Str::before(auth()->user()->name, ' ')" :subtitle="$tickets->count().' tiket untuk acara mendatang · total belanja '.rupiah($spent)" />

    @foreach ($pending as $o)
        <a href="{{ route('orders.show', $o) }}" class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-panel)] border border-warn/30 bg-warn/10 px-5 py-4 text-sm">
            <span><strong>{{ $o->code }}</strong> · {{ $o->event->title }} menunggu pembayaran {{ rupiah($o->total) }}</span>
            <span class="font-semibold text-warn">Bayar sebelum {{ $o->expiresAt()->format('H.i') }} →</span>
        </a>
    @endforeach

    <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr]">
        <section>
            <p class="eyebrow mb-3">Tiket mendatang</p>
            <div class="space-y-4">
                @forelse ($tickets->take(4) as $t)
                    <x-ticket-stub :ticket="$t" :event="$t->order->event" />
                @empty
                    <div class="panel"><x-empty title="Belum ada tiket" icon="ticket">Pilih acara di sebelah kanan.</x-empty></div>
                @endforelse
            </div>
        </section>
        <section>
            <p class="eyebrow mb-3">Acara terdekat</p>
            <div class="space-y-6">@foreach ($suggested as $e)<x-event-card :event="$e" />@endforeach</div>
        </section>
    </div>
</x-layouts.app>
