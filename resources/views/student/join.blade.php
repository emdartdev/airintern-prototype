@php($buyer = app(\App\Prototype\Learner::class)->buyer())
<x-student-layout :title="$session['title']" current="student.live">
    <div class="mt-6 grid max-w-3xl gap-8">
        <p class="text-lg">{{ $session['date'] ? ldate($session['date']) : '' }}@if($session['date']), <bdi class="font-bold">{{ digits($session['date']->isoFormat('HH:mm')) }}</bdi> <span class="text-slate">({{ __('catalog.events.tz') }})</span>@endif</p>
        <section class="rounded-lg border border-line bg-white p-6 sm:p-8"><h2 class="text-xl!">{{ __('student.live.before') }}</h2>
            <ul class="mt-4 grid gap-4">@foreach(__('student.live.rule') as $rule)<li class="flex gap-3"><x-icon :name="['user', 'lock', 'video'][$loop->index]" class="mt-0.5 shrink-0 text-runway" /><span>{{ $rule }}@if($loop->first)<bdi class="mt-1 block text-lg font-bold">{{ $buyer['name'] }}</bdi>@endif</span></li>@endforeach</ul>
            @if($session['meeting_url'])<a href="{{ $session['meeting_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-6 max-sm:w-full"><x-icon name="external-link" />{{ __('student.live.open', ['name' => meeting_name($session['meeting_url'])]) }}</a><p class="mt-2 text-sm text-slate">{{ __('student.live.app_note') }}</p>
            @else<p class="mt-6 font-bold">{{ ($session['online'] ?? true) ? __('student.live.no_link') : __('student.live.venue') }}</p>@endif</section>
        <x-go :href="lroute('student.live')">{{ __('student.nav.live') }}</x-go>
    </div>
</x-student-layout>
