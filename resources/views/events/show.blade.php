<x-layouts.public :title="$event->title" :description="Str::limit($event->description, 150)">
<main>
    <div class="relative h-[340px] overflow-hidden sm:h-[440px]">
        <img src="{{ $event->coverUrl(1800, 900) }}" alt="" class="size-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-night/85 via-night/20 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto max-w-[1240px] px-6 pb-10 text-white">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-lilac">{{ $event->category }} · {{ $event->city }}</p>
            <h1 class="mt-2 max-w-3xl font-display text-4xl font-extrabold leading-[1] tracking-tight sm:text-6xl">{{ $event->title }}</h1>
        </div>
    </div>
    <div class="mx-auto grid max-w-[1240px] gap-12 px-6 py-12 lg:grid-cols-[1fr_400px]">
        <article>
            <dl class="grid gap-6 border-b border-line pb-8 sm:grid-cols-2">
                <div class="flex gap-4"><x-date-block :date="$event->starts_at" /><div><dt class="text-xs text-muted">Waktu</dt><dd class="font-semibold">{{ $event->starts_at->translatedFormat('l, j F Y') }}</dd><dd class="text-sm text-muted">{{ $event->starts_at->format('H.i') }}{{ $event->ends_at ? '–'.$event->ends_at->format('H.i') : '' }} WIB</dd></div></div>
                <div class="flex gap-4"><span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-lilac/40"><x-icon name="map" class="size-5" /></span><div><dt class="text-xs text-muted">Lokasi</dt><dd class="font-semibold">{{ $event->venue }}</dd><dd class="text-sm text-muted">{{ $event->city }}</dd></div></div>
            </dl>
            <h2 class="mt-8 font-display text-2xl font-bold">Tentang acara</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-ink/80">@foreach (preg_split('/\R\R+/', $event->description) as $p)<p>{{ $p }}</p>@endforeach</div>
        </article>

        <aside class="lg:sticky lg:top-6 lg:self-start">
            <form method="POST" action="{{ route('orders.store', $event) }}" class="rounded-[24px] border border-line bg-surface p-6">@csrf
                <p class="font-display text-xl font-bold">Pilih tiket</p>
                @error('qty')<p class="mt-3 rounded-2xl bg-danger/10 px-4 py-2 text-sm text-danger">{{ $message }}</p>@enderror
                <div class="mt-4 divide-y divide-line">
                    @foreach ($event->ticketTypes as $t)
                        <div class="flex items-center justify-between gap-4 py-4">
                            <div>
                                <p class="font-semibold">{{ $t->name }}</p>
                                <p class="text-sm">{{ $t->price ? rupiah($t->price) : 'Gratis' }}</p>
                                <p @class(['text-xs', 'text-danger' => $t->remaining() <= 10, 'text-muted' => $t->remaining() > 10])>{{ $t->remaining() ? 'Sisa '.$t->remaining() : 'Habis' }}</p>
                            </div>
                            <select name="qty[{{ $t->id }}]" class="input w-20" aria-label="Jumlah {{ $t->name }}" @disabled(! $t->remaining() || ! $event->isOnSale())>
                                @for ($i = 0; $i <= min(\App\Models\Order::MAX_TICKETS, $t->remaining()); $i++)<option value="{{ $i }}" @selected(old("qty.$t->id") == $i)>{{ $i }}</option>@endfor
                            </select>
                        </div>
                    @endforeach
                </div>
                @if (! $event->isOnSale())
                    <p class="mt-4 rounded-2xl bg-ink/5 px-4 py-3 text-center text-sm text-muted">{{ $event->status === 'cancelled' ? 'Acara dibatalkan.' : 'Penjualan tiket sudah ditutup.' }}</p>
                @elseif (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-ghost mt-4 w-full">Edit acara (admin)</a>
                @elseif (auth()->check())
                    <x-field class="mt-4" label="Nama di tiket" name="holder_name" :value="auth()->user()->name" required />
                    <button class="btn btn-primary mt-4 w-full py-3">Pesan tiket</button>
                    <p class="mt-2 text-center text-xs text-muted">Maks. {{ \App\Models\Order::MAX_TICKETS }} tiket · bayar dalam 2 jam</p>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary mt-4 w-full py-3">Masuk untuk memesan</a>
                @endif
            </form>
        </aside>
    </div>
</main>
</x-layouts.public>
