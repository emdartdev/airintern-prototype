<x-student-layout popup :title="__('student.dash.hello')">
    {{-- The first thing: back to the lesson --}}
    @php($c = $current)
    <section class="on-ink mt-6 grid overflow-hidden rounded-lg md:grid-cols-[1.35fr_1fr]" aria-labelledby="continue">
        <div class="p-6 sm:p-8">
            <h2 id="continue" class="text-base! font-normal! text-ink-muted">{{ __('student.dash.continue') }}</h2>
            <p class="mt-3 text-h3 font-extrabold leading-tight">{{ $c['next']['title'] }}</p>
            <p class="mt-3 flex flex-wrap items-center gap-3"><span lang="en" class="code rounded-sm bg-sign px-2 text-sm font-bold text-ink">{{ $c['course']['code'] }}</span>{{ $c['course']['title'] }}</p>
            <x-button :href="lroute('student.player', [$c['slug'], $c['next']['n']])" class="mt-6"><x-icon name="play" />{{ __('student.dash.play') }}</x-button>
        </div>
        <div class="flex flex-col justify-end gap-3 bg-ink-deep p-6 sm:p-8">
            <p class="text-ink-muted">{{ __('student.dash.stopped', ['time' => "\u{2066}".num(intdiv($position, 60)).':'.num($position % 60)."\u{2069}"]) }}</p>
            <p class="font-bold">{{ __('student.learn.watched', ['done' => num(count($c['watched'])), 'total' => num($c['total'])]) }}</p>
            <x-progress :value="$c['percent']" :label="$c['course']['title']" class="bg-ink-line! [&>span]:bg-sign!" />
        </div>
    </section>
    @if($notices->isNotEmpty())
        <section class="mt-10" aria-labelledby="notes"><div class="flex flex-wrap items-center justify-between gap-x-6"><h2 id="notes" class="text-xl!">{{ __('student.nav.notices') }}</h2><x-go :href="lroute('student.notices')">{{ __('student.note.all') }}</x-go></div>
            <div class="mt-3 grid gap-4">@foreach($notices->take(2) as $n)<x-student-notice :notice="$n" />@endforeach</div></section>
    @endif
    @foreach($deadlines->where('status', 'changes')->take(1) as $w)
        <a href="{{ lroute('student.assignment', $w['id']) }}" class="mt-4 flex items-center gap-4 rounded-md bg-warning-tint p-4 text-warning hover:underline"><x-icon name="triangle-alert" class="shrink-0" /><span class="grow"><strong>{{ __('student.dash.new') }}:</strong> {{ $w['title'] }}</span><x-icon name="arrow-right" flip /></a>
    @endforeach
    <div class="mt-12 grid gap-12 xl:grid-cols-2">
        <section><h2 class="text-xl!">{{ __('student.dash.deadlines') }}</h2>
            <ul class="mt-3 border-t-2 border-ink">@forelse($deadlines as $w)<li class="border-b border-line"><a href="{{ lroute('student.assignment', $w['id']) }}" class="group block py-3"><span class="font-bold group-hover:text-runway group-hover:underline">{{ $w['title'] }}</span><span class="flex flex-wrap gap-x-4 text-sm text-slate"><span @class(['font-bold text-warning' => $w['due'] <= 3])>{{ tcount('student.dash.due', $w['due']) }}</span>{{ $w['course']['title'] }}</span></a></li>@empty<li class="py-4 text-slate">{{ __('student.dash.no_deadlines') }}</li>@endforelse</ul></section>
        <section><h2 class="text-xl!">{{ __('student.dash.live') }}</h2>
            <ul class="mt-3 border-t-2 border-ink">@forelse($sessions as $s)<x-session-row :session="$s" compact />@empty<li class="py-4 text-slate">{{ __('student.live.none') }}</li>@endforelse</ul><x-go :href="lroute('student.live')" class="mt-2">{{ __('student.nav.live') }}</x-go></section>
    </div>
    <section class="mt-12"><h2 class="text-xl!">{{ __('student.dash.progress') }}</h2>
        <ul class="mt-3 border-t-2 border-ink">@foreach($enrolments as $e)<li class="grid items-center gap-x-6 gap-y-2 border-b border-line py-4 sm:grid-cols-[1fr_14rem_3.5rem]"><a href="{{ lroute('student.player', $e['slug']) }}" class="flex min-h-11 items-center gap-4 font-bold hover:text-runway hover:underline"><x-code-tile :code="$e['course']['code']" size="sm" />{{ $e['course']['title'] }}</a><x-progress :value="$e['percent']" :label="$e['course']['title']" /><span class="font-bold tabular-nums sm:text-end">{{ num($e['percent']) }}%</span></li>@endforeach</ul></section>
</x-student-layout>
