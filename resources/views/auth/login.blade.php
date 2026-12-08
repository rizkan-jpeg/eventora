<x-layouts.auth title="Masuk" :image="config('kit.auth_image')" :quote="config('kit.auth_quote')">
    <h1 class="font-display text-3xl font-semibold tracking-tight">Selamat datang kembali</h1>
    <p class="mt-2 text-sm text-muted">Masuk untuk melanjutkan ke {{ config('kit.name') }}.</p>
    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4">@csrf
        <x-field label="Email" name="email" type="email" autocomplete="email" required autofocus />
        <x-field label="Password" name="password" type="password" autocomplete="current-password" required />
        <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" class="accent-[var(--color-brand)]"> Ingat saya</label>
        <button class="btn btn-primary w-full">Masuk</button>
    </form>
    <div class="mt-6 rounded-[var(--radius-ui)] border border-dashed border-line px-4 py-3 text-xs text-muted">
        <p class="mb-1 font-medium text-ink">Akun demo</p>
        <p>Admin: <code>admin@demo.test</code> · User: <code>user@demo.test</code></p>
        <p>Password: <code>password</code></p>
    </div>
    <p class="mt-6 text-sm text-muted">Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-brand hover:underline">Daftar</a></p>
</x-layouts.auth>
