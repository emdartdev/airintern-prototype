@php($past = $event['in'] < 0)
<x-layout :title="$event['title']" :description="$event['summary']">
    <div class="wrap grid gap-12 pb-section pt-8 lg:grid-cols-[1.3fr_1fr] lg:gap-20 lg:pt-12">
        <div>
            <a href="{{ lroute('events.index') }}" class="go"><x-icon name="arrow-right" flip class="size-5 rotate-180" />{{ __('pages.events.index') }}</a>
            <h1 class="mt-3 text-h2!">{{ $event['title'] }}</h1>
            <p class="lead mt-4 text-slate">{{ $event['summary'] }}</p>
            @if($past && $event['recording'] && ! $event['demo'])<x-demo :item="[...$event, 'demo' => ['embed' => embed($event['recording_url'] ?? null), 'poster' => null]]" :label="__('catalog.events.watch')" class="mt-8 overflow-hidden rounded-lg" />
            @elseif($event['demo'])<x-demo :item="$event" class="mt-8 overflow-hidden rounded-lg" />
            @else<x-thumb :thumb="$event['thumb']" class="mt-8 rounded-lg" eager />
            @endif
            <dl class="mt-8 flex flex-wrap gap-x-12 gap-y-4 border-y-2 border-ink py-5">
                <div><dt class="text-sm text-slate">{{ __('catalog.events.'.$event['type']) }}</dt><dd class="text-lg font-bold">{{ ldate($event['date']) }}</dd></div>
                <div><dt class="text-sm text-slate">{{ __('catalog.events.tz') }}</dt><dd dir="ltr" class="text-lg font-bold tabular-nums">{{ digits($event['date']->isoFormat('HH:mm')) }} – {{ digits($event['date']->addMinutes($event['minutes'])->isoFormat('HH:mm')) }}</dd></div>
                <div><dt class="text-sm text-slate">{{ __('ui.price') }}</dt><dd class="text-lg font-bold">@if($event['price'])<x-price :amount="$event['price']" />@else{{ __('catalog.free') }}@endif</dd></div>
                @if($event['type'] === 'in_person')<div><dt class="text-sm text-slate">{{ __('info.contact.office') }}</dt><dd class="text-lg font-bold">{{ config('academy.contact.address') }}</dd></div>@endif
            </dl>
            <h2 class="mt-10 text-h3!">{{ __('catalog.events.about') }}</h2>
            <ul class="mt-4 grid gap-3 text-lg">@foreach($event['points'] as $point)<li class="flex gap-3"><x-icon name="check" class="mt-1 text-success" />{{ $point }}</li>@endforeach</ul>
            <p class="mt-8">{{ __('catalog.events.speaker') }}: <a class="font-bold text-runway underline underline-offset-4" href="{{ lroute('team.show', $event['team']['slug']) }}">{{ $event['team']['name'] }}</a>, {{ $event['team']['role'] }}</p>
        </div>
        @unless($past)
            <section class="self-start rounded-lg bg-white p-6 shadow-float sm:p-8 lg:mt-16" aria-labelledby="register">
                <h2 id="register" class="text-2xl!">{{ $event['seats'] ? __('catalog.events.register') : __('catalog.events.full') }}</h2>
                <p class="mt-2 text-slate">{{ $event['seats'] ? tcount('catalog.events.seats', $event['seats']) : __('catalog.events.full_body') }}</p>
                <x-form class="mt-6" :button="$event['seats'] ? __('catalog.events.register') : __('info.contact.send')" :done-title="$event['seats'] ? __('catalog.events.done') : __('info.contact.done')" :done-body="$event['seats'] ? __('catalog.events.done_body') : __('catalog.events.full_body')" :again="false">
                    @if($event['seats'])<x-field name="name" /><x-field name="phone" type="tel" />@endif
                    <x-field name="email" type="email" />
                </x-form>
            </section>
        @endunless
    </div>
</x-layout>
