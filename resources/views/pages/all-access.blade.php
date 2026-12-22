@php
    $open = $campaign && $campaign['active'];
    $months = ['6m' => 6, '1y' => 12, '2y' => 24];
@endphp
<x-layout :title="__('pages.all-access')" :description="__('home.campaign.body')">
    @if($open)
        <section class="bg-sign py-12 [--focus:var(--color-ink)] lg:py-20"><div class="wrap grid gap-10 lg:grid-cols-[1.4fr_1fr] lg:items-end">
            <div><h1>{{ __('home.campaign.title') }}</h1><p class="lead mt-5">{{ __('home.campaign.body') }}</p></div>
            <div><x-countdown :ends="$campaign['ends']" /><p class="mt-3 font-bold">{{ __('home.campaign.ends', ['date' => ldate($campaign['ends'])]) }}</p></div>
        </div></section>
        <div class="wrap grid gap-14 py-section lg:grid-cols-[1fr_1.2fr] lg:gap-20">
            <section class="self-start lg:sticky lg:top-28"><h2 class="text-h3!">{{ __('catalog.access.choose') }}</h2>
                <x-plan-choice class="mt-6" :plans="$campaign['prices']" type="access" :labels="__('home.campaign.plans')" :notes="collect($campaign['prices'])->map(fn ($p, $k) => __('catalog.access.monthly', ['price' => taka($p / $months[$k])]))->all()" default="1y" :button="__('catalog.access.get')" />
                <p class="mt-3 text-sm text-slate">{{ __('course.buy.pay') }}</p></section>
            <div class="grid gap-14">
                <section><h2 class="text-h3!">{{ __('catalog.access.covered') }}: {{ tcount('ui.courses_count', $courses->count()) }}</h2>
                    <ul class="mt-5 grid gap-x-8 sm:grid-cols-2">@foreach($courses as $c)<li class="border-t border-line"><a href="{{ $c['url'] }}" class="flex min-h-14 items-center gap-4 py-2 font-bold leading-snug hover:text-runway hover:underline"><x-code-tile :code="$c['code']" size="sm" />{{ $c['title'] }}</a></li>@endforeach</ul></section>
                <section><h2 class="text-xl!">{{ __('catalog.access.not') }}</h2><p class="mt-2">{{ __('catalog.access.not_list') }}</p></section>
                <section><h2 class="text-xl!">{{ __('catalog.access.terms') }}</h2><ul class="mt-3 grid list-disc gap-2 ps-5">@foreach(__('catalog.access.term') as $term)<li>{{ $term }}</li>@endforeach</ul></section>
            </div>
        </div>
    @else
        <section class="wrap grid gap-12 py-section lg:grid-cols-2 lg:gap-20">
            <div><h1 class="text-h2!">{{ __('home.campaign.ended') }}</h1>@if($campaign)<p class="mt-3 text-slate">{{ __('catalog.access.ended_on', ['date' => ldate($campaign['ends'])]) }}</p>@endif<p class="lead mt-4">{{ __('home.campaign.ended_body') }}</p><x-button :href="lroute('courses.index')" class="mt-6">{{ __('home.featured.all') }}</x-button></div>
            <div class="rounded-lg bg-white p-6 sm:p-8"><h2 class="text-xl! mb-5">{{ __('catalog.access.tell') }}</h2><x-form :button="__('catalog.access.tell')" variant="outline" :done-title="__('catalog.access.tell_done')" :again="false"><x-field name="email" type="email" /></x-form></div>
        </section>
    @endif
</x-layout>
