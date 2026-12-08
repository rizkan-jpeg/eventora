<x-layouts.app title="Pesanan">
    <x-page-header eyebrow="Penyelenggara" title="Pesanan" :subtitle="$event ? $event->title : 'Semua acara'">
        <x-slot:actions>
            <form method="GET" class="flex gap-2">
                @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
                <select name="event" class="input min-w-[220px]" data-autosubmit aria-label="Filter acara"><option value="">Semua acara</option>@foreach ($events as $e)<option value="{{ $e->slug }}" @selected($event?->id === $e->id)>{{ $e->title }}</option>@endforeach</select>
            </form>
        </x-slot:actions>
    </x-page-header>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.orders.index', array_filter(['event' => $event?->slug])) }}" @class(['rounded-full px-3.5 py-1.5', 'bg-ink text-white' => ! $status, 'border border-line bg-surface' => $status])>Semua</a>
        @foreach (\App\Models\Order::STATUSES as $k => $l)
            <a href="{{ route('admin.orders.index', array_filter(['event' => $event?->slug, 'status' => $k])) }}" @class(['rounded-full px-3.5 py-1.5', 'bg-ink text-white' => $status === $k, 'border border-line bg-surface' => $status !== $k])>{{ $l }}</a>
        @endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Kode</th><th>Pembeli</th><th>Acara</th><th class="text-right">Tiket</th><th class="text-right">Total</th><th>Status</th><th>Waktu</th></tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td class="font-mono text-xs">{{ $o->code }}</td>
                    <td><p class="font-medium">{{ $o->user->name }}</p><p class="text-xs text-muted">{{ $o->user->email }}</p></td>
                    <td class="text-sm">{{ $o->event->title }}</td>
                    <td class="text-right tabular-nums">{{ $o->tickets_count }}</td>
                    <td class="text-right tabular-nums">{{ rupiah($o->total) }}</td>
                    <td><x-badge :tone="\App\Models\Order::TONES[$o->status]">{{ \App\Models\Order::STATUSES[$o->status] }}</x-badge>@if ($o->payment_method)<span class="block pt-1 text-[11px] text-muted">{{ \App\Models\Order::METHODS[$o->payment_method] }}</span>@endif</td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $o->created_at->translatedFormat('j M, H.i') }}</td>
                </tr>
            @empty
                <tr><td colspan="7"><x-empty title="Tidak ada pesanan" icon="cart" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</x-layouts.app>
