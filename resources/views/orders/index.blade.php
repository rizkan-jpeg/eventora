<x-layouts.app title="Pesanan & tiket">
    <x-page-header eyebrow="Akun saya" title="Pesanan & tiket" subtitle="Semua pesanan, termasuk yang menunggu pembayaran.">
        <x-slot:actions><a href="{{ route('events.index') }}" class="btn btn-primary"><x-icon name="search" /> Cari acara</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        @if ($orders->isEmpty())
            <x-empty title="Belum ada pesanan" icon="ticket">Tiket yang kamu beli akan muncul di sini.</x-empty>
        @else
        <table class="table">
            <thead><tr><th>Acara</th><th>Kode</th><th class="text-right">Tiket</th><th class="text-right">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($orders as $o)
                <tr>
                    <td><div class="flex items-center gap-3"><x-date-block :date="$o->event->starts_at" class="w-12 py-1.5 [&>span:last-child]:text-lg" /><div><p class="font-semibold">{{ $o->event->title }}</p><p class="text-xs text-muted">{{ $o->event->city }} · dipesan {{ $o->created_at->translatedFormat('j M') }}</p></div></div></td>
                    <td class="font-mono text-xs">{{ $o->code }}</td>
                    <td class="text-right tabular-nums">{{ $o->tickets_count }}</td>
                    <td class="text-right tabular-nums">{{ rupiah($o->total) }}</td>
                    <td><x-badge :tone="\App\Models\Order::TONES[$o->status]">{{ \App\Models\Order::STATUSES[$o->status] }}</x-badge></td>
                    <td class="text-right"><a href="{{ route('orders.show', $o) }}" class="btn btn-ghost btn-sm">{{ $o->status === 'pending' ? 'Bayar' : 'Lihat' }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-layouts.app>
