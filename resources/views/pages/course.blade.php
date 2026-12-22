@php
    $modules = $detail['modules'];
    $assignments = collect($modules)->pluck('assignment')->filter()->count();
    $role = $state->role();
    $owned = in_array($role, ['student', 'completed', 'affiliate']);
    $watched = $role === 'student' ? 9 : $course['lessons'];
    $previews = collect($modules)->pluck('lessons')->flatten(1)->filter(fn ($l) => $l[1])->pluck(0);
    $campaign = $content->campaign();
    $sections = ['outcome', 'curriculum', 'certificate', 'instructor', 'reviews', 'faq'];
    $h2 = 'text-3xl! lg:text-4xl!';
@endphp
<x-layout :title="$course['title']" :description="$course['summary']" buybar>
    <div class="wrap grid gap-x-16 lg:grid-cols-[minmax(0,1fr)_23rem]">
        {{-- Gate sign --}}
        <header class="pt-6 lg:pt-10">
            <nav aria-label="{{ __('ui.breadcrumb') }}">
                <ol class="flex flex-wrap items-center gap-x-1 text-sm">
                    <li><a href="{{ lroute('home') }}" class="inline-flex min-h-11 items-center text-runway underline underline-offset-4">{{ __('ui.home') }}</a></li>
                    <li class="flex items-center gap-1"><x-icon name="chevron-right" flip class="size-4 text-slate" /><a href="{{ lroute('courses.index') }}" class="inline-flex min-h-11 items-center text-runway underline underline-offset-4">{{ __('ui.nav.courses') }}</a></li>
                    <li class="flex items-center gap-1" aria-current="page"><x-icon name="chevron-right" flip class="size-4 text-slate" />{{ $course['title'] }}</li>
                </ol>
            </nav>
            <div class="mt-4 flex flex-col items-start gap-5 sm:flex-row sm:gap-7">
                <x-code-tile :code="$course['code']" size="lg" />
                <div>
                    <h1 class="text-h2! lg:text-6xl!">{{ $course['title'] }}</h1>
                    <p class="lead mt-3 text-slate">{{ $detail['headline'] }}</p>
                </div>
            </div>
            <dl class="mt-8 grid grid-cols-2 border-y-2 border-ink sm:grid-cols-3">
                @foreach([
                    [__('home.board.format'), __('ui.format.'.$course['format'])],
                    [__('home.board.length'), tcount('ui.weeks', $course['weeks']).' / '.tcount('ui.lessons', $course['lessons'])],
                    [__('course.starts'), $course['format'] === 'recorded' ? __('catalog.start_any') : __('course.starts_value')],
                    [__('course.language'), __('catalog.taught.'.$course['taught'])],
                    [__('course.access'), __('course.access_value')],
                    [__('home.board.code'), null],
                ] as [$label, $value])
                    <div class="border-line py-3 pe-3 max-sm:nth-[n+3]:border-t sm:nth-[n+4]:border-t"><dt class="text-sm text-slate">{{ $label }}</dt><dd class="font-bold">@if($value){{ $value }}@else<span class="code" lang="en">{{ $course['code'] }}</span>@endif</dd></div>
                @endforeach
            </dl>
        </header>

        {{-- Purchase panel: beside the content on desktop, after the header on a phone --}}
        <aside class="mt-8 lg:col-start-2 lg:row-span-2 lg:row-start-1 lg:mt-10" aria-label="{{ __('course.buy.title') }}">
            <div class="overflow-hidden rounded-lg bg-white shadow-float lg:sticky lg:top-24">
                <button type="button" data-dialog="preview" class="on-ink group relative grid aspect-video w-full place-items-center bg-ink-deep p-4 -outline-offset-4!">
                    <span class="absolute start-3 top-3 text-sm text-ink-muted">{{ __('ui.video', ['what' => __('course.video.placeholder')]) }}<bdi dir="ltr" class="block text-start rtl:text-end">1280 × 720 px</bdi></span>
                    <span class="mt-8 flex items-center gap-3 rounded-md bg-white px-4 py-2.5 font-bold text-ink group-hover:bg-sign"><x-icon name="play" />{{ __('course.preview') }}</span>
                </button>
                <div class="p-6">
                    @if($owned)
                        <p class="flex items-center gap-2 font-bold text-success"><x-icon name="circle-check" />{{ $role === 'student' ? __('course.cta.enrolled') : __('course.cta.finished') }}</p>
                        <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-line" role="progressbar" aria-valuenow="{{ round($watched / $course['lessons'] * 100) }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('course.cta.progress', ['done' => num($watched), 'total' => num($course['lessons'])]) }}"><div class="h-full bg-runway" style="width: {{ $watched / $course['lessons'] * 100 }}%"></div></div>
                        <p class="mt-2 text-sm text-slate">{{ __('course.cta.progress', ['done' => num($watched), 'total' => num($course['lessons'])]) }}</p>
                    @else
                        <p><span class="sr-only">{{ __('ui.price') }}: </span><x-price :amount="$course['price']" class="text-4xl" /></p>
                    @endif
                    <x-buy-action :course="$course" class="mt-4 w-full" />
                    @unless($owned)
                        <p class="mt-3 text-sm text-slate">{{ __('course.buy.pay') }}</p>
                    @endunless
                    <h2 class="mt-6 text-base!">{{ __('course.buy.includes') }}</h2>
                    <ul class="mt-2 grid gap-2">
                        @foreach(['live' => 'monitor-play', 'practice' => 'file-text', 'feedback' => 'clipboard-check', 'cert' => 'award'] as $key => $icon)@continue($key === 'practice' && ! $detail['command'])<li class="flex items-start gap-3"><x-icon :name="$icon" class="mt-0.5 text-runway" />{{ $key === 'live' && $course['format'] === 'recorded' ? tcount('ui.lessons', $course['lessons']).' ('.__('ui.format.recorded').')' : __("course.buy.$key") }}</li>@endforeach
                    </ul>
                    @if(! $owned && $campaign && $campaign['active'])
                        <a href="{{ lroute('all-access') }}" class="mt-5 flex min-h-12 items-end border-t border-line pt-4 font-bold text-runway underline underline-offset-4">{{ __('course.buy.campaign', ['date' => ldate($campaign['ends'])]) }}</a>
                    @endif
                    <div class="mt-3 flex flex-wrap gap-x-6 text-sm">
                        <a href="{{ lroute('contact') }}" class="inline-flex min-h-11 items-center text-runway underline underline-offset-4">{{ __('course.buy.ask') }}</a>
                        <a href="{{ lroute('refunds') }}" class="inline-flex min-h-11 items-center text-runway underline underline-offset-4">{{ __('course.buy.refund') }}</a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="pb-section">
            <nav aria-label="{{ __('course.nav') }}" class="mt-8 flex flex-wrap gap-x-6">
                @foreach($sections as $id)<a href="#{{ $id }}" class="inline-flex min-h-11 items-center font-bold text-runway underline decoration-2 underline-offset-4 hover:text-runway-deep">{{ __("course.$id") }}</a>@endforeach
            </nav>

            @if($detail['english'])<x-english-note class="mt-6" />@endif
            <section id="outcome" class="mt-8">
                <h2 class="{{ $h2 }}">{{ __('course.outcome') }}</h2>
                <ul class="mt-5 grid gap-3 text-lg">@foreach($detail['outcome'] as $line)<li class="flex gap-3"><x-icon name="check" class="mt-1 size-6 text-success" />{{ $line }}</li>@endforeach</ul>
            </section>

            <section class="mt-10 grid gap-6 sm:grid-cols-2 sm:gap-10">
                <div><h2 class="text-xl!">{{ __('course.audience') }}</h2><p class="mt-2">{{ $detail['audience'] }}</p></div>
                <div><h2 class="text-xl!">{{ __('course.not_for') }}</h2><p class="mt-2">{{ $detail['not_for'] }}</p></div>
            </section>

            <section class="on-ink mt-12 rounded-lg p-6 sm:p-8">
                <h2 class="text-xl!">{{ __('course.jobs') }}</h2>
                <ul class="mt-4 divide-y divide-ink-line">@foreach($detail['jobs'] as $job)<li class="flex items-center gap-4 py-3 text-xl font-bold leading-snug"><x-icon name="arrow-up-right" flip class="size-6 text-sign" />{{ $job }}</li>@endforeach</ul>
            </section>

            <section id="curriculum" class="mt-16" x-data="{ all: false }">
                <h2 class="{{ $h2 }}">{{ __('course.curriculum') }}</h2>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-x-6">
                    <p class="text-slate">{{ __('course.curriculum_note', ['modules' => num(count($modules)), 'lessons' => num($course['lessons']), 'assignments' => num($assignments)]) }}</p>
                    <button type="button" class="min-h-11 font-bold text-runway underline underline-offset-4" @click="all = !all; $root.querySelectorAll('details').forEach(d => d.open = all)" x-text="all ? @js(__('course.collapse')) : @js(__('course.expand'))">{{ __('course.expand') }}</button>
                </div>
                <div class="mt-4 rounded-lg border border-line bg-white">
                    @foreach($modules as $module)
                        <details class="border-b border-line last:border-b-0" @if($loop->first) open @endif>
                            <summary class="flex min-h-16 items-center gap-4 px-4 py-3 -outline-offset-4! sm:px-6">
                                <span class="grow"><span class="block text-sm text-slate">{{ __('course.module', ['n' => num($loop->iteration)]) }}</span><span class="text-lg font-bold leading-snug">{{ $module['title'] }}</span></span>
                                <span class="text-sm text-slate max-sm:hidden">{{ tcount('ui.lessons', count($module['lessons'])) }}</span>
                                <x-icon name="chevron-down" class="turn text-runway" />
                            </summary>
                            <ul class="px-4 pb-4 sm:px-6">
                                @foreach($module['lessons'] as [$title, $preview])
                                    <li class="border-t border-line">
                                        @if($preview)
                                            <button type="button" data-dialog="preview" class="flex min-h-12 w-full items-center gap-3 py-2 text-start" aria-label="{{ __('course.watch_preview', ['title' => $title]) }}"><x-icon name="play" class="text-runway" /><span class="grow">{{ $title }}</span><span class="shrink-0 font-bold text-runway underline underline-offset-4">{{ __('course.preview') }}</span></button>
                                        @else
                                            <p class="flex min-h-12 items-center gap-3 py-2"><x-icon :name="$owned ? 'play' : 'lock'" class="text-slate" /><span class="grow">{{ $title }}</span>@unless($owned)<span class="sr-only">{{ __('course.locked') }}</span>@endunless</p>
                                        @endif
                                    </li>
                                @endforeach
                                @if($module['assignment'])<li class="flex min-h-12 items-center gap-3 border-t border-line py-2"><x-icon name="clipboard-check" class="text-warning" /><span><span class="font-bold">{{ __('course.assignment') }}:</span> {{ $module['assignment'] }}</span></li>@endif
                            </ul>
                        </details>
                    @endforeach
                </div>
                @if($detail['command'])<div class="mt-8 grid items-center gap-x-8 gap-y-3 sm:grid-cols-[auto_1fr]">
                    <p dir="ltr" lang="en" class="code justify-self-start rounded-md bg-ink-deep px-5 py-4 text-xl font-bold text-white sm:text-2xl"><span class="text-sign" aria-hidden="true">&gt; </span>{{ $detail['command']['text'] }}</p>
                    <p><strong class="block">{{ $detail['command']['title'] }}</strong><span class="text-slate">{{ $detail['command']['body'] }}</span></p>
                </div>@endif
            </section>

            <section class="mt-16">
                <h2 class="{{ $h2 }}">{{ __('course.requirements') }}</h2>
                <ul class="mt-5 grid list-disc gap-2 ps-5 marker:text-runway">@foreach($detail['requirements'] as $line)<li>{{ $line }}</li>@endforeach</ul>
            </section>

            <section id="certificate" class="mt-16">
                <h2 class="{{ $h2 }}">{{ __('course.certificate') }}</h2>
                <ol class="route mt-6">@foreach(__('course.cert_rules') as $rule)<li class="text-lg font-bold">{{ $rule }}</li>@endforeach</ol>
                <p class="mt-6 text-slate">{{ __('course.cert_note') }}</p>
            </section>

            <section id="instructor" class="mt-16">
                <h2 class="{{ $h2 }}">{{ __('course.instructor') }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-[12rem_1fr]">
                    <x-photo :what="__('course.instructor_photo')" size="480 × 480" ratio="1" class="max-sm:w-48" />
                    <div><h3>@if($instructor)<a class="hover:text-runway hover:underline" href="{{ lroute('team.show', $instructor['slug']) }}">{{ $instructor['name'] }}</a>@else{{ __('course.instructor_name') }}@endif</h3><p class="text-slate">{{ $instructor['role'] ?? __('course.instructor_role') }}</p><p class="mt-3">{{ __('course.instructor_bio') }}</p></div>
                </div>
            </section>

            <section id="reviews" class="mt-16">
                <h2 class="{{ $h2 }}">{{ __('course.reviews') }}</h2>
                <p class="mt-3 text-slate">{{ __('course.rating') }} {{ __('course.review_count') }}</p>
                <x-sample class="mt-3">{{ __('course.review_note') }}</x-sample>
                <div class="mt-6 grid gap-8 sm:grid-cols-2">@foreach($detail['reviews'] as $review)<figure class="border-s-4 border-line ps-5"><blockquote>{{ $review['text'] }}</blockquote><figcaption class="mt-2 text-sm font-bold">{{ $review['name'] }}</figcaption></figure>@endforeach</div>
            </section>

            <section id="faq" class="mt-16">
                <h2 class="{{ $h2 }}">{{ __('course.faq') }}</h2>
                <div class="mt-5">
                    @foreach($detail['faq'] as [$question, $answer])
                        <details class="border-t border-line last:border-b"><summary class="flex min-h-14 items-center gap-4 py-3 text-lg font-bold leading-snug"><span class="grow">{{ $question }}</span><x-icon name="chevron-down" class="turn text-runway" /></summary><p class="max-w-prose pb-5">{{ $answer }}</p></details>
                    @endforeach
                </div>
            </section>

            <section class="mt-16">
                <h2 class="{{ $h2 }}">{{ __('course.related') }}</h2>
                <ul class="mt-5">@foreach($related as $item)<x-course-row :course="$item" />@endforeach</ul>
            </section>
        </div>
    </div>

    {{-- Mobile purchase bar --}}
    <div class="no-print fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white pb-[env(safe-area-inset-bottom)] lg:hidden" data-keep-clear>
        <div class="wrap flex h-18 items-center justify-between gap-4">
            @if($owned)<p class="text-sm leading-snug">{{ __('course.cta.progress', ['done' => num($watched), 'total' => num($course['lessons'])]) }}</p>@else<x-price :amount="$course['price']" class="text-2xl" />@endif
            <x-buy-action :course="$course" class="shrink-0 px-8" />
        </div>
    </div>

    <dialog id="preview" aria-labelledby="preview-title" class="m-auto w-[min(56rem,calc(100vw-2rem))] rounded-lg bg-white p-0 text-ink">
        <div class="flex items-center justify-between gap-4 py-2 pe-2 ps-5"><h2 id="preview-title" class="text-lg!">{{ __('course.video.label') }}: {{ $previews->first() }}</h2><button type="button" data-close class="grid size-11 shrink-0 place-items-center" aria-label="{{ __('ui.close') }}"><x-icon name="x" /></button></div>
        <div class="on-ink grid aspect-video place-items-center bg-ink-deep p-6 text-center"><p>{{ __('course.video.body') }}<bdi dir="ltr" class="mt-1 block text-sm text-ink-muted">1280 × 720 px</bdi></p></div>
    </dialog>
</x-layout>
