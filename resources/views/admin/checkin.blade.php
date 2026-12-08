<x-layouts.app title="Check-in">
    <x-page-header eyebrow="Gerbang" title="Check-in tiket" subtitle="Ketik atau pindai kode tiket. Setiap kode hanya bisa dipakai sekali." />
    <div class="grid gap-6 lg:grid-cols-[1fr_1fr]">
        <form method="POST" action="{{ route('admin.checkin.store') }}" class="rounded-[var(--radius-panel)] bg-ink p-8 text-white">@csrf
            <label for="code" class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lilac">Kode tiket</label>
            <input id="code" name="code" value="{{ old('code') }}" autofocus autocomplete="off" placeholder="TK-XXXXXXXX" class="mt-3 block w-full rounded-2xl border border-white/15 bg-white/5 px-5 py-4 font-mono text-2xl uppercase tracking-widest text-white placeholder:text-white/25 focus:border-brand focus:outline-none">
            @error('code')<p class="mt-2 text-sm text-brand">{{ $message }}</p>@enderror
            <button class="btn btn-primary mt-5 w-full py-3 text-base">Validasi & masukkan</button>
        </form>
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Baru saja masuk</p>
            @forelse ($recent as $t)
                <div class="flex items-center gap-3 border-b border-line px-5 py-3 text-sm last:border-0">
                    <span class="grid size-8 place-items-center rounded-full bg-ok/12 text-ok"><x-icon name="check" class="size-4" /></span>
                    <div class="min-w-0 flex-1"><p class="truncate font-medium">{{ $t->holder_name }} · {{ $t->type->name }}</p><p class="truncate text-xs text-muted">{{ $t->order->event->title }}</p></div>
                    <span class="font-mono text-xs text-muted">{{ $t->code }}</span>
                </div>
            @empty
                <x-empty title="Belum ada yang check-in" icon="ticket" />
            @endforelse
        </section>
    </div>
</x-layouts.app>
