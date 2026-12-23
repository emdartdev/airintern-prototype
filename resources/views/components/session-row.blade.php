{{-- One live class with its join button. The link itself is only on the join page. --}}
@props(['session', 'compact' => false])
<li {{ $attributes->class(['grid items-center gap-x-6 gap-y-3 border-b border-line py-4', $compact ? 'sm:grid-cols-[1fr_auto]' : 'sm:grid-cols-[8.5rem_1fr_auto]']) }}>
    @unless($compact)<x-thumb :thumb="$session['thumb']" class="max-sm:hidden" />@endunless
    <div><p class="text-sm text-slate">{{ __('student.live.type.'.$session['type']) }}</p><p class="font-bold leading-snug">{{ $session['title'] }}</p>
        <p class="text-sm">@if($session['date']){{ ldate($session['date']) }}, <bdi class="font-bold">{{ digits($session['date']->isoFormat('HH:mm')) }}</bdi> <span class="text-slate">({{ __('catalog.events.tz') }})</span>@else{{ __('student.live.any_time') }}@endif</p></div>
    @if($session['meeting_url'])<x-button :href="lroute('student.join', [$session['type'], $session['slug']])"><x-icon name="video" />{{ __('student.live.join') }}</x-button>
    @else<p class="max-w-56 text-sm text-slate">{{ ($session['online'] ?? true) ? __('student.live.no_link') : __('student.live.venue') }}</p>@endif
</li>
