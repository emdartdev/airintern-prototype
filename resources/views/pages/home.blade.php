@php
    $sabre = $courses['sabre-master-class'];
    $grid = 'lg:grid lg:grid-cols-[7.5rem_minmax(0,1.4fr)_minmax(0,1.5fr)_7rem_11rem_1.5rem] lg:items-center lg:gap-x-6';
    $singles = $courses->only(['sabre-master-class', 'visa-processing', 'gds-mastery-pro', 'travel-accounting', 'ai-literacy']);
@endphp
<x-layout :description="__('home.meta')">
    {{-- Careers board --}}
    <section class="on-ink pb-14 pt-10 sm:pt-14 lg:pb-20">
        <div class="wrap">
            <div class="grid gap-5 lg:grid-cols-[1.7fr_1fr] lg:items-end lg:gap-12">
                <h1>{{ __('home.hero.title') }}</h1>
                <p class="lead text-ink-muted">{{ __('home.hero.lead') }}</p>
            </div>
            <div class="mt-8 overflow-hidden rounded-lg border border-ink-line bg-ink-deep lg:mt-10">
                <h2 class="sr-only">{{ __('home.board.title') }}</h2>
                <div aria-hidden="true" class="hidden border-b border-ink-line px-6 py-3 text-sm text-ink-muted {{ $grid }}">
                    <span>{{ __('home.board.code') }}</span><span>{{ __('home.board.job') }}</span><span>{{ __('home.board.course') }}</span><span>{{ __('home.board.length') }}</span><span>{{ __('home.board.format') }}</span>
                </div>
                <ul>
                    @foreach($jobs as $job)
                        <li class="border-b border-ink-line last:border-b-0">
                            <a href="{{ $job['course']['url'] }}" class="group grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-x-4 px-4 py-3 -outline-offset-4! hover:bg-ink-soft sm:px-6 {{ $grid }}">
                                <span lang="en" dir="ltr" class="flex gap-0.5 max-lg:row-span-2 rtl:justify-end">
                                    <span class="sr-only">{{ $job['course']['code'] }}</span>
                                    @foreach(str_split($job['course']['code']) as $letter)<span class="flap" aria-hidden="true"><span>{{ $letter }}</span></span>@endforeach
                                </span>
                                <span class="text-lg font-bold leading-snug lg:text-xl">{{ $job['title'] }}</span>
                                <span class="flex flex-wrap gap-x-2 text-sm leading-snug text-ink-muted max-lg:col-start-2 lg:text-base">{{ $job['course']['title'] }} <span class=" text-white lg:hidden">{{ tcount('ui.weeks', $job['course']['weeks']) }}</span></span>
                                <span class="hidden text-ink-muted lg:block">{{ tcount('ui.weeks', $job['course']['weeks']) }}</span>
                                <span class="hidden text-ink-muted lg:block">{{ __('ui.format.'.$job['course']['format']) }}</span>
                                <x-icon name="arrow-right" flip class="size-5 text-sign max-lg:col-start-3 max-lg:row-span-2 max-lg:row-start-1" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <a class="go mt-5" href="{{ lroute('courses.index') }}">{{ __('home.board.all') }}<x-icon name="arrow-right" flip /></a>
        </div>
    </section>

    {{-- Wayfinding sign: choose by goal --}}
    <section class="bg-sign" aria-labelledby="paths">
        <div class="wrap">
            <h2 id="paths" class="sr-only">{{ __('home.paths.title') }}</h2>
            <ul class="grid md:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['start', 'arrow-up', lroute('tracks.show', $track['slug'])],
                    ['skill', 'arrow-up-right', lroute('courses.index')],
                    ['agency', 'arrow-right', lroute('services.index')],
                    ['verify', 'arrow-down', '#verify'],
                ] as [$key, $arrow, $url])
                    <li class="border-ink/25 max-lg:border-b max-lg:last:border-b-0 lg:border-s lg:last:border-e">
                        <a href="{{ $url }}" class="group flex h-full gap-4 py-5 -outline-offset-4! [--focus:var(--color-ink)] lg:flex-col lg:gap-6 lg:p-6">
                            <x-icon :name="$arrow" :flip="$arrow !== 'arrow-up' && $arrow !== 'arrow-down'" class="size-10 lg:size-14" />
                            <span class="grid gap-1 lg:mt-auto">
                                <span class="text-xl font-extrabold leading-snug">{{ __("home.paths.$key.title") }}</span>
                                <span class="underline decoration-2 underline-offset-4 group-hover:decoration-4">{{ __("home.paths.$key.body") }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Campaign: only while the admin has it switched on --}}
    @if($campaign)
        <section class="pt-section" aria-labelledby="campaign">
            <div class="wrap">
                @if($campaign['active'])
                    <div class="grid overflow-hidden rounded-lg bg-white shadow-float lg:grid-cols-[1.25fr_1fr]">
                        <div class="p-6 sm:p-10">
                            <h2 id="campaign">{{ __('home.campaign.title') }}</h2>
                            <p class="lead mt-4 text-slate">{{ __('home.campaign.body') }}</p>
                            <x-button :href="lroute('all-access')" class="mt-7" arrow>{{ __('home.campaign.cta') }}</x-button>
                        </div>
                        <div class="border-line p-6 max-lg:border-t sm:p-10 lg:border-s">
                            <dl>
                                @foreach($campaign['prices'] as $plan => $price)
                                    <div class="flex items-baseline justify-between gap-4 border-b border-line py-2.5"><dt class="text-lg">{{ __("home.campaign.plans.$plan") }}</dt><dd><x-price :amount="$price" class="text-2xl" /></dd></div>
                                @endforeach
                            </dl>
                            <x-countdown :ends="$campaign['ends']" class="mt-6" />
                            <p class="mt-3 text-sm text-slate">{{ __('home.campaign.ends', ['date' => ldate($campaign['ends'])]) }}</p>
                        </div>
                    </div>
                @else
                    <p id="campaign" class="border-s-4 border-field ps-5"><strong class="block text-xl">{{ __('home.campaign.ended') }}</strong>{{ __('home.campaign.ended_body') }}</p>
                @endif
            </div>
        </section>
    @endif

    {{-- Featured: the track as a route, single courses as a timetable --}}
    <section class="section" aria-labelledby="featured">
        <div class="wrap">
            <h2 id="featured" class="max-w-3xl">{{ __('home.featured.title') }}</h2>
            <div class="mt-10 grid gap-12 lg:grid-cols-[5fr_7fr] lg:gap-16">
                <div class="self-start rounded-lg border-2 border-runway bg-white p-6 sm:p-8">
                    <x-code-tile :code="$track['code']" />
                    <h3 class="mt-4 text-2xl!">{{ $track['title'] }}</h3>
                    <p class="mt-2 text-slate">{{ __('home.featured.track_lead') }}</p>
                    <ol class="route mt-7">
                        @foreach($track['stops'] as $stop)
                            <li><span class="block text-sm text-slate">{{ __('home.featured.stop', ['n' => num($loop->iteration)]) }}</span><a href="{{ $courses[$stop]['url'] }}" class="inline-flex min-h-11 items-center font-bold leading-snug hover:text-runway hover:underline">{{ $courses[$stop]['title'] }}</a></li>
                        @endforeach
                    </ol>
                    <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
                        <p><x-price :amount="$track['price']" class="text-2xl" /> <span class="flex gap-4 text-sm text-slate"><span>{{ tcount('ui.courses_count', count($track['stops'])) }}</span><span>{{ tcount('ui.weeks', $track['weeks']) }}</span></span></p>
                        <x-button :href="$track['url']">{{ __('ui.view_track') }}</x-button>
                    </div>
                </div>
                <div>
                    <h3>{{ __('home.featured.single') }}</h3>
                    <ul class="mt-4">@foreach($singles as $course)<x-course-row :course="$course" />@endforeach</ul>
                    <x-go :href="lroute('courses.index')" class="mt-4">{{ __('home.featured.all') }}</x-go>
                </div>
            </div>
        </div>
    </section>

    {{-- How learning works --}}
    <section class="section bg-white" aria-labelledby="how">
        <div class="wrap">
            <h2 id="how" class="max-w-4xl">{{ __('home.how.title') }}</h2>
            <ol class="route route-across mt-10 lg:mt-14">
                @foreach(__('home.how.steps') as $step)
                    <li><h3>{{ $step['title'] }}</h3><p class="mt-1 text-slate">{{ $step['body'] }}</p></li>
                @endforeach
            </ol>
            <div class="mt-14 grid items-center gap-8 lg:grid-cols-[1.5fr_1fr] lg:gap-16">
                <figure>
                    <x-certificate :name="__('home.certificate.student')" :course="$sabre" code="AIA-7K2M-94QX" :completed="ldate('2026-11-30')" :issued="ldate('2026-12-03')" />
                    <figcaption class="mt-3 text-sm text-slate">{{ __('home.certificate.sample') }}</figcaption>
                </figure>
                <div>
                    <p class="text-lg">{{ __('home.how.note') }}</p>
                    <x-go href="#verify" class="mt-3">{{ __('home.how.link') }}</x-go>
                </div>
            </div>
        </div>
    </section>

    {{-- Simulators: one task, three systems --}}
    <section class="on-ink section" aria-labelledby="simulators" x-data="{ sim: 'sabre' }">
        <div class="wrap">
            <div class="grid gap-5 lg:grid-cols-2 lg:gap-16">
                <h2 id="simulators">{{ __('home.simulators.title') }}</h2>
                <p class="lead text-ink-muted">{{ __('home.simulators.lead') }}</p>
            </div>
            <div class="mt-10 rounded-lg border border-ink-line bg-ink-deep">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-ink-line p-4 sm:px-8">
                    <p class="font-bold">{{ __('home.simulators.task') }}</p>
                    <div role="group" aria-label="{{ __('home.simulators.choose') }}" lang="en" class="flex gap-1.5">
                        @foreach($simulators as $key => $sim)
                            <button type="button" @click="sim = '{{ $key }}'" :aria-pressed="sim === '{{ $key }}'" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="min-h-11 rounded-sm border border-ink-line px-3 font-bold sm:px-4 aria-pressed:border-white aria-pressed:bg-white aria-pressed:text-ink">{{ $sim['name'] }}</button>
                        @endforeach
                    </div>
                </div>
                <div aria-live="polite" class="p-4 py-8 sm:p-8 lg:py-12">
                    @foreach($simulators as $key => $sim)
                        <div x-show="sim === '{{ $key }}'" @unless($loop->first) x-cloak @endunless>
                            <dl dir="ltr" class="grid gap-px sm:flex sm:justify-center">
                                @foreach($sim['parts'] as $part => $text)
                                    <div class="flex items-center gap-4 py-2 sm:block sm:py-0">
                                        <dt lang="en" class="code min-w-24 border-b-4 border-runway-light pb-1 text-2xl font-bold max-sm:w-28 sm:border-b-0 sm:px-1 sm:pb-3 sm:text-center sm:text-5xl lg:text-7xl">{{ $text }}</dt>
                                        <dd dir="auto" class="text-ink-muted sm:mx-1 sm:border-t-4 sm:border-runway-light sm:pt-3 sm:text-center">{{ __("home.simulators.parts.$part") }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                <x-button :href="lroute('simulators')">{{ __('home.simulators.cta') }}</x-button>
                <p class="flex items-center gap-2 text-ink-muted"><x-icon name="clock" />{{ __('home.simulators.soon') }}</p>
            </div>
        </div>
    </section>

    {{-- Stories --}}
    <section class="section" aria-labelledby="stories">
        <div class="wrap">
            <div class="flex flex-wrap items-center justify-between gap-4"><h2 id="stories">{{ __('home.stories.title') }}</h2><x-sample>{{ __('home.stories.note') }}</x-sample></div>
            @php([$first, $second, $third] = __('home.stories.items'))
            <div class="mt-10 grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-16">
                <figure class="grid content-start gap-6 sm:grid-cols-[11rem_1fr] sm:gap-8">
                    <x-photo :what="$first['name']" size="440 × 550" ratio="4/5" class="max-sm:w-36" />
                    <div>
                        <blockquote class="text-h3 font-bold leading-snug">{{ $first['quote'] }}</blockquote>
                        <figcaption class="mt-5"><span class="block font-bold">{{ $first['name'] }}</span><span class="text-slate">{{ $first['role'] }}</span></figcaption>
                    </div>
                </figure>
                <div class="grid content-start gap-8 border-line max-lg:border-t max-lg:pt-8 lg:border-s lg:ps-10">
                    @foreach([$second, $third] as $story)
                        <figure><blockquote class="text-lg">{{ $story['quote'] }}</blockquote><figcaption class="mt-2 text-sm"><span class="font-bold">{{ $story['name'] }}</span><span class="block text-slate">{{ $story['role'] }}</span></figcaption></figure>
                    @endforeach
                    <x-go :href="lroute('stories.index')">{{ __('home.stories.all') }}</x-go>
                </div>
            </div>
        </div>
    </section>

    {{-- Services for agencies --}}
    <section class="section bg-white" aria-labelledby="services">
        <div class="wrap grid gap-10 lg:grid-cols-[1fr_1.5fr] lg:gap-16">
            <div class="self-start lg:sticky lg:top-28">
                <h2 id="services">{{ __('home.services.title') }}</h2>
                <p class="lead mt-4 text-slate">{{ __('home.services.lead') }}</p>
                <x-button variant="outline" :href="lroute('services.index')" class="mt-6">{{ __('home.services.cta') }}</x-button>
            </div>
            <ul>
                @foreach($services as $service)
                    <li class="border-t border-line last:border-b">
                        <a href="{{ lroute('services.show', $service) }}" class="group flex items-center gap-6 py-5">
                            <span class="grow"><span @class(['block font-bold leading-snug group-hover:text-runway group-hover:underline', $loop->first ? 'text-2xl' : 'text-xl'])>{{ __("home.services.items.$service.title") }}</span><span class="mt-1 block text-slate">{{ __("home.services.items.$service.body") }}</span></span>
                            <x-icon name="arrow-right" flip class="size-6 text-runway" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Consultation and verification --}}
    <section class="section">
        <div class="wrap grid gap-12 lg:grid-cols-2 lg:gap-0">
            <div class="lg:pe-16">
                <h2 class="text-h3! sm:text-4xl!">{{ __('home.consult.title') }}</h2>
                <p class="lead mt-4 text-slate">{{ __('home.consult.body') }}</p>
                <x-button :href="lroute('consultation')" class="mt-6">{{ __('home.consult.cta') }}</x-button>
            </div>
            <div id="verify" class="border-line max-lg:border-t max-lg:pt-12 lg:border-s lg:ps-16">
                <h2 class="text-h3! sm:text-4xl!">{{ __('home.verify.title') }}</h2>
                <p class="lead mt-4 text-slate">{{ __('home.verify.body') }}</p>
                <x-verify-form class="mt-6" variant="outline" />
            </div>
        </div>
    </section>
</x-layout>
