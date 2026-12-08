@props(['title' => null, 'image' => null, 'quote' => null])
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
<div class="grid min-h-screen lg:grid-cols-[1fr_1.05fr]">
    <div class="flex flex-col px-6 py-8 sm:px-12">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
            <span class="grid size-8 place-items-center rounded-[var(--radius-ui)] bg-brand font-display text-xs font-semibold text-brand-ink">{{ config('kit.logo') }}</span>
            <span class="font-display text-lg font-semibold">{{ config('kit.name') }}</span>
        </a>
        <div class="mx-auto my-auto w-full max-w-[380px] py-12 fade-up">{{ $slot }}</div>
        <p class="text-xs text-muted">{{ config('kit.demo_notice') }}</p>
    </div>
    <div class="relative hidden overflow-hidden bg-side lg:block">
        @if ($image)
            <img src="{{ $image }}" alt="" class="absolute inset-0 size-full object-cover opacity-90">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
        @endif
        @if ($quote)
            <p class="absolute bottom-10 left-10 right-10 font-display text-3xl leading-snug text-white">{{ $quote }}</p>
        @endif
    </div>
</div>
</body>
</html>
