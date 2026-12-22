{{-- One icon set: Lucide, stored in resources/svg/icons. Decorative by default. --}}
@props(['name', 'set' => 'icons', 'flip' => false])
@php
    static $svgs = [];
    if (! isset($svgs["$set/$name"])) {
        $raw = preg_replace(['/<!--.*?-->/s', '/<title>.*?<\/title>/', '/\s+/'], ['', '', ' '], file_get_contents(resource_path("svg/$set/$name.svg")));
        // Remove size and class from the root tag only; inner shapes keep theirs.
        $svgs["$set/$name"] = preg_replace_callback('/<svg[^>]*>/', fn ($m) => preg_replace('/\s(class|width|height|role)="[^"]*"/', '', $m[0]), $raw);
    }
    $svg = $svgs["$set/$name"];
    $classes = $attributes->class(['shrink-0', 'size-5' => ! str_contains($attributes->get('class', ''), 'size-'), 'rtl:-scale-x-100' => $flip])->get('class');
@endphp
{!! str_replace('<svg', '<svg aria-hidden="true" class="'.e($classes).'" '.$attributes->except('class').''.($set === 'brands' ? ' fill="currentColor"' : ''), trim($svg)) !!}
