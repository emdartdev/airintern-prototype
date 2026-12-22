<x-layout :title="__('pages.ebooks.index')" :description="__('catalog.ebooks.lead')">
    <div class="wrap pt-10 lg:pt-16"><h1 class="text-h2! lg:text-6xl!">{{ __('pages.ebooks.index') }}</h1><p class="lead mt-3 text-slate">{{ __('catalog.ebooks.lead') }}</p></div>
    <ul class="wrap grid grid-cols-2 gap-x-5 gap-y-10 py-12 lg:grid-cols-4 lg:gap-x-10">
        @foreach($ebooks as $ebook)
            <li><a href="{{ lroute('ebooks.show', $ebook['slug']) }}" class="group block"><x-cover :ebook="$ebook" class="max-sm:p-4! max-sm:[&>span:first-child]:text-lg" /><span class="mt-4 block font-bold leading-snug group-hover:text-runway group-hover:underline">{{ $ebook['title'] }}</span><span class="mt-1 block text-sm text-slate">{{ tcount('catalog.ebooks.pages', $ebook['pages']) }}</span><x-price :amount="$ebook['price']" class="mt-1 block text-lg" /></a></li>
        @endforeach
    </ul>
    <section id="bundle" class="on-ink py-section"><div class="wrap grid gap-10 lg:grid-cols-2 lg:gap-16">
        <div><h2>{{ __('catalog.ebooks.bundle') }}</h2><p class="lead mt-4 text-ink-muted">{{ __('catalog.ebooks.bundle_body') }}</p></div>
        <x-plan-choice :plans="$bundle" type="bundle" :labels="__('catalog.ebooks.plan')" :notes="__('catalog.ebooks.per')" default="yearly" :button="__('catalog.ebooks.get')" />
    </div></section>
</x-layout>
