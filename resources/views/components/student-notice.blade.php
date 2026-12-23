@props(['notice', 'large' => false])
<article {{ $attributes->class(['overflow-hidden rounded-lg border bg-white', 'border-runway' => $notice['new'], 'border-line' => ! $notice['new']]) }}>
    <div @class(['grid', 'sm:grid-cols-[16rem_1fr]' => $notice['image'] && ! $large])>
        @if($notice['image'])<img src="{{ asset($notice['image']) }}" alt="" loading="lazy" @class(['w-full bg-paper object-cover', 'max-h-[60dvh] object-contain!' => $large, 'aspect-video sm:h-full sm:aspect-auto' => ! $large])>@endif
        <div class="p-5">
            <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate">@if($notice['new'])<span class="rounded-sm bg-runway px-2 font-bold text-white">{{ __('student.note.new') }}</span>@endif<span class="flex items-center gap-1.5"><x-icon :name="['module' => 'package', 'lesson' => 'monitor-play', 'live' => 'video', 'info' => 'info'][$notice['kind']]" class="size-4" />{{ __('student.note.kind.'.$notice['kind']) }}</span><span>{{ ldate($notice['date']) }}</span></p>
            <h3 class="mt-2">{{ $notice['title'] }}</h3><p class="mt-1">{{ $notice['text'] }}</p>
            <div class="mt-2 flex flex-wrap items-center gap-x-6 text-sm"><span class="text-slate">{{ $notice['course']['title'] ?? __('student.note.everyone') }}</span>
                @if($notice['link'])<a href="{{ $notice['link'] }}" target="_blank" rel="noopener noreferrer" class="go">{{ __('student.note.open_link') }}<x-icon name="external-link" class="size-4" /></a>@elseif($notice['course'] && app(\App\Prototype\Learner::class)->enrolment($notice['course']['slug']))<x-go :href="lroute('student.player', $notice['course']['slug'])">{{ __('student.note.open_course') }}</x-go>@endif</div>
        </div>
    </div>
</article>
