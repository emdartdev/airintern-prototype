@php
    $plans = ['starter', 'standard', 'advanced'];
    $features = ['search' => 3, 'booking' => 3, 'pricing' => 2, 'ticketing' => 1, 'cases' => 1, 'assistant' => 2]; // how many plans, counted from the highest
@endphp
<x-layout :title="__('pages.simulators')" :description="__('catalog.sims.lead')">
    <section class="on-ink py-12 lg:py-20"><div class="wrap grid gap-10 lg:grid-cols-[1.2fr_1fr] lg:items-center lg:gap-16">
        <div><h1 class="text-h2! lg:text-6xl!">{{ __('catalog.sims.title') }}</h1><p class="lead mt-5 text-ink-muted">{{ __('catalog.sims.lead') }}</p></div>
        <div dir="ltr" lang="en" class="code rounded-lg border border-ink-line bg-ink-deep p-6 text-lg leading-loose sm:text-xl" aria-hidden="true"><p><span class="text-sign">&gt; </span>115JANDACDXB</p><p class="text-ink-muted">DAC 15JAN DXB</p><p><span class="text-sign">&gt; </span>01Y1</p><p><span class="text-sign">&gt; </span><span class="inline-block h-5 w-3 translate-y-1 bg-sign"></span></p></div>
    </div></section>
    <section class="wrap grid gap-6 py-section lg:grid-cols-[1fr_1.6fr]"><h2>{{ __('catalog.sims.what') }}</h2><div class="grid max-w-prose gap-4 text-lg"><p>{{ __('catalog.sims.what_1') }}</p><p>{{ __('catalog.sims.what_2') }}</p></div></section>
    <section class="bg-white py-section" id="plans"><div class="wrap">
        <nav class="flex flex-wrap gap-2" aria-label="{{ __('home.simulators.choose') }}" lang="en">
            @foreach($systems as $key => $system)<a href="{{ lroute('simulators', ['system' => $key]) }}#plans" @if($key === $current) aria-current="true" @endif class="flex min-h-12 items-center gap-3 rounded-md border-2 border-ink px-5 text-lg font-bold hover:bg-runway-tint aria-[current]:bg-ink aria-[current]:text-white"><span class="code text-sm">{{ $system['code'] }}</span>{{ $system['name'] }}</a>@endforeach
        </nav>
        <h2 class="mt-8">{{ __('catalog.sims.plans', ['name' => $systems[$current]['name']]) }}</h2>
        {{-- Phone: one plan under another. Desktop: a comparison table. --}}
        <div class="mt-8 grid gap-6 lg:hidden">
            @foreach($plans as $i => $plan)
                <section class="rounded-lg border-2 {{ $plan === 'standard' ? 'border-runway' : 'border-line' }} p-6">
                    <h3 class="text-2xl!">{{ __("catalog.sims.plan.$plan") }}</h3><p class="text-slate">{{ __("catalog.sims.for.$plan") }}</p>
                    <p class="mt-3"><x-price :amount="$prices[$current][$plan]" class="text-3xl" /> <span class="text-slate">{{ __('catalog.sims.per_month') }}</span></p>
                    <ul class="mt-4 grid gap-2"><li class="flex gap-3"><x-icon name="check" class="mt-0.5 text-success" />{{ __("catalog.sims.limit.$plan") }}</li>@foreach($features as $f => $n)@if($i >= 3 - $n)<li class="flex gap-3"><x-icon name="check" class="mt-0.5 text-success" />{{ __("catalog.sims.feature.$f") }}</li>@endif @endforeach</ul>
                    <x-button :variant="$plan === 'standard' ? 'primary' : 'outline'" :href="lroute('cart', ['add' => 'sim:'.$current.':'.$plan])" class="mt-5 w-full">{{ __('catalog.sims.choose', ['plan' => __("catalog.sims.plan.$plan")]) }}</x-button>
                </section>
            @endforeach
        </div>
        <table class="mt-8 hidden w-full table-fixed text-start lg:table">
            <caption class="sr-only">{{ __('catalog.sims.compare') }}</caption>
            <thead><tr class="align-bottom"><td class="w-1/3"></td>@foreach($plans as $plan)<th scope="col" class="border-t-8 px-6 pb-6 pt-5 text-start {{ $plan === 'standard' ? 'border-runway bg-runway-tint' : 'border-line' }}"><span class="block text-2xl font-extrabold">{{ __("catalog.sims.plan.$plan") }}</span><span class="block font-normal text-slate">{{ __("catalog.sims.for.$plan") }}</span><span class="mt-4 block"><x-price :amount="$prices[$current][$plan]" class="text-4xl" /></span><span class="block font-normal text-slate">{{ __('catalog.sims.per_month') }}</span></th>@endforeach</tr></thead>
            <tbody>
                <tr class="border-t border-line"><th scope="row" class="py-4 text-start font-bold">{{ __('catalog.sims.practice') }}</th>@foreach($plans as $plan)<td class="px-6 py-4 {{ $plan === 'standard' ? 'bg-runway-tint' : '' }}">{{ __("catalog.sims.limit.$plan") }}</td>@endforeach</tr>
                @foreach($features as $f => $n)<tr class="border-t border-line"><th scope="row" class="py-4 pe-4 text-start font-normal">{{ __("catalog.sims.feature.$f") }}</th>@foreach($plans as $i => $plan)<td class="px-6 py-4 {{ $plan === 'standard' ? 'bg-runway-tint' : '' }}">@if($i >= 3 - $n)<x-icon name="check" class="size-6 text-success" /><span class="sr-only">{{ __('catalog.sims.yes') }}</span>@else<span aria-hidden="true" class="text-slate">–</span><span class="sr-only">{{ __('catalog.sims.no') }}</span>@endif</td>@endforeach</tr>@endforeach
                <tr class="border-t border-line"><td></td>@foreach($plans as $plan)<td class="px-6 py-6 {{ $plan === 'standard' ? 'bg-runway-tint' : '' }}"><x-button :variant="$plan === 'standard' ? 'primary' : 'outline'" :href="lroute('cart', ['add' => 'sim:'.$current.':'.$plan])" class="w-full">{{ __('catalog.sims.choose', ['plan' => __("catalog.sims.plan.$plan")]) }}</x-button></td>@endforeach</tr>
            </tbody>
        </table>
    </div></section>
    <section class="wrap grid gap-10 py-section lg:grid-cols-2 lg:gap-16">
        <div>
            <h2 class="text-h3!">{{ __('catalog.sims.open', ['name' => $systems[$current]['name']]) }}</h2>
            @if(config("academy.simulators.$current.live"))
                <x-button :href="config('academy.simulators.'.$current.'.url')" class="mt-5">{{ __('catalog.sims.open', ['name' => $systems[$current]['name']]) }}<x-icon name="external-link" /></x-button>
            @else
                <p class="mt-3 text-slate">{{ __('catalog.sims.soon_body') }}</p>
                <p class="mt-5 inline-flex min-h-12 items-center gap-3 rounded-md border-2 border-dashed border-field px-5 font-bold text-slate"><x-icon name="clock" />{{ __('home.simulators.soon') }}</p>
            @endif
        </div>
        <x-form :button="__('catalog.sims.notify')" variant="outline" :done-title="__('catalog.sims.notify_done')" :again="false"><x-field name="email" type="email" /></x-form>
    </section>
</x-layout>
