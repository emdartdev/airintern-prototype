@php
    $categories = collect(['track', 'aviation', 'it'])->mapWithKeys(fn ($k) => [$k => __("catalog.category.$k")]);
    $filters = ['level' => __('ui.level'), 'format' => __('ui.format'), 'taught' => __('catalog.taught'), 'price' => __('catalog.price')];
    $band = fn ($p) => $p < 5000 ? 'low' : ($p <= 10000 ? 'mid' : 'high');
    $grid = 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3';
@endphp
<x-layout :title="__('pages.courses.index')" :description="__('catalog.courses.lead')">
    <div x-data="courseFilter" class="wrap pb-section pt-10 lg:pt-14">
        <h1 class="text-h2! lg:text-6xl!">{{ __('catalog.courses.title') }}</h1>
        <p class="lead mt-3 text-slate">{{ __('catalog.courses.lead') }}</p>
        <div class="mt-7 grid gap-4 border-y border-line py-5">
            <label class="relative"><span class="sr-only">{{ __('catalog.courses.search') }}</span><x-icon name="search" class="pointer-events-none absolute start-4 top-4 text-slate" /><input type="search" x-model.debounce.150ms="f.q" class="field ps-12" style="min-height: 3.25rem" placeholder="{{ __('catalog.courses.placeholder') }}"></label>
            <fieldset><legend class="sr-only">{{ __('catalog.filter.category') }}</legend><div class="flex flex-wrap gap-2">
                @foreach(collect(['' => __('catalog.filter.all')])->union($categories) as $value => $label)<label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-full border border-field bg-white px-4 has-checked:border-ink has-checked:bg-ink has-checked:font-bold has-checked:text-white has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-runway"><input type="radio" name="category" value="{{ $value }}" x-model="f.category" class="sr-only">{{ $label }}<span class="text-sm opacity-80">{{ num($value ? $courses->where('category', $value)->count() : $courses->count()) }}</span></label>@endforeach
            </div></fieldset>
            <details class="lg:hidden" :open="active > 0"><summary class="flex min-h-11 items-center gap-2 font-bold"><x-icon name="sliders-horizontal" />{{ __('catalog.courses.filters') }}<x-icon name="chevron-down" class="turn" /></summary><div class="mt-3 grid gap-4 sm:grid-cols-2">@foreach($filters as $key => $options)<label class="text-sm font-bold">{{ __("catalog.filter.$key") }}<select x-model="f.{{ $key }}" class="field mt-1 font-normal"><option value="">{{ __('catalog.filter.all') }}</option>@foreach($options as $v => $t)<option value="{{ $v }}">{{ $t }}</option>@endforeach</select></label>@endforeach</div></details>
            <div class="grid gap-4 max-lg:hidden lg:grid-cols-4">@foreach($filters as $key => $options)<label class="text-sm font-bold">{{ __("catalog.filter.$key") }}<select x-model="f.{{ $key }}" class="field mt-1 font-normal"><option value="">{{ __('catalog.filter.all') }}</option>@foreach($options as $v => $t)<option value="{{ $v }}">{{ $t }}</option>@endforeach</select></label>@endforeach</div>
        </div>
        @if($loading)
            <p class="sr-only" role="status">{{ __('catalog.loading') }}</p>
            <div class="{{ $grid }} mt-8" aria-hidden="true">@for($i = 0; $i < 6; $i++)<div class="animate-pulse overflow-hidden rounded-lg border border-line bg-white"><span class="block aspect-video bg-line"></span><span class="grid gap-3 p-5"><span class="h-6 w-4/5 rounded-sm bg-line"></span><span class="h-4 w-full rounded-sm bg-line"></span><span class="h-4 w-3/5 rounded-sm bg-line"></span></span></div>@endfor</div>
        @else
            <div class="my-4 flex min-h-11 flex-wrap items-center justify-between gap-x-6" role="status">
                <p class="text-slate"><span x-text="new Intl.NumberFormat(document.documentElement.lang === 'bn' ? 'bn-BD' : 'en-US').format(count)">{{ num($courses->count()) }}</span> / {{ tcount('ui.courses_count', $courses->count()) }}</p>
                <button type="button" x-show="active || f.q" x-cloak @click="clear" class="min-h-11 font-bold text-runway underline underline-offset-4">{{ __('catalog.courses.clear') }}</button>
            </div>
            <ul class="{{ $grid }}">
                @foreach($courses as $course)
                    <x-course-card :course="$course" :eager="$loop->index < 3" data-course :data-category="$course['category']" :data-level="$course['level']" :data-format="$course['format']" :data-taught="$course['taught']" :data-price="$band($course['price'])"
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
</x-layout>
