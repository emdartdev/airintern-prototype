@php($first = request()->segment(1))
@php(app()->setLocale(in_array($first, ['bn', 'ar', 'zh'], true) ? $first : 'en'))
<x-layout :title="__('ui.error404.title')">
    <div class="wrap section grid min-h-[60vh] content-center gap-5">
        <x-code-tile code="404" size="lg" class="justify-self-start" />
        <h1 class="text-h2!">{{ __('ui.error404.title') }}</h1>
        <p class="lead">{{ __('ui.error404.body') }}</p>
        <div class="flex flex-wrap gap-3">
            <x-button :href="lroute('courses.index')">{{ __('ui.error404.courses') }}</x-button>
            <x-button variant="outline" :href="lroute('home')">{{ __('ui.error404.home') }}</x-button>
        </div>
    </div>
</x-layout>
