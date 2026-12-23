@php
    $e = $enrolment; $slug = $e['slug']; $n = $lesson['n']; $done = in_array($n, $e['watched'], true);
    $tab = 'min-h-12 shrink-0 border-b-4 border-transparent px-1 font-semibold aria-selected:border-runway aria-selected:font-bold';
@endphp
<x-layout :title="$lesson['title']">
    <div x-data="lesson(@js(['key' => "$slug-$n", 'length' => $lesson['minutes'] * 60, 'start' => $position]))" @keydown.escape.window="sheet = false" @guard-stop.window="playing = false" class="lg:grid lg:grid-cols-[minmax(0,1fr)_24rem] xl:grid-cols-[minmax(0,1fr)_27rem]">
        <div class="min-w-0">
            {{-- Video. It stays in view on a phone, also behind the assistant sheet. --}}
            <div x-ref="video" class="on-ink sticky top-16 z-20 bg-ink-deep xl:top-18 lg:static" data-keep-clear>
                @if($lesson['video'])<x-protected-video :url="$lesson['video']" :title="$lesson['title']" :thumb="$e['course']['thumb']" class="mx-auto max-h-[72dvh]" />
                @else
                <div class="protected relative mx-auto grid aspect-video max-h-[68dvh] place-items-center overflow-hidden">
                    <div class="grid justify-items-center gap-3 px-4 text-center"><button type="button" @click="toggle" class="grid size-16 place-items-center rounded-full bg-sign text-ink hover:bg-sign-press" :aria-label="playing ? @js(__('student.player.pause')) : @js(__('student.player.play'))"><x-icon name="play" class="size-7" x-show="!playing" /><x-icon name="pause" class="size-7" x-show="playing" x-cloak /></button><p class="text-sm text-ink-muted">{{ __('student.player.video') }}</p></div>
                    <x-watermark />
                </div>
                {{-- Controls are always left-to-right --}}
                <div dir="ltr" class="flex items-center gap-x-0.5 border-t border-ink-line px-2 sm:gap-x-3 sm:px-4">
                    <button type="button" @click="toggle" class="grid size-11 place-items-center" :aria-label="playing ? @js(__('student.player.pause')) : @js(__('student.player.play'))"><x-icon name="play" x-show="!playing" /><x-icon name="pause" x-show="playing" x-cloak /></button>
                    <button type="button" @click="seek(time - 10)" class="grid size-11 place-items-center" aria-label="{{ __('student.player.back10') }}"><x-icon name="rotate-ccw" /></button>
                    <input type="range" min="0" :max="length" step="1" x-model.number="time" @change="save" aria-label="{{ __('student.player.seek') }}" :aria-valuetext="clock(time)" class="h-11 min-w-20 grow accent-sign">
                    <span class="px-1 text-sm whitespace-nowrap tabular-nums"><span x-text="clock(time)">0:00</span><span class="max-sm:hidden"> / </span><span class="max-sm:hidden" x-text="clock(length)">{{ $lesson['minutes'] }}:00</span></span>
                    <button type="button" @click="speed = { 1: 1.25, 1.25: 1.5, 1.5: 0.75, 0.75: 1 }[speed]" class="h-11 min-w-11 text-sm font-bold" aria-label="{{ __('student.player.speed') }}"><span x-text="speed + '×'">1×</span></button>
                </div>
                @endif
            </div>

            <div class="px-gutter py-6 lg:px-10">
                <a href="{{ lroute('student.learning') }}" class="go"><x-icon name="arrow-right" flip class="size-5 rotate-180" />{{ __('student.player.back') }}</a>
                <p class="mt-2 text-sm text-slate">{{ $e['course']['title'] }} / {{ $lesson['module_title'] }}</p>
                <h1 class="mt-1 text-h3! sm:text-4xl!">{{ $lesson['title'] }}</h1>
                @if($lesson['meet'] || $lesson['at'])<div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3 rounded-md bg-runway-tint p-4"><p class="grow"><strong class="block">{{ __('student.player.live') }}</strong>@if($lesson['at']){{ ldate($lesson['at']) }}, <bdi>{{ digits(\Carbon\CarbonImmutable::parse($lesson['at'])->isoFormat('HH:mm')) }}</bdi>@endif</p>@if($lesson['meet'])<a href="{{ $lesson['meet'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary"><x-icon name="video" />{{ __('student.live.join') }}</a>@endif</div>@endif
                <p class="mt-3 flex items-start gap-2 text-sm text-slate"><x-icon name="shield-check" class="size-5 shrink-0" />{{ __('student.player.protected') }}</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    @if($done)<p class="flex min-h-12 items-center gap-2 pe-3 font-bold text-success"><x-icon name="circle-check" />{{ __('student.player.watched') }}</p>
                        @if($n < $e['total'])<x-button :href="lroute('student.player', [$slug, $n + 1])">{{ __('student.player.next') }}<x-icon name="arrow-right" flip /></x-button>@else<x-button :href="lroute('student.requirements', $slug)">{{ __('student.learn.requirements') }}</x-button>@endif
                    @else<form method="post" action="{{ lroute('student.watched', [$slug, $n]) }}">@csrf<button class="btn btn-primary"><x-icon name="check" />{{ __('student.player.mark') }}</button></form>@endif
                    <button type="button" x-ref="opener" @click="openAssistant" :aria-expanded="sheet" class="btn btn-outline lg:hidden"><x-icon name="sparkles" />{{ __('student.player.assistant') }}</button>
                </div>

                <div role="tablist" aria-label="{{ $lesson['title'] }}" class="mt-8 flex gap-6 overflow-x-auto border-b border-line" @keydown.right="move(1)" @keydown.left="move(-1)">
                    @foreach(['lessons', 'notes', 'resources', 'assignment'] as $t)<button type="button" role="tab" id="tab-{{ $t }}" aria-controls="panel-{{ $t }}" @click="tab = '{{ $t }}'" :aria-selected="tab === '{{ $t }}'" :tabindex="tab === '{{ $t }}' ? 0 : -1" class="{{ $tab }} {{ $t === 'lessons' ? 'lg:hidden' : '' }}">{{ __("student.player.$t") }}</button>@endforeach
                </div>
                <div class="py-6">
                    <div role="tabpanel" id="panel-lessons" aria-labelledby="tab-lessons" x-show="tab === 'lessons'" class="lg:hidden"><x-lesson-list :enrolment="$e" :modules="$modules" :current="$n" /></div>
                    <div role="tabpanel" id="panel-notes" aria-labelledby="tab-notes" x-show="tab === 'notes'" x-cloak><label for="note" class="mb-1.5 block font-bold">{{ __('student.player.note_label') }}</label><textarea id="note" rows="6" class="field py-3" x-model="note" @input="save"></textarea><div class="mt-2 flex flex-wrap items-center gap-x-6"><button type="button" class="inline-flex min-h-11 items-center gap-2 font-bold text-runway underline underline-offset-4" @click="stamp"><x-icon name="clock" class="size-5" /><span>{{ __('student.player.note_time') }} (<bdi x-text="clock(time)"></bdi>)</span></button><p class="text-sm text-slate">{{ __('student.player.note_hint') }}</p></div></div>
                    <div role="tabpanel" id="panel-resources" aria-labelledby="tab-resources" x-show="tab === 'resources'" x-cloak><ul>@foreach(['sheet' => 'PDF', 'slides' => 'PDF'] as $r => $f)<li x-data="{ ok: false }" class="flex flex-wrap items-center gap-4 border-b border-line py-3"><span lang="en" class="code text-sm font-bold">{{ $f }}</span><span class="grow font-bold">{{ __("student.player.$r") }}<span class="block text-sm font-normal text-slate">{{ __('student.read.stamp') }}</span><span x-show="ok" x-cloak role="status" class="block text-sm text-success">{{ __('catalog.resources.done') }}</span></span><button type="button" @click="ok = true" class="btn btn-outline"><x-icon name="download" />{{ __('catalog.resources.download') }}</button></li>@endforeach</ul></div>
                    <div role="tabpanel" id="panel-assignment" aria-labelledby="tab-assignment" x-show="tab === 'assignment'" x-cloak>@if($assignment)<h2 class="text-xl!">{{ $assignment['title'] }}</h2><p class="mt-2"><x-work-status :status="$assignment['status']" /></p><p class="mt-3 max-w-prose">{{ __('student.work.say.'.$assignment['status']) }}</p><x-button variant="outline" :href="lroute('student.assignment', $assignment['id'])" class="mt-4">{{ __('student.player.assignment') }}<x-icon name="arrow-right" flip /></x-button>@else<p class="text-slate">{{ __('student.player.no_assignment') }}</p>@endif</div>
                </div>
            </div>
        </div>

        {{-- Desktop: lessons or assistant beside the video. Phone: the same assistant becomes a sheet under the video. --}}
        <aside class="border-line bg-white lg:sticky lg:top-16 lg:flex lg:h-[calc(100dvh-4rem)] lg:flex-col lg:self-start lg:border-s xl:top-18 xl:h-[calc(100dvh-4.5rem)]">
            <div class="hidden border-b border-line lg:grid lg:grid-cols-2" role="tablist" aria-label="{{ $e['course']['title'] }}">@foreach(['lessons' => 'monitor-play', 'assistant' => 'sparkles'] as $s => $i)<button type="button" role="tab" @click="side = '{{ $s }}'" :aria-selected="side === '{{ $s }}'" class="flex min-h-14 items-center justify-center gap-2 border-b-4 border-transparent px-2 font-semibold leading-tight aria-selected:border-runway aria-selected:font-bold"><x-icon :name="$i" class="shrink-0" />{{ __("student.player.$s") }}</button>@endforeach</div>
            <div x-show="side === 'lessons'" class="hidden grow overflow-y-auto p-5 lg:block"><x-lesson-list :enrolment="$e" :modules="$modules" :current="$n" /></div>
            <div x-show="sheet || side === 'assistant'" x-cloak :class="sheet || 'max-lg:hidden'" class="sheet flex min-h-0 grow flex-col" :style="`--sheet-top:${top}px`" data-keep-clear><x-assistant class="min-h-0 grow"><x-slot:heading><div class="flex min-h-14 items-center border-b border-line ps-5 lg:hidden"><h2 class="grow text-lg!">{{ __('student.ai.title') }}</h2><button type="button" id="shut-assistant" @click="closeAssistant" class="grid size-14 place-items-center" aria-label="{{ __('ui.close') }}"><x-icon name="x" /></button></div></x-slot:heading></x-assistant></div>
        </aside>
    </div>
    <x-guard :item="'course:'.$slug" />
</x-layout>
