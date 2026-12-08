@props(['title' => 'Belum ada data', 'icon' => 'folder'])
<div class="px-6 py-14 text-center">
    <span class="mx-auto mb-3 grid size-11 place-items-center rounded-full bg-ink/[.05] text-muted"><x-icon :name="$icon" class="size-5" /></span>
    <p class="font-medium">{{ $title }}</p>
    @if ($slot->isNotEmpty())<p class="mt-1 text-sm text-muted">{{ $slot }}</p>@endif
</div>
