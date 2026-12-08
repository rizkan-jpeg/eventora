@props(['title' => null, 'description' => null, 'dark' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}Eventora — tiket acara</title>
    <meta name="description" content="{{ $description ?? 'Eventora: beli tiket konser, konferensi, dan workshop, lalu check-in dengan kode tiket. Proyek portofolio dengan data contoh.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['bg-night text-side-ink' => $dark, 'bg-paper' => ! $dark])>
<p class="bg-brand px-4 py-1.5 text-center text-[11px] font-medium text-white">{{ config('kit.demo_notice') }}</p>
<header @class(['relative z-10', 'border-b border-line bg-paper' => ! $dark])>
    <div class="mx-auto flex max-w-[1240px] items-center justify-between px-6 py-5">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="grid size-8 place-items-center rounded-full bg-brand font-display text-lg font-extrabold text-white">E</span>
            <span class="font-display text-xl font-bold tracking-tight">eventora</span>
        </a>
        <nav class="flex items-center gap-2 text-sm sm:gap-5">
            <a href="{{ route('events.index') }}" class="hidden px-2 py-1 opacity-70 hover:opacity-100 sm:inline">Semua acara</a>
            @foreach (['Musik', 'Konferensi', 'Workshop'] as $c)
                <a href="{{ route('events.index', ['category' => $c]) }}" class="hidden px-2 py-1 opacity-70 hover:opacity-100 lg:inline">{{ $c }}</a>
            @endforeach
            @auth
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary btn-sm px-4">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-2 py-1 opacity-70 hover:opacity-100">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-4">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
@if (session('ok') || session('error'))<div class="mx-auto max-w-[1240px] px-6 pt-6 text-ink [&>div]:mb-0"><x-flash /></div>@endif
{{ $slot }}
<footer @class(['border-t', 'border-white/10 text-white/50' => $dark, 'border-line text-muted' => ! $dark])>
    <div class="mx-auto flex max-w-[1240px] flex-wrap justify-between gap-3 px-6 py-8 text-xs">
        <p><span class="font-display font-bold">eventora</span> · proyek portofolio Laravel oleh Rizkan Aziz</p>
        <p>Foto: Unsplash · acara fiktif, pembayaran simulasi</p>
    </div>
</footer>
</body>
</html>
