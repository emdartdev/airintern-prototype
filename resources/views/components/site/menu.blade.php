{{-- Dropdown for the desktop header. --}}
@props(['label', 'align' => 'start', 'name' => null])
<div class="relative" x-data="{ open: false }" @keydown.escape="if (open) { open = false; $refs.button.focus() }" @click.outside="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
    <button type="button" x-ref="button" @click="open = !open" :aria-expanded="open" aria-expanded="false" @if($name) aria-label="{{ $name }}" @endif class="flex h-11 items-center gap-1 rounded-sm px-2.5 font-semibold whitespace-nowrap hover:bg-ink-soft">
        {{ $label }}<x-icon name="chevron-down" class="size-4 opacity-70" />
    </button>
    <div x-show="open" x-cloak @class(['absolute top-full z-40 mt-2 grid min-w-56 rounded-md bg-white p-2 text-ink shadow-float [--focus:var(--color-runway)]', 'start-0' => $align === 'start', 'end-0' => $align === 'end'])>
        {{ $slot }}
    </div>
</div>
