@if (session('ok'))
    <div class="mb-6 flex items-center gap-2 rounded-[var(--radius-ui)] border border-ok/25 bg-ok/10 px-4 py-3 text-sm text-ok fade-up" role="status"><x-icon name="check" /> {{ session('ok') }}</div>
@endif
@if (session('error'))
    <div class="mb-6 rounded-[var(--radius-ui)] border border-danger/25 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">{{ session('error') }}</div>
@endif
