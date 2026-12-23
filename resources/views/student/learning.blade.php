<x-student-layout :title="__('student.nav.learning')">
    @foreach([['student.learn.active', $enrolments->reject(fn ($e) => $e['certificate'])], ['student.learn.done', $enrolments->filter(fn ($e) => $e['certificate'])]] as [$heading, $list])
        @if($list->isNotEmpty())
            <section class="mt-8"><h2 class="text-xl!">{{ __($heading) }}</h2>
                <div class="mt-4 grid gap-5">
                    @foreach($list as $e)
                        <article class="rounded-lg border border-line bg-white p-5 sm:p-6">
                            <div class="flex flex-wrap items-start gap-5"><x-thumb :thumb="$e['course']['thumb']" class="w-full rounded-md sm:w-52" />
                                <div class="grow basis-56"><h3>{{ $e['course']['title'] }}</h3>
                                    @unless($e['certificate'])<p class="mt-1 text-slate">{{ __('student.learn.next', ['lesson' => $e['next']['title']]) }}</p>@endunless
                                    <p class="mt-3 flex justify-between gap-4 text-sm"><span>{{ __('student.learn.watched', ['done' => num(count($e['watched'])), 'total' => num($e['total'])]) }}</span><strong>{{ num($e['percent']) }}%</strong></p><x-progress :value="$e['percent']" :label="$e['course']['title']" class="mt-1.5" /></div>
                                <x-button :variant="$e['certificate'] ? 'outline' : 'primary'" :href="lroute('student.player', $e['slug'])" class="max-sm:w-full sm:self-center">{{ $e['certificate'] ? __('student.player.lessons') : __('course.cta.continue') }}</x-button></div>
                            <div class="mt-4 border-t border-line pt-2">@if($e['certificate'])<x-go :href="lroute('student.certificate', $e['certificate'])">{{ __('student.cert.view') }}</x-go>@else<x-go :href="lroute('student.requirements', $e['slug'])">{{ __('student.learn.requirements') }}</x-go>@endif</div>
                        </article>
                    @endforeach
                </div></section>
        @endif
    @endforeach
    <x-go :href="lroute('courses.index')" class="mt-8">{{ __('student.learn.find') }}</x-go>
</x-student-layout>
