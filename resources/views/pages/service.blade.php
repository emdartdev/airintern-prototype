<x-layout :title="__('home.services.items.'.$service.'.title')" :description="__('home.services.items.'.$service.'.body')">
    <div class="wrap grid gap-14 pb-section pt-8 lg:grid-cols-[1.2fr_1fr] lg:gap-20 lg:pt-12">
        <div>
            <a href="{{ lroute('services.index') }}" class="go"><x-icon name="arrow-right" flip class="size-5 rotate-180" />{{ __('pages.services.index') }}</a>
            <h1 class="mt-3 text-h2! lg:text-5xl!">{{ __("home.services.items.$service.title") }}</h1><p class="lead mt-4 text-slate">{{ __("home.services.items.$service.body") }}</p>
            <h2 class="mt-12 text-h3!">{{ __('info.services.get') }}</h2>
            <ul class="mt-4 border-y-2 border-ink">@foreach($includes as $line)<li class="flex gap-4 border-b border-line py-4 text-lg last:border-b-0"><x-icon name="check" class="mt-1 text-success" />{{ $line }}</li>@endforeach</ul>
            <h2 class="mt-12 text-h3!">{{ __('info.services.how') }}</h2>
            <ol class="route mt-6">@foreach(__('info.services.step') as $step)<li class="text-lg">{{ $step }}</li>@endforeach</ol>
        </div>
        <section id="quote" class="self-start rounded-lg bg-white p-6 shadow-float sm:p-8 lg:sticky lg:top-24"><h2 class="text-2xl! mb-5">{{ __('info.services.quote') }}</h2>
            <x-form :button="__('info.services.quote')" :done-title="__('info.services.done')">
                <x-field name="service" type="select" :label="__('info.services.which')" :value="$service" :options="collect($services)->mapWithKeys(fn ($s) => [$s => __('home.services.items.'.$s.'.title')])->all()" />
                <x-field name="company" /><x-field name="name" /><x-field name="phone" type="tel" /><x-field name="email" type="email" :required="false" />
                <x-field name="need" type="textarea" :label="__('info.services.need')" :hint="__('info.services.need_hint')" />
            </x-form></section>
    </div>
    <nav class="bg-white py-12" aria-label="{{ __('info.services.other') }}"><div class="wrap"><h2 class="text-xl!">{{ __('info.services.other') }}</h2><div class="mt-3 flex flex-wrap gap-x-8">@foreach(array_diff($services, [$service]) as $s)<a class="inline-flex min-h-11 items-center font-bold text-runway underline underline-offset-4" href="{{ lroute('services.show', $s) }}">{{ __("home.services.items.$s.title") }}</a>@endforeach</div></div></nav>
</x-layout>
