<x-layout :title="__('pages.affiliate')" :description="__('info.affiliate.lead')">
    <div class="wrap pt-10 lg:pt-16"><h1 class="max-w-4xl text-h2! lg:text-6xl!">{{ __('info.affiliate.title') }}</h1><p class="lead mt-4 text-slate">{{ __('info.affiliate.lead') }}</p>
        <div class="mt-10 flex items-start gap-5 rounded-lg bg-white p-6 sm:p-8"><x-icon name="award" class="size-10 text-runway" /><div><h2 class="text-xl!">{{ __('info.affiliate.who') }}</h2><p class="mt-1 text-lg">{{ __('info.affiliate.who_body') }}</p></div></div></div>
    <section class="wrap py-section"><h2 class="text-h3!">{{ __('info.affiliate.how') }}</h2><ol class="route route-across mt-8">@foreach(__('info.affiliate.step') as $step)<li><p class="text-xl font-bold leading-snug">{{ $step }}</p></li>@endforeach</ol></section>
    <section class="bg-white py-section"><div class="wrap grid gap-12 lg:grid-cols-2 lg:gap-20"><div><h2 class="text-h3!">{{ __('info.affiliate.pay') }}</h2><p class="mt-4 text-lg">{{ __('info.affiliate.pay_body') }}</p></div>
        <div><h2 class="text-h3!">{{ __('info.affiliate.rules') }}</h2><ul class="mt-4 grid gap-3 text-lg">@foreach(__('info.affiliate.rule') as $rule)<li class="border-s-4 border-ink ps-4">{{ $rule }}</li>@endforeach</ul></div>
        <x-button :href="lroute('student.affiliate')" class="justify-self-start">{{ __('info.affiliate.cta') }}</x-button></div></section>
</x-layout>
