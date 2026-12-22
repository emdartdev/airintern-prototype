{{-- Three-letter course code, used the way airports use theirs. size: sm | md | lg --}}
@props(['code', 'size' => 'md'])
<span lang="en" {{ $attributes->class(['code-tile', ['sm' => 'h-7 px-2 text-xs', 'md' => 'h-11 w-16 text-lg', 'lg' => 'h-20 px-5 text-5xl sm:h-24 sm:text-6xl'][$size]]) }}>{{ $code }}</span>
