<x-layouts.app :title="$user->exists ? 'Edit akun' : 'Tambah akun'">
    <x-page-header eyebrow="Pengguna" :title="$user->exists ? 'Edit akun' : 'Tambah akun'" />
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="panel max-w-xl space-y-4 p-6">@csrf
        @if ($user->exists) @method('PUT') @endif
        <x-field label="Nama" name="name" :value="$user->name" required />
        <x-field label="Email" name="email" type="email" :value="$user->email" required />
        <x-field label="Peran" name="role" type="select" :value="$user->role" :options="['user' => 'User', 'admin' => 'Admin']" />
        <x-field label="Password" name="password" type="password" :hint="$user->exists ? 'Kosongkan jika tidak diubah.' : 'Minimal 8 karakter.'" />
        <div class="flex gap-2 pt-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
