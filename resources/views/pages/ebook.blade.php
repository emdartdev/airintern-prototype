<x-layout :title="$ebook['title']" :description="$ebook['summary']">
    <div class="wrap grid gap-10 pb-section pt-8 sm:grid-cols-[14rem_1fr] lg:grid-cols-[22rem_1fr] lg:gap-20 lg:pt-14">
        <div class="max-sm:w-44"><x-cover :ebook="$ebook" class="lg:[&>span:first-child]:text-4xl" /></div>
        <div>
            <a href="{{ lroute('ebooks.index') }}" class="go"><x-icon name="arrow-right" flip class="size-5 rotate-180" />{{ __('pages.ebooks.index') }}</a>
            <h1 class="mt-2 text-h2!">{{ $ebook['title'] }}</h1><p class="lead mt-3 text-slate">{{ $ebook['summary'] }}</p>
            <p class="mt-5 flex flex-wrap gap-x-6 text-slate"><span>{{ tcount('catalog.ebooks.pages', $ebook['pages']) }}</span><span>{{ __('catalog.ebooks.format') }}</span></p>
            <div class="mt-6 flex flex-wrap items-center gap-4"><x-price :amount="$ebook['price']" class="text-4xl" /><x-button :href="lroute('cart', ['add' => 'ebook:'.$ebook['slug']])">{{ __('catalog.add') }}</x-button><x-button variant="outline" href="#sample">{{ __('catalog.ebooks.preview') }}</x-button></div>
            <p class="mt-4"><a href="{{ lroute('ebooks.index') }}#bundle" class="inline-flex min-h-11 items-center font-bold text-runway underline underline-offset-4">{{ __('catalog.ebooks.bundle') }}: {{ __('catalog.from') }}&nbsp;<x-price :amount="min($bundle)" /></a></p>
            <p class="mt-2 flex items-start gap-2 text-sm text-slate"><x-icon name="shield-check" class="size-5 shrink-0" />{{ __('catalog.licence.note') }}</p>
            <x-demo :item="$ebook" class="mt-8 max-w-xl overflow-hidden rounded-lg" />
            <h2 class="mt-10 text-h3!">{{ __('catalog.ebooks.inside') }}</h2>
            <ul class="mt-4 grid gap-3 text-lg">@foreach($ebook['inside'] as $line)<li class="flex gap-3"><x-icon name="check" class="mt-1 text-success" />{{ $line }}</li>@endforeach</ul>
        </div>
    </div>
    <section id="sample" class="border-y border-line bg-line/40 py-section"><div class="wrap">
        <h2 class="text-h3!">{{ __('catalog.ebooks.sample') }}</h2>@if(app()->getLocale() !== 'en')<x-english-note class="mt-2" />@endif
        <div lang="en" dir="ltr" class="mt-8 grid gap-6 md:grid-cols-2">@foreach($ebook['preview'] as [$heading, $text])<article class="bg-white p-8 shadow-float md:min-h-80 md:p-12"><h3>{{ $heading }}</h3><p class="mt-4">{{ $text }}</p><p class="mt-10 text-sm text-slate">{{ $loop->iteration + 6 }}</p></article>@endforeach</div>
    </div></section>
    <section class="wrap py-section"><h2 class="text-h3!">{{ __('catalog.ebooks.others') }}</h2><ul class="mt-6 grid gap-6 sm:grid-cols-3">@foreach($others as $o)<li><a href="{{ lroute('ebooks.show', $o['slug']) }}" class="group flex gap-4"><x-cover :ebook="$o" class="w-20 shrink-0 p-2! [&>span]:hidden" /><span><span class="block font-bold leading-snug group-hover:text-runway group-hover:underline">{{ $o['title'] }}</span><x-price :amount="$o['price']" class="mt-1 block" /></span></a></li>@endforeach</ul></section>
</x-layout>
