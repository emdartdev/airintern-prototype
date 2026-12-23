<x-student-layout :title="__('student.nav.live')">
    <section class="mt-8"><h2 class="text-xl!">{{ __('student.live.upcoming') }}</h2>
        <ul class="mt-3 border-t-2 border-ink">@forelse($upcoming as $s)<x-session-row :session="$s" />@empty<li class="py-6 text-slate">{{ __('student.live.none') }}</li>@endforelse</ul></section>
    <section class="mt-14"><h2 class="text-xl!">{{ __('student.live.recordings') }}</h2>
        @if($recordings->isEmpty())<p class="mt-3 border-t-2 border-ink py-6 text-slate">{{ __('student.live.none_rec') }}</p>
        @else<ul class="mt-4 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">@foreach($recordings as $s)<li><a href="{{ lroute('student.recording', [$s['type'], $s['slug']]) }}" class="group block overflow-hidden rounded-lg border border-line bg-white hover:border-runway"><x-thumb :thumb="$s['thumb']" /><span class="block p-4"><span class="block text-sm text-slate">{{ __('student.live.type.'.$s['type']) }}</span><span class="block font-bold leading-snug group-hover:text-runway group-hover:underline">{{ $s['title'] }}</span><span class="mt-2 flex items-center gap-2 font-bold text-runway"><x-icon name="play" class="size-5" />{{ __('student.live.watch') }}</span></span></a></li>@endforeach</ul>@endif</section>
</x-student-layout>
