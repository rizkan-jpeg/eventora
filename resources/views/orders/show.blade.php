<x-layouts.app :title="'Pesanan '.$order->code">
    <x-page-header :eyebrow="'Pesanan '.$order->code" :title="$order->event->title" :subtitle="$order->event->starts_at->translatedFormat('l, j F Y · H.i').' · '.$order->event->venue">
        <x-slot:actions><x-badge :tone="\App\Models\Order::TONES[$order->status]" class="px-3 py-1 text-sm">{{ \App\Models\Order::STATUSES[$order->status] }}</x-badge></x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <section class="space-y-4">
            @if ($order->status === 'paid')
                <p class="eyebrow">E-tiket · tunjukkan kode di gerbang</p>
                @foreach ($order->tickets as $t)<x-ticket-stub :ticket="$t" :event="$order->event" />@endforeach
            @else
                <div class="panel overflow-x-auto">
                    <table class="table">
                        <thead><tr><th>Tiket</th><th>Atas nama</th><th class="text-right">Harga</th></tr></thead>
                        <tbody>@foreach ($order->tickets as $t)<tr><td>{{ $t->type->name }}</td><td>{{ $t->holder_name }}</td><td class="text-right tabular-nums">{{ rupiah($t->price) }}</td></tr>@endforeach</tbody>
                    </table>
                </div>
                @if ($order->status === 'cancelled')<p class="text-sm text-muted">Pesanan ini dibatalkan; kuota tiket sudah dikembalikan.</p>@endif
            @endif
        </section>

        <aside class="panel h-fit p-6">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-muted">{{ $order->tickets->count() }} tiket</dt><dd class="tabular-nums">{{ rupiah($order->total) }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Biaya layanan</dt><dd>Rp 0</dd></div>
                <div class="flex justify-between border-t border-line pt-3 text-base font-semibold"><dt>Total</dt><dd class="tabular-nums">{{ rupiah($order->total) }}</dd></div>
            </dl>
            @if ($order->status === 'pending')
                <p class="mt-5 rounded-2xl bg-warn/10 px-4 py-3 text-sm text-warn">Bayar sebelum <strong>{{ $order->expiresAt()->translatedFormat('j M, H.i') }}</strong>, setelah itu kuota dilepas.</p>
                <form method="POST" action="{{ route('orders.pay', $order) }}" class="mt-5 space-y-2">@csrf
                    <p class="label">Metode pembayaran (simulasi)</p>
                    @foreach (\App\Models\Order::METHODS as $k => $l)
                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-line px-4 py-3 text-sm has-[:checked]:border-brand has-[:checked]:bg-brand/5"><input type="radio" name="payment_method" value="{{ $k }}" class="accent-brand" @checked($loop->first)> {{ $l }}</label>
                    @endforeach
                    <button class="btn btn-primary mt-3 w-full py-3">Bayar {{ rupiah($order->total) }}</button>
                </form>
                <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Batalkan pesanan {{ $order->code }}?">@csrf<button class="btn btn-danger mt-2 w-full">Batalkan pesanan</button></form>
            @elseif ($order->status === 'paid')
                <p class="mt-5 text-sm text-muted">Dibayar {{ $order->paid_at->translatedFormat('j M Y, H.i') }} via {{ \App\Models\Order::METHODS[$order->payment_method] ?? '-' }}.</p>
            @endif
        </aside>
    </div>
</x-layouts.app>
