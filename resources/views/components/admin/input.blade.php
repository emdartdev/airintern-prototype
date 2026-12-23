{{-- One admin field. Kinds are listed in AdminSections. --}}
@props(['name', 'kind' => 'text', 'value' => null, 'options' => [], 'required' => false, 'label' => null, 'hint' => null, 'model' => null])
@php
    $label ??= __("admin.f.$name");
    $dots = str_replace(['[', ']'], ['.', ''], $name);
    $id = 'a-'.str_replace('.', '-', $dots);
    $many = in_array($kind, ['t4', 't4long', 'lines', 'agenda'], true);
    $long = in_array($kind, ['t4long', 'lines', 'agenda', 'long', 'body'], true);
    $hint ??= ['lines' => __('admin.line_hint'), 'agenda' => __('admin.agenda_hint'), 'body' => __('admin.english_only').' '.__('admin.heading_hint'), 'image' => __('admin.h.image'), 'demo' => __('admin.h.demo'), 'meeting' => __('admin.h.meeting')][$kind] ?? ($name === 'recording_url' ? __('admin.h.recording') : null);
    $error = $errors->first($many ? "$dots.*" : $dots);
    $text = fn ($code) => old("$dots.$code", match ($kind) {
        'lines' => implode("\n", array_map(fn ($l) => $l[$code] ?? '', $value ?? [])),
        'agenda' => implode("\n", array_map(fn ($l) => $l[0].' '.($l[1][$code] ?? $l[1]['en']), $value ?? [])),
        default => is_array($value) ? ($value[$code] ?? '') : ($code === 'en' ? $value : ''),
    });
    $plain = $many || $kind === 'image' ? null : old($dots, match ($kind) {
        'day' => $value === null ? '' : today()->addDays($value)->toDateString(),
        'datetime' => $value ? \Carbon\CarbonImmutable::parse($value)->format('Y-m-d\TH:i') : '',
        'body' => implode("\n\n", array_map(fn ($b) => '## '.$b[0]."\n".implode("\n\n", (array) $b[1]), $value ?? [])),
        'toggle' => $value, default => \App\Prototype\Content::localize($value),
    });
    $type = ['day' => 'date', 'date' => 'date', 'datetime' => 'datetime-local', 'time' => 'time', 'number' => 'number', 'email' => 'email', 'tel' => 'tel', 'url' => 'url', 'demo' => 'url', 'meeting' => 'url'][$kind] ?? 'text';
    $aria = 'aria-describedby="'.$id.'-help"'.($error ? ' aria-invalid="true"' : '').($required ? ' required' : '');
@endphp
<div {{ $attributes->class(['sm:col-span-2' => $many || $long || in_array($kind, ['toggle', 'image'], true)]) }}>
    @if($kind === 'toggle')
        <label class="flex min-h-11 cursor-pointer items-center gap-3 font-bold"><input type="checkbox" name="{{ $name }}" value="1" class="size-5 shrink-0 accent-runway" @checked($errors->any() ? old($dots) : $value) @if($model) x-model="{{ $model }}" @endif>{{ $label }}</label>
    @elseif($kind === 'image')
        <div x-data="picture(@js($value ? asset($value) : ''))" @if($model) x-effect="{{ $model }} = src" @endif>
            <p id="{{ $id }}-label" class="mb-1 text-sm font-bold">{{ $label }}@unless($required) <span class="font-normal text-slate">({{ __('forms.optional') }})</span>@endunless</p>
            <div class="flex flex-wrap items-center gap-4 rounded-md border border-dashed border-field bg-white p-3">
                <span class="grid aspect-video w-44 shrink-0 place-items-center overflow-hidden rounded-sm bg-paper text-center text-sm text-slate"><img x-show="src" x-cloak :src="src || null" alt="" class="size-full object-contain"><span x-show="!src">{{ __('admin.img.none') }}</span></span>
                <div class="flex flex-wrap gap-2"><label class="btn btn-outline min-h-11! cursor-pointer text-sm has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-runway"><x-icon name="upload" /><span x-text="src ? @js(__('admin.img.change')) : @js(__('admin.img.choose'))">{{ __('admin.img.choose') }}</span><input type="file" x-ref="file" id="{{ $id }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" @change="pick" aria-labelledby="{{ $id }}-label" {!! $aria !!} class="sr-only"></label>
                    <button type="button" x-show="src" x-cloak @click="clear" class="min-h-11 px-3 text-sm font-bold text-error underline underline-offset-4">{{ __('admin.img.remove') }}</button><input type="hidden" name="{{ $name }}_remove" :value="gone ? 1 : 0" value="0"></div>
            </div>
            <div id="{{ $id }}-help"><p class="mt-1 text-sm text-slate">{{ $hint }}</p><p x-show="bad" x-cloak role="alert" class="mt-1 text-sm font-bold text-error">{{ __('admin.err.image') }}</p>@if($error)<p class="mt-1 flex items-start gap-2 text-sm font-bold text-error"><x-icon name="triangle-alert" class="mt-0.5 size-4" />{{ $error }}</p>@endif</div>
        </div>
    @else
        <label for="{{ $id }}{{ $many ? '-en' : '' }}" @if($many) :for="'{{ $id }}-' + lang" @endif class="mb-1 block text-sm font-bold">{{ $label }}@unless($required) <span class="font-normal text-slate">({{ __('forms.optional') }})</span>@endunless</label>
        @if($many)
            @foreach(config('academy.locales') as $code => $l)
                @php($common = 'id="'.$id.'-'.$code.'" name="'.$name.'['.$code.']" lang="'.$l['html'].'" dir="'.$l['dir'].'" x-show="lang === \''.$code.'\'" '.($code === 'en' ? $aria : 'x-cloak').($model ? ' x-model="'.$model.'.'.$code.'"' : ''))
                @if($long)<textarea rows="{{ $kind === 't4long' ? 3 : 5 }}" class="field py-2.5" {!! $common !!}>{{ $text($code) }}</textarea>@else<input class="field" value="{{ $text($code) }}" {!! $common !!}>@endif
            @endforeach
        @elseif($kind === 'select')
            <select id="{{ $id }}" name="{{ $name }}" class="field" {!! $aria !!} @if($model) x-model="{{ $model }}" @endif><option value="">{{ __('forms.choose') }}</option>@foreach($options as $k => $t)<option value="{{ $k }}" @selected($plain !== null && (string) $plain === (string) $k)>{{ $t }}</option>@endforeach</select>
        @elseif($long)
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $kind === 'body' ? 14 : 4 }}" @if($kind === 'body') lang="en" dir="ltr" @endif class="field py-2.5" {!! $aria !!}>{{ $plain }}</textarea>
        @else
            <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $plain }}" @if($kind === 'number') min="0" inputmode="numeric" @endif @if($type !== 'text') dir="ltr" @endif autocomplete="off" @if($model) x-model="{{ $model }}" @endif @class(['field', 'rtl:text-right' => $type !== 'text']) {!! $aria !!}>
        @endif
        <div id="{{ $id }}-help">@if($hint)<p class="mt-1 text-sm text-slate">{{ $hint }}</p>@endif @if($error)<p class="mt-1 flex items-start gap-2 text-sm font-bold text-error"><x-icon name="triangle-alert" class="mt-0.5 size-4" />{{ $error }}</p>@endif</div>
    @endif
</div>
