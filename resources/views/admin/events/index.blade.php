<x-layouts.app title="Acara">
    <x-page-header eyebrow="Penyelenggara" title="Acara" subtitle="Draf tidak tampil di publik. Acara dengan penjualan lunas tidak bisa dihapus.">
        <x-slot:actions><a href="{{ route('admin.events.create') }}" class="btn btn-primary"><x-icon name="plus" /> Acara baru</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Acara</th><th>Tanggal</th><th>Status</th><th class="text-right">Terjual</th><th class="text-right">Pendapatan</th><th></th></tr></thead>
            <tbody>
            @forelse ($events as $e)
                @php $quota = $e->ticketTypes->sum('quota'); $sold = $e->ticketTypes->sum('sold'); $past = $e->starts_at->isPast(); @endphp
                <tr @class(['opacity-60' => $past])>
                    <td><div class="flex items-center gap-3"><img src="{{ $e->coverUrl(120, 80) }}" alt="" class="h-10 w-14 rounded-lg object-cover"><div><p class="font-semibold">{{ $e->title }}</p><p class="text-xs text-muted">{{ $e->category }} · {{ $e->venue }}, {{ $e->city }}</p></div></div></td>
                    <td class="whitespace-nowrap text-sm">{{ $e->starts_at->translatedFormat('j M Y') }}@if ($past)<span class="block text-xs text-muted">selesai</span>@endif</td>
                    <td><x-badge :tone="['draft' => 'neutral', 'published' => 'ok', 'cancelled' => 'danger'][$e->status]">{{ \App\Models\Event::STATUSES[$e->status] }}</x-badge></td>
                    <td class="text-right tabular-nums">{{ $sold }}<span class="text-muted">/{{ $quota }}</span></td>
                    <td class="text-right tabular-nums">{{ rupiah($e->revenue ?? 0) }}</td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('admin.events.edit', $e) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.events.destroy', $e) }}" class="inline" data-confirm="Hapus {{ $e->title }}?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><x-empty title="Belum ada acara" icon="calendar" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
