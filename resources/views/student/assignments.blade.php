<x-student-layout :title="__('student.work.title')" :lead="__('student.work.lead')">
    @if($assignments->isEmpty())
        <div class="mt-10 border-s-4 border-sign ps-6"><p class="text-xl font-bold">{{ __('student.work.none') }}</p><x-button :href="lroute('student.learning')" class="mt-4">{{ __('student.nav.learning') }}</x-button></div>
    @else
        @foreach($assignments->groupBy(fn ($a) => $a['course']['title']) as $course => $list)
            <section class="mt-8"><h2 class="flex items-center gap-3 text-xl!"><x-code-tile :code="$list[0]['course']['code']" size="sm" />{{ $course }}</h2>
                <ul class="mt-3 border-t-2 border-ink">@foreach($list as $w)<li class="border-b border-line"><a href="{{ lroute('student.assignment', $w['id']) }}" class="group grid gap-x-6 gap-y-1.5 py-4 sm:grid-cols-[1fr_auto] sm:items-center"><span><span class="font-bold group-hover:text-runway group-hover:underline">{{ $w['title'] }}</span>@if(in_array($w['status'], ['todo', 'changes']) && $w['due'] !== null)<span class="block text-sm {{ $w['due'] <= 3 ? 'font-bold text-warning' : 'text-slate' }}">{{ tcount('student.dash.due', $w['due']) }}</span>@endif</span><span><x-work-status :status="$w['status']" /></span></a></li>@endforeach</ul></section>
        @endforeach
    @endif
</x-student-layout>
