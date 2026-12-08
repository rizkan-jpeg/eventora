@php
    $rows = collect(old('types', $event->ticketTypes->map->only(['id', 'name', 'price', 'quota', 'sold'])->all()));
    while ($rows->count() < 4) { $rows->push(['id' => null, 'name' => '', 'price' => '', 'quota' => '', 'sold' => 0]); }
@endphp
<x-layouts.app :title="$event->exists ? 'Edit acara' : 'Acara baru'">
    <x-page-header eyebrow="Acara" :title="$event->exists ? $event->title : 'Acara baru'" />
    <form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="grid gap-6 lg:grid-cols-[1fr_320px]">@csrf
        @if ($event->exists) @method('PUT') @endif
        <div class="space-y-6">
            <div class="panel grid gap-5 p-6 sm:grid-cols-2">
                <x-field class="sm:col-span-2" label="Judul" name="title" :value="$event->title" required />
                <x-field label="Venue" name="venue" :value="$event->venue" required />
                <x-field label="Kota" name="city" :value="$event->city" required />
                <x-field label="Mulai" name="starts_at" type="datetime-local" :value="$event->starts_at?->format('Y-m-d\TH:i')" required />
                <x-field label="Selesai" name="ends_at" type="datetime-local" :value="$event->ends_at?->format('Y-m-d\TH:i')" />
                <x-field class="sm:col-span-2" label="Deskripsi" name="description" type="textarea" rows="6" :value="$event->description" hint="Pisahkan paragraf dengan baris kosong." required />
            </div>
            <div class="panel p-6">
                <p class="font-semibold">Jenis tiket</p>
                <p class="mb-4 text-xs text-muted">Maks. 4 kelas. Kosongkan nama untuk menghapus kelas yang belum terjual.</p>
                @error('types')<p class="mb-3 text-sm text-danger">{{ $message }}</p>@enderror
                <div class="space-y-3">
                    @foreach ($rows as $i => $t)
                        <div class="grid items-start gap-3 sm:grid-cols-[1.4fr_1fr_1fr_70px]">
                            <input type="hidden" name="types[{{ $i }}][id]" value="{{ $t['id'] ?? '' }}">
                            <div><input name="types[{{ $i }}][name]" value="{{ $t['name'] ?? '' }}" class="input" placeholder="mis. Festival" aria-label="Nama tiket {{ $i + 1 }}">@error("types.$i.name")<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
                            <div><input name="types[{{ $i }}][price]" value="{{ $t['price'] ?? '' }}" type="number" min="0" step="5000" class="input" placeholder="Harga" aria-label="Harga tiket {{ $i + 1 }}">@error("types.$i.price")<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
                            <div><input name="types[{{ $i }}][quota]" value="{{ $t['quota'] ?? '' }}" type="number" min="1" class="input" placeholder="Kuota" aria-label="Kuota tiket {{ $i + 1 }}">@error("types.$i.quota")<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
                            <p class="pt-3 text-xs text-muted">{{ ($t['sold'] ?? 0) ? $t['sold'].' terjual' : '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="space-y-5">
            <div class="panel grid gap-4 p-5">
                <x-field label="Status" name="status" type="select" :options="\App\Models\Event::STATUSES" :value="$event->status" />
                <x-field label="Kategori" name="category" type="select" :options="array_combine(\App\Models\Event::CATEGORIES, \App\Models\Event::CATEGORIES)" :value="$event->category" />
                <x-field label="Foto sampul (ID Unsplash)" name="cover" :value="$event->cover" placeholder="1540039155733-5bb30b53aa14" hint="Bagian setelah photo- di URL Unsplash." />
                @if ($event->cover)<img src="{{ $event->coverUrl(560, 320) }}" alt="" class="rounded-2xl">@endif
            </div>
            <div class="flex gap-2"><button class="btn btn-primary flex-1">Simpan</button><a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Batal</a></div>
        </div>
    </form>
</x-layouts.app>
