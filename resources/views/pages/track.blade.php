<x-layout :title="$track['title']" :description="$track['summary']" buybar>
    <section class="on-ink pb-14 pt-10 lg:pb-20 lg:pt-14">
        <div class="wrap">
            <p class="flex items-center gap-3 text-ink-muted"><span lang="en" class="code rounded-sm bg-sign px-2 py-1 font-bold text-ink">{{ $track['code'] }}</span>{{ __('ui.nav.track') }}</p>
            <h1 class="mt-5 max-w-4xl text-h2! lg:text-6xl!">{{ $track['title'] }}</h1>
            <p class="lead mt-4 text-ink-muted">{{ $track['summary'] }}</p>
            {{-- The route map --}}
            <ol class="mt-12 hidden grid-cols-4 lg:grid" aria-label="{{ __('catalog.track.stops') }}">
                @foreach($track['courses'] as $stop)
                    <li class="relative pe-6 pt-10 before:absolute before:inset-x-0 before:top-2.5 before:h-1 before:bg-sign after:absolute after:start-0 after:top-0 after:size-6 after:rounded-full after:border-[5px] after:border-sign after:bg-ink">
                        <a href="#stop-{{ $loop->iteration }}" class="group block"><span lang="en" class="code text-4xl font-bold">{{ $stop['code'] }}</span><span class="mt-2 block font-bold leading-snug group-hover:underline">{{ $stop['title'] }}</span><span class="mt-1 block text-ink-muted">{{ tcount('ui.weeks', $stop['weeks']) }}</span></a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
    <div class="wrap grid gap-x-16 gap-y-12 py-section lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div>
            <h2>{{ __('catalog.track.stops') }}</h2>
            <p class="lead mt-3 text-slate">{{ __('catalog.track.order') }}</p>
            @if(in_array(app()->getLocale(), ['ar', 'zh']))<x-english-note class="mt-4" />@endif
            <ol class="route mt-10">
                @foreach($track['courses'] as $stop)
                    <li id="stop-{{ $loop->iteration }}" class="scroll-mt-28 pb-12!">
                        <p class="text-sm text-slate">{{ __('home.featured.stop', ['n' => num($loop->iteration)]) }}, {{ tcount('ui.weeks', $stop['weeks']) }}</p>
                        <div class="mt-1 flex flex-wrap items-center gap-3"><h3 class="text-2xl!">{{ $stop['title'] }}</h3><x-code-tile :code="$stop['code']" size="sm" /></div>
                        <p class="mt-2">{{ $stop['summary'] }}</p>
                        <p class="mt-4 font-bold">{{ __('catalog.track.after') }}</p>
                        <ul class="mt-2 grid gap-1.5">@foreach(array_slice($stop['outcome'], 0, 3) as $line)<li class="flex gap-3"><x-icon name="check" class="mt-1 text-success" />{{ $line }}</li>@endforeach</ul>
                        <x-go :href="$stop['url']" class="mt-2">{{ __('ui.view_course') }}</x-go>
                    </li>
                @endforeach
                <li>
                    <h3 class="text-2xl!">{{ __('catalog.track.arrive') }}</h3>
                    <p class="mt-2">{{ __('catalog.track.arrive_body') }}</p>
                    <ul class="mt-3 grid gap-2">@foreach(['ticketing', 'reservation', 'visa', 'consultant'] as $job)<li class="flex items-center gap-3 text-lg font-bold"><x-icon name="arrow-up-right" flip class="text-runway" />{{ __("home.jobs.$job") }}</li>@endforeach</ul>
                </li>
            </ol>
        </div>
        <aside aria-label="{{ __('ui.price') }}" class="max-lg:order-first">
            <div class="rounded-lg bg-white p-6 shadow-float lg:sticky lg:top-24">
                <dl class="grid gap-3">
                    <div class="flex items-baseline justify-between gap-4"><dt>{{ __('catalog.track.separate') }}</dt><dd><x-price :amount="$track['separate']" class="font-normal!" /></dd></div>
                    <div class="flex items-baseline justify-between gap-4 text-success"><dt>{{ __('catalog.track.save') }}</dt><dd><x-price :amount="$track['separate'] - $track['price']" /></dd></div>
                    <div class="flex items-baseline justify-between gap-4 border-t border-line pt-3"><dt class="font-bold">{{ __('catalog.track.together') }}</dt><dd><x-price :amount="$track['price']" class="text-3xl" /></dd></div>
                </dl>
                <x-buy-action :course="$track" class="mt-5 w-full" />
                <p class="mt-3 text-sm text-slate">{{ __('course.buy.pay') }}</p>
                <a href="{{ lroute('consultation') }}" class="mt-2 inline-flex min-h-11 items-center text-runway underline underline-offset-4">{{ __('home.consult.cta') }}</a>
            </div>
        </aside>
    </div>
    <div class="no-print fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white lg:hidden" data-keep-clear><div class="wrap flex h-18 items-center justify-between gap-4"><x-price :amount="$track['price']" class="text-2xl" /><x-buy-action :course="$track" class="shrink-0 px-8" /></div></div>
</x-layout>
