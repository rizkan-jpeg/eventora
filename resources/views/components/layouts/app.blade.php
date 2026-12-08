@props(['title' => null])
@php
    $user = auth()->user();
    $nav = config($user->isAdmin() ? 'kit.admin_nav' : 'kit.user_nav');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('kit.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
<div class="lg:grid lg:grid-cols-[248px_1fr]">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[248px] -translate-x-full flex-col bg-side text-side-ink transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <a href="{{ route($user->homeRoute()) }}" class="flex items-center gap-3 px-5 pt-6 pb-8">
            <span class="grid size-9 place-items-center rounded-[var(--radius-ui)] bg-brand font-display text-sm font-semibold text-brand-ink">{{ config('kit.logo') }}</span>
            <span class="leading-tight">
                <span class="block font-display text-[17px] font-semibold">{{ config('kit.name') }}</span>
                <span class="block text-[11px] text-side-ink/50">{{ $user->isAdmin() ? 'Admin' : 'Akun saya' }}</span>
            </span>
        </a>
        <nav class="flex-1 space-y-0.5 px-3">
            @foreach ($nav as $item)
                <a href="{{ route($item[1]) }}" @class(['nav-link', 'is-active' => request()->routeIs(...explode('|', $item[3] ?? $item[1]))])>
                    <x-icon :name="$item[2]" /> {{ $item[0] }}
                </a>
            @endforeach
        </nav>
        <div class="border-t border-side-ink/10 p-4">
            <div class="mb-3 flex items-center gap-3">
                <span class="grid size-8 place-items-center rounded-full bg-side-ink/10 text-xs font-semibold">{{ Str::of($user->name)->explode(' ')->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->join('') }}</span>
                <span class="min-w-0 text-xs leading-tight"><span class="block truncate font-medium">{{ $user->name }}</span><span class="block truncate text-side-ink/50">{{ $user->email }}</span></span>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="nav-link w-full"><x-icon name="logout" /> Keluar</button>
            </form>
        </div>
    </aside>
    <div id="scrim" class="fixed inset-0 z-30 bg-black/40 lg:hidden" hidden></div>

    <div class="min-w-0">
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-line bg-paper/85 px-5 py-3 backdrop-blur lg:hidden">
            <button id="menu-btn" class="btn btn-ghost btn-sm" aria-label="Buka menu"><x-icon name="menu" /></button>
            <span class="font-display font-semibold">{{ config('kit.name') }}</span>
            <span class="w-9"></span>
        </header>
        <main class="mx-auto max-w-[1180px] px-5 py-8 lg:px-10 lg:py-10">
            <x-flash />
            {{ $slot }}
        </main>
        <p class="px-5 pb-8 text-center text-xs text-muted lg:px-10">{{ config('kit.demo_notice') }}</p>
    </div>
</div>
</body>
</html>
