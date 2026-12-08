<x-layouts.public dark>
<main>
    <section class="relative -mt-[76px] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?auto=format&fit=crop&w=2000&h=1200&q=75" alt="Penonton menghadap panggung konser yang terang" class="absolute inset-0 size-full object-cover opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-night/70 via-night/30 to-night"></div>
        <div class="relative mx-auto max-w-[1240px] px-6 pt-40 pb-24 sm:pt-48">
            <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 px-3 py-1 text-xs text-white/80"><span class="size-1.5 animate-pulse rounded-full bg-brand"></span>Tiket dijual sekarang</p>
            <h1 class="max-w-4xl font-display text-[52px] font-extrabold leading-[0.95] tracking-[-0.035em] sm:text-[96px]">Malam yang kamu tunggu, <span class="text-lilac">satu klik</span> lagi.</h1>
            <p class="mt-6 max-w-lg text-lg text-white/70">Konser, konferensi, dan workshop. Pilih tiket, bayar, dan tunjukkan kodenya di gerbang.</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('events.index') }}" class="btn btn-primary px-6 py-3 text-base">Jelajahi acara <x-icon name="arrow" /></a>
                <a href="{{ route('login') }}" class="btn border border-white/25 px-6 py-3 text-base text-white hover:bg-white/10">Masuk ke demo</a>
            </div>
        </div>
    </section>

    @if ($featured)
    <section class="mx-auto max-w-[1240px] px-6">
        <a href="{{ route('events.show', $featured) }}" class="group grid overflow-hidden rounded-[28px] bg-white text-ink lg:grid-cols-[1.2fr_1fr]">
            <img src="{{ $featured->coverUrl(1100, 700) }}" alt="" class="h-full min-h-[280px] w-full object-cover">
            <div class="flex flex-col justify-between gap-8 p-8 sm:p-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand">Paling dekat · {{ $featured->category }}</p>
                    <h2 class="mt-3 font-display text-4xl font-extrabold leading-[1] tracking-tight sm:text-5xl">{{ $featured->title }}</h2>
                    <p class="mt-4 text-muted">{{ Str::limit($featured->description, 140) }}</p>
                </div>
                <div class="flex flex-wrap items-end justify-between gap-4 border-t border-line pt-6">
                    <div class="text-sm"><p class="font-semibold">{{ $featured->starts_at->translatedFormat('l, j F Y · H.i') }}</p><p class="text-muted">{{ $featured->venue }}, {{ $featured->city }}</p></div>
                    <span class="btn btn-primary">{{ $featured->fromPrice() ? "Beli tiket · ".rupiah($featured->fromPrice()) : "Daftar gratis" }}</span>
                </div>
            </div>
        </a>
    </section>
    @endif

    <section class="mx-auto max-w-[1240px] px-6 py-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="font-display text-4xl font-extrabold tracking-tight sm:text-5xl">Segera hadir</h2>
            <a href="{{ route('events.index') }}" class="text-sm font-semibold text-lilac hover:underline">Lihat semua →</a>
        </div>
        <div class="mt-10 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($events as $e)<x-event-card :event="$e" />@endforeach
        </div>
    </section>

    <section class="border-t border-white/10">
        <div class="mx-auto grid max-w-[1240px] gap-10 px-6 py-20 md:grid-cols-3">
            @foreach ([['01', 'Pilih & pesan', 'Ambil sampai 5 tiket per pesanan dari beberapa kelas. Kuota langsung dikunci untukmu.'], ['02', 'Bayar', 'Selesaikan pembayaran simulasi dalam 2 jam lewat VA, QRIS, atau e-wallet. Lewat batas, kuota kembali.'], ['03', 'Check-in', 'Setiap tiket punya kode unik. Panitia memindai kode di gerbang dan kode tidak bisa dipakai dua kali.']] as [$n, $t, $d])
                <div><span class="font-display text-5xl font-extrabold text-brand">{{ $n }}</span><h3 class="mt-4 font-display text-2xl font-bold">{{ $t }}</h3><p class="mt-2 leading-relaxed text-white/60">{{ $d }}</p></div>
            @endforeach
        </div>
    </section>
</main>
</x-layouts.public>
