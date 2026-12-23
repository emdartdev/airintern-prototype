<x-layout :title="__('pages.master-classes.index')" :description="__('catalog.mc.lead')">
    <div class="wrap pt-10 lg:pt-16"><h1 class="text-h2! lg:text-7xl!">{{ __('pages.master-classes.index') }}</h1><p class="lead mt-3 text-slate">{{ __('catalog.mc.lead') }}</p></div>
    <ol class="wrap mt-10 pb-section">
        @foreach($classes as $class)
            <li class="border-t-2 border-ink last:border-b-2">
                <a href="{{ lroute('master-classes.show', $class['slug']) }}" class="group grid gap-x-10 gap-y-4 py-8 sm:grid-cols-[auto_1fr] lg:grid-cols-[20rem_auto_1fr_auto] lg:items-center">
                    <x-thumb :thumb="$class['thumb']" :code="false" class="rounded-md sm:col-span-2 lg:col-span-1" :eager="$loop->first" />
                    <x-date-block :date="$class['date']" />
                    <span><span class="block text-2xl font-extrabold leading-tight group-hover:text-runway group-hover:underline lg:text-3xl">{{ $class['title'] }}</span><span class="mt-2 block">{{ $class['summary'] }}</span>
                        <span class="mt-3 flex flex-wrap gap-x-6 text-slate"><span>{{ digits($class['date']->isoFormat('HH:mm')) }}, {{ tcount('catalog.mc.hours', $class['hours']) }}</span><span>{{ __('ui.format.live') }}</span><span @class(['font-bold text-warning' => $class['seats'] < 5])>{{ tcount('catalog.events.seats', $class['seats']) }}</span></span></span>
                    <x-price :amount="$class['price']" class="text-3xl sm:col-start-2 lg:col-start-4" />
                </a>
            </li>
        @endforeach
    </ol>
    <section class="bg-white py-14"><div class="wrap grid gap-6 lg:grid-cols-[1fr_1.4fr]"><h2 class="text-h3!">{{ __('catalog.mc.full') }}</h2><ul>@foreach($gds as $course)<x-course-row :course="$course" />@endforeach</ul></div></section>
</x-layout>
