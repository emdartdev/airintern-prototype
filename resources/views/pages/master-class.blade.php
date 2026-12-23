<x-layout :title="$class['title']" :description="$class['summary']">
    <section class="on-ink py-12 lg:py-16">
        <div class="wrap grid items-end gap-8 lg:grid-cols-[1fr_26rem]">
            <div><a href="{{ lroute('master-classes.index') }}" class="go"><x-icon name="arrow-right" flip class="size-5 rotate-180" />{{ __('pages.master-classes.index') }}</a>
                <h1 class="mt-3 text-h2! lg:text-6xl!">{{ $class['title'] }}</h1><p class="lead mt-4 text-ink-muted">{{ $class['summary'] }}</p></div>
            <div class="overflow-hidden rounded-lg bg-white text-ink [--focus:var(--color-runway)]">@if($class['demo'])<x-demo :item="$class" />@else<x-thumb :thumb="$class['thumb']" eager />@endif<div class="p-6">
                <p class="text-xl font-bold">{{ ldate($class['date']) }}</p>
                <p>{{ digits($class['date']->isoFormat('HH:mm')) }}, {{ tcount('catalog.mc.hours', $class['hours']) }}<span class="block text-sm text-slate">{{ __('catalog.events.tz') }}</span></p>
                <p class="mt-3 flex items-baseline justify-between"><x-price :amount="$class['price']" class="text-3xl" /><span @class(['font-bold text-warning' => $class['seats'] < 5])>{{ tcount('catalog.events.seats', $class['seats']) }}</span></p>
                <x-button :href="lroute('cart', ['add' => 'mc:'.$class['slug']])" class="mt-4 w-full">{{ __('catalog.mc.reserve') }}</x-button></div>
            </div>
        </div>
    </section>
    <div class="wrap grid gap-14 py-section lg:grid-cols-[1.4fr_1fr]">
        <section><h2 class="text-h3!">{{ __('catalog.mc.agenda') }}</h2>
            <ol class="mt-6">@foreach($class['agenda'] as [$time, $topic])<li class="grid grid-cols-[4.5rem_1fr] gap-4 border-t border-line py-4 last:border-b"><time dir="ltr" class="text-lg font-bold tabular-nums">{{ digits($time) }}</time><span class="text-lg">{{ $topic }}</span></li>@endforeach</ol></section>
        <div class="grid content-start gap-10">
            <section><h2 class="text-xl!">{{ __('catalog.mc.know') }}</h2><p class="mt-2">{{ $class['know'] }}</p></section>
            <section><h2 class="text-xl!">{{ __('catalog.mc.take') }}</h2><ul class="mt-2 grid gap-2">@foreach($class['take'] as $line)<li class="flex gap-3"><x-icon name="file-text" class="mt-0.5 text-runway" />{{ $line }}</li>@endforeach</ul></section>
            <section><h2 class="text-xl!">{{ __('course.instructor') }}</h2><p class="mt-2"><a class="font-bold text-runway underline underline-offset-4" href="{{ lroute('team.show', $class['team']['slug']) }}">{{ $class['team']['name'] }}</a><span class="block text-slate">{{ $class['team']['role'] }}</span></p></section>
        </div>
    </div>
</x-layout>
