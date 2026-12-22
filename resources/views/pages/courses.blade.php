@php
    $filters = [
        'category' => collect(['track', 'aviation', 'it'])->mapWithKeys(fn ($k) => [$k => __("catalog.category.$k")]),
        'level' => __('ui.level'), 'format' => __('ui.format'), 'taught' => __('catalog.taught'), 'price' => __('catalog.price'),
    ];
    $band = fn ($p) => $p < 5000 ? 'low' : ($p <= 10000 ? 'mid' : 'high');
@endphp
<x-layout :title="__('pages.courses.index')" :description="__('catalog.courses.lead')">
    <div x-data="courseFilter">
        <div class="wrap pt-10 lg:pt-14">
            <h1 class="text-h2! lg:text-6xl!">{{ __('catalog.courses.title') }}</h1>
            <p class="lead mt-3 text-slate">{{ __('catalog.courses.lead') }}</p>
            <div class="mt-6 flex gap-3">
                <label class="relative grow lg:max-w-2xl"><span class="sr-only">{{ __('catalog.courses.search') }}</span><x-icon name="search" class="pointer-events-none absolute start-4 top-4 text-slate" /><input type="search" x-model.debounce.150ms="f.q" class="field ps-12" style="min-height: 3.25rem" placeholder="{{ __('catalog.courses.placeholder') }}"></label>
                <button type="button" data-dialog="filters" class="btn btn-outline lg:hidden"><x-icon name="sliders-horizontal" /><span class="max-sm:sr-only">{{ __('catalog.courses.filters') }}</span><span x-show="active" x-cloak x-text="active" class="grid size-6 place-items-center rounded-full bg-runway text-sm text-white"></span></button>
            </div>
        </div>
        <div class="wrap grid gap-12 pb-section pt-8 lg:grid-cols-[15rem_1fr] lg:gap-16">
            {{-- One set of filters: a dialog on a phone, a sidebar on desktop --}}
            <dialog id="filters" aria-label="{{ __('catalog.courses.filters') }}" class="m-0 mt-auto max-h-[85dvh] w-full max-w-none overflow-y-auto rounded-t-lg bg-white p-6 text-ink lg:static lg:mt-0 lg:block lg:max-h-none lg:self-start lg:bg-transparent lg:p-0">
                <div class="mb-4 flex items-center justify-between lg:hidden"><h2 class="text-xl!">{{ __('catalog.courses.filters') }}</h2><button type="button" data-close class="-me-3 grid size-11 place-items-center" aria-label="{{ __('ui.close') }}"><x-icon name="x" /></button></div>
                <div class="grid gap-6">
                    @foreach($filters as $key => $options)
                        <fieldset>
                            <legend class="font-bold">{{ __("catalog.filter.$key") }}</legend>
                            <div class="mt-1">
                                @foreach(collect(['' => __('catalog.filter.all')])->union($options) as $value => $label)
                                    <label class="flex min-h-11 cursor-pointer items-center gap-3 lg:min-h-9"><input type="radio" name="{{ $key }}" value="{{ $value }}" x-model="f.{{ $key }}" class="size-5 accent-runway"><span><bdi>{{ $label }}</bdi></span></label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
                <div class="sticky -bottom-6 -mx-6 -mb-6 mt-6 flex gap-3 border-t border-line bg-white px-6 py-4 lg:hidden"><button type="button" class="btn btn-outline grow" @click="clear">{{ __('catalog.courses.clear') }}</button><button type="button" class="btn btn-primary grow" data-close>{{ __('catalog.courses.show') }}</button></div>
            </dialog>
            <div>
                @if($loading)
                    <p class="sr-only" role="status">{{ __('catalog.loading') }}</p>
                    @for($i = 0; $i < 6; $i++)<div class="flex animate-pulse gap-4 border-t border-line py-6" aria-hidden="true"><span class="h-11 w-16 rounded-sm bg-line"></span><span class="grid grow gap-2"><span class="h-5 w-3/5 rounded-sm bg-line"></span><span class="h-4 w-4/5 rounded-sm bg-line"></span></span></div>@endfor
                @else
                    <div class="flex min-h-11 flex-wrap items-center justify-between gap-x-6" role="status">
                        <p class="text-slate"><span x-text="new Intl.NumberFormat(document.documentElement.lang === 'bn' ? 'bn-BD' : 'en-US').format(count)">{{ num($courses->count()) }}</span> / {{ tcount('ui.courses_count', $courses->count()) }}</p>
                        <button type="button" x-show="active || f.q" x-cloak @click="clear" class="min-h-11 font-bold text-runway underline underline-offset-4">{{ __('catalog.courses.clear') }}</button>
                    </div>
                    <ul>
                        @foreach($courses as $course)
                            <x-course-row :course="$course" data-course :data-category="$course['category']" :data-level="$course['level']" :data-format="$course['format']" :data-taught="$course['taught']" :data-price="$band($course['price'])"
                                :data-text="mb_strtolower(implode(' ', [$course['code'], $course['title'], $course['summary'], $course['slug'], __('courses.'.$course['slug'].'.title', [], 'en')]))" />
                        @endforeach
                    </ul>
                    <div x-show="count === 0" x-cloak class="border-s-4 border-sign ps-6">
                        <h2 class="text-2xl!">{{ __('catalog.courses.none') }}</h2>
                        <p class="mt-2 text-slate">{{ __('catalog.courses.none_body') }}</p>
                        <div class="mt-5 flex flex-wrap gap-3"><button type="button" class="btn btn-primary" @click="clear">{{ __('catalog.courses.clear') }}</button><x-button variant="outline" :href="lroute('consultation')">{{ __('home.consult.cta') }}</x-button></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
