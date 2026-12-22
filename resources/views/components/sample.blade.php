{{-- Marks content that must be replaced before launch. --}}
<p {{ $attributes->class('inline-flex items-center gap-2 rounded-sm bg-warning-tint px-3 py-1.5 text-sm text-warning') }}><x-icon name="info" class="size-4" />{{ $slot }}</p>
