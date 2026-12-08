<x-layouts.app title="Pengguna">
    <x-page-header eyebrow="Admin" title="Pengguna" subtitle="Kelola akun admin dan user.">
        <x-slot:actions><a href="{{ route('admin.users.create') }}" class="btn btn-primary"><x-icon name="plus" /> Tambah akun</a></x-slot:actions>
    </x-page-header>
    <form class="mb-4 flex flex-wrap gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" class="input max-w-xs">
        <select name="role" class="input w-auto"><option value="">Semua peran</option><option value="admin" @selected(request('role') === 'admin')>Admin</option><option value="user" @selected(request('role') === 'user')>User</option></select>
        <button class="btn btn-ghost">Filter</button>
    </form>
    <div class="panel overflow-x-auto">
        @if ($users->isEmpty())
            <x-empty title="Tidak ada akun" icon="users" />
        @else
        <table class="table">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td class="font-medium">{{ $u->name }}</td>
                    <td class="text-muted">{{ $u->email }}</td>
                    <td><x-badge :tone="$u->isAdmin() ? 'brand' : 'neutral'">{{ ucfirst($u->role) }}</x-badge></td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-ghost btn-sm">Edit</a>
                        @unless ($u->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" data-confirm="Hapus akun {{ $u->name }}?">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.app>
