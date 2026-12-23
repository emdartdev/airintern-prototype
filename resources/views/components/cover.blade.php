{{-- Ebook cover: the uploaded image, or a typographic cover until there is one. --}}
@props(['ebook'])
@if($ebook['thumb']['image'])
    <div {{ $attributes->class('aspect-[3/4] overflow-hidden rounded-sm border border-ink/15 p-0! shadow-float') }}><img src="{{ asset($ebook['thumb']['image']) }}" alt="" loading="lazy" class="size-full object-cover"></div>
@else
@php($tone = ['ink' => 'bg-ink text-white', 'sign' => 'bg-sign text-ink', 'runway' => 'bg-runway text-white', 'white' => 'bg-white text-ink'][$ebook['tone']])
<div {{ $attributes->class("flex aspect-[3/4] flex-col justify-between overflow-hidden rounded-sm border border-ink/15 p-5 shadow-float $tone") }} aria-hidden="true">
    <span class="text-2xl font-extrabold leading-tight" style="font-family: var(--font-head)">{{ $ebook['title'] }}</span>
    <x-icon :name="$ebook['icon']" class="mx-auto h-auto! w-2/5! stroke-[1.25]" />
    <span class="border-t-4 border-current pt-3 text-sm">Tiketo Academy</span>
</div>
@endif
