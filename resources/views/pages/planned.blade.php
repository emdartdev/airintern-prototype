<x-layout :title="$heading">
    <div class="wrap section grid min-h-[60vh] content-center gap-5">
        <h1 class="text-h2!">{{ $heading }}</h1>
        @if($note)<p class="lead">{{ $note }}</p>@endif
        <div class="max-w-xl border-s-4 border-sign ps-5">
            <p class="font-bold">{{ __('ui.planned.title') }}</p>
            <p class="text-slate">{{ __('ui.planned.body') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="lroute('courses.show', 'sabre-master-class')">{{ __('ui.planned.course') }}</x-button>
            <x-button variant="outline" :href="lroute('home')">{{ __('ui.planned.home') }}</x-button>
        </div>
    </div>
</x-layout>
