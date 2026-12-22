{{-- One form field with label, hint and error. Must sit inside <x-form>. --}}
@props(['name', 'label' => null, 'type' => 'text', 'required' => true, 'hint' => null, 'options' => [], 'value' => null, 'autocomplete' => null, 'rule' => null])
@php
    $label ??= __("forms.$name");
    $id = 'f-'.$name;
    $common = 'id="'.$id.'" name="'.$name.'" '.($required ? 'required ' : '').($rule ? 'data-rule="'.$rule.'" ' : '').'aria-describedby="'.$id.'-help" :aria-invalid="!!errors[\''.$name.'\']" @input="check($el)"';
@endphp
<div {{ $attributes }}>
    @if($type === 'choices')
        <fieldset>
            <legend class="mb-2 font-bold">{{ $label }}</legend>
            <div class="flex flex-wrap gap-2">
                @foreach($options as $key => $text)
                    <label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-md border border-field bg-white px-4 py-2 has-checked:border-runway has-checked:bg-runway-tint has-checked:font-bold has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-runway">
                        <input type="radio" class="size-4 accent-runway" name="{{ $name }}" value="{{ $key }}" @if($required) required @endif @checked((string) $value === (string) $key) @change="check($el)">{{ $text }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    @elseif($type === 'checkbox')
        <label class="flex min-h-11 cursor-pointer items-start gap-3 py-2"><input type="checkbox" class="mt-1 size-5 shrink-0 accent-runway" {!! $common !!}><span>{{ $label }}</span></label>
    @else
        <label for="{{ $id }}" class="mb-1.5 block font-bold">{{ $label }}@unless($required) <span class="font-normal text-slate">({{ __('forms.optional') }})</span>@endunless</label>
        @if($type === 'textarea')
            <textarea class="field py-3" rows="4" {!! $common !!}>{{ $value }}</textarea>
        @elseif($type === 'select')
            <select class="field" {!! $common !!}><option value="">{{ __('forms.choose') }}</option>@foreach($options as $key => $text)<option value="{{ $key }}" @selected((string) $value === (string) $key && $value !== null)>{{ $text }}</option>@endforeach</select>
        @elseif($type === 'password')
            <div class="relative" x-data="{ show: false }"><input class="field pe-14" :type="show ? 'text' : 'password'" type="password" autocomplete="{{ $autocomplete }}" {!! $common !!}><button type="button" @click="show = !show" :aria-pressed="show" class="absolute end-0 top-0 grid size-12 place-items-center" aria-label="{{ __('shop.auth.show') }}"><x-icon name="eye" /></button></div>
        @else
            <input class="field @if(in_array($type, ['email', 'tel', 'url', 'number'])) rtl:text-right @endif" @if(in_array($type, ['email', 'tel', 'url', 'number'])) dir="ltr" @endif type="{{ $type }}" value="{{ $value }}" autocomplete="{{ $autocomplete ?? ['name' => 'name', 'email' => 'email', 'phone' => 'tel'][$name] ?? 'off' }}" {!! $common !!}>
        @endif
    @endif
    <div id="{{ $id }}-help">
        @if($hint)<p class="mt-1.5 text-sm text-slate">{{ $hint }}</p>@endif
        <p class="mt-1.5 flex items-start gap-2 text-sm font-bold text-error" x-show="errors['{{ $name }}']" x-cloak><x-icon name="triangle-alert" class="mt-0.5 size-4" /><span x-text="errors['{{ $name }}']"></span></p>
    </div>
</div>
