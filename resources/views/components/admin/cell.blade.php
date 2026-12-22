{{-- One value in an admin list. kind comes from AdminSections columns. --}}
@props(['kind', 'value', 'row'])
@php([$kind, $arg] = array_pad(explode(':', $kind, 2), 2, null))
@switch($kind)
    @case('text')<span class="line-clamp-2">{{ \App\Prototype\Content::localize($value) }}</span>@break
    @case('code')<span class="code text-sm whitespace-nowrap">{{ $value }}</span>@break
    @case('price')<x-price :amount="$value" />@break
    @case('date')<span class="whitespace-nowrap">{{ ldate($value) }}</span>@break
    @case('in')<span class="whitespace-nowrap">{{ ldate(today()->addDays($value)) }}</span>@break
    @case('days')<span class="whitespace-nowrap">{{ tcount('admin.day_ago', $value) }}</span>@break
    @case('status')<x-admin.badge :status="$value" />@break
    @case('option'){{ trans()->has("$arg.$value") ? __("$arg.$value") : $value }}@break
    @case('course'){{ $content->course($value)['title'] ?? $value }}@break
    @case('product'){{ $content->product($value)['title'] ?? $value }}@break
    @default<bdi>{{ is_int($value) ? num($value) : $value }}</bdi>
@endswitch
