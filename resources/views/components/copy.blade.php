@props(['text', 'label', 'variant' => 'outline'])
<button type="button" x-data="copy(@js($text))" @click="run" {{ $attributes->class("btn btn-$variant") }}><x-icon name="copy" x-show="!done" /><x-icon name="check" x-show="done" x-cloak /><span x-text="done ? @js(__('student.cert.copied')) : @js($label)" aria-live="polite">{{ $label }}</span></button>
