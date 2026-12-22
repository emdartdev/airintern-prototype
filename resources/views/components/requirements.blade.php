{{-- What is left before the certificate. --}}
@props(['enrolment'])
@php
    $e = $enrolment; $total = $e['work']->count(); $videos = $e['percent'] >= \App\Prototype\Learner::PASS;
    $rows = [
        [$videos, __('student.cert.videos'), num($e['percent']).'%', $videos ? null : tcount('student.cert.videos_left', $e['lessons_left']), lroute('student.player', $e['slug'])],
        [$e['submitted'] === $total, __('student.cert.submit_all'), __('student.cert.count', ['done' => num($e['submitted']), 'total' => num($total)]), null, null],
        [$e['approved'] === $total, __('student.cert.approve_all'), __('student.cert.count', ['done' => num($e['approved']), 'total' => num($total)]), null, null],
    ];
@endphp
<ol {{ $attributes->class('route') }}>
    @foreach($rows as $i => [$done, $title, $value, $left, $url])
        <li class="pb-9! {{ $done ? 'before:bg-success! after:border-success! after:bg-success!' : 'before:bg-field! after:border-field!' }}">
            <div class="flex flex-wrap items-baseline justify-between gap-x-6"><h3 class="text-lg!">{{ $title }}</h3><p class="font-bold {{ $done ? 'text-success' : '' }}">{{ $value }}</p></div>
            @if($done)<p class="flex items-center gap-2 text-success"><x-icon name="check" class="size-5" />{{ __('student.cert.done') }}</p>@endif
            @if($i === 0 && ! $done)<x-progress :value="$e['percent']" :mark="95" :label="$title" class="mt-3 max-w-md" /><x-go :href="$url" class="mt-2">{{ $left }}</x-go>@endif
            @if($i === 1 && ! $done)@foreach($e['work']->where('status', 'todo') as $w)<a class="go flex!" href="{{ lroute('student.assignment', $w['id']) }}">{{ $w['title'] }}</a>@endforeach @endif
            @if($i === 2 && ! $done)<ul class="mt-2 grid gap-1">@foreach($e['work']->whereIn('status', ['submitted', 'review', 'changes']) as $w)<li><a class="flex min-h-11 flex-wrap items-center gap-x-3 gap-y-1 py-1 hover:underline" href="{{ lroute('student.assignment', $w['id']) }}">{{ $w['title'] }}<x-work-status :status="$w['status']" /></a></li>@endforeach</ul>@endif
        </li>
    @endforeach
    <li class="{{ $e['certificate'] ? 'after:border-success!' : 'after:border-field!' }}"><h3 class="flex items-center gap-2 text-lg!"><x-icon name="award" />{{ $e['certificate'] ? __('student.cert.view') : __('home.certificate.title') }}</h3><p class="text-slate">{{ __('student.cert.issue_note') }}</p></li>
</ol>
