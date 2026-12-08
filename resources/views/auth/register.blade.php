<x-layouts.auth title="Daftar" :image="config('kit.auth_image')" :quote="config('kit.auth_quote')">
    <h1 class="font-display text-3xl font-semibold tracking-tight">Buat akun</h1>
    <p class="mt-2 text-sm text-muted">Akun baru otomatis berperan sebagai user.</p>
    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4">@csrf
        <x-field label="Nama lengkap" name="name" autocomplete="name" required />
        <x-field label="Email" name="email" type="email" autocomplete="email" required />
        <x-field label="Password" name="password" type="password" autocomplete="new-password" hint="Minimal 8 karakter." required />
        <x-field label="Ulangi password" name="password_confirmation" type="password" autocomplete="new-password" required />
        <button class="btn btn-primary w-full">Daftar</button>
    </form>
    <p class="mt-6 text-sm text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-brand hover:underline">Masuk</a></p>
</x-layouts.auth>
