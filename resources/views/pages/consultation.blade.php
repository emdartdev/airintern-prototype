@php
    $days = collect(range(1, 7))->map(fn ($i) => today()->addDays($i))->reject(fn ($d) => $d->isFriday())->take(5)->mapWithKeys(fn ($d) => [$d->toDateString() => digits($d->locale(app()->getLocale())->isoFormat('ddd D MMM'))])->all();
@endphp
<x-layout :title="__('pages.consultation')" :description="__('info.consult.lead')">
    <div class="wrap grid gap-14 pb-section pt-10 lg:grid-cols-2 lg:gap-24 lg:pt-16">
        <div><h1 class="text-h2! lg:text-6xl!">{{ __('info.consult.title') }}</h1><p class="lead mt-4 text-slate">{{ __('info.consult.lead') }}</p>
            <h2 class="mt-12 text-h3!">{{ __('info.consult.happens') }}</h2>
            <ol class="route mt-6">@foreach(__('info.consult.step') as $i => $step)<li><h3>{{ $step }}</h3><p class="mt-1 text-slate">{{ __("info.consult.step_body.$i") }}</p></li>@endforeach</ol></div>
        <section class="self-start rounded-lg bg-white p-6 shadow-float sm:p-8" aria-label="{{ __('home.consult.cta') }}">
            <x-form :button="__('home.consult.cta')" :done-title="__('info.consult.done')" :done-body="__('info.consult.done_body')" :again="false">
                <x-field name="goal" type="choices" :label="__('info.consult.goal')" :options="__('info.consult.goals')" />
                <x-field name="day" type="choices" :label="__('info.consult.day')" :options="$days" />
                <x-field name="time" type="choices" :label="__('info.consult.time').', '.__('catalog.events.tz')" :options="array_map('digits', ['11' => '11:00', '15' => '15:00', '18' => '18:00', '20' => '20:00'])" />
                <x-field name="name" /><x-field name="phone" type="tel" />
            </x-form></section>
    </div>
</x-layout>
