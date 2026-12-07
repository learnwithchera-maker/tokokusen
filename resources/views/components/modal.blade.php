@props([
    'name',
    'title',
    'maxWidth' => 'max-w-lg',
])

<div x-show="{{ $name }}"
     x-cloak
     @keydown.escape.window="{{ $name }} = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/50 backdrop-blur-sm">
    <div @click.away="{{ $name }} = false"
         class="w-full {{ $maxWidth }} rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-xl overflow-hidden">
        <header class="px-6 py-4 border-b border-light-outline-variant bg-light-surface-container-low flex items-center justify-between">
            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $title }}</h3>
            <button type="button" @click="{{ $name }} = false" class="text-light-on-surface-variant hover:text-light-on-surface">
                <span class="material-symbols-outlined text-title-lg">close</span>
            </button>
        </header>
        <div class="p-6 max-h-[80vh] overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>
