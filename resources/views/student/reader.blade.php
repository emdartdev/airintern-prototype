@php
    $buyer = app(\App\Prototype\Learner::class)->buyer();
    // The marks swap places and content on every page.
    $texts = [$buyer['name'], $buyer['email'], $buyer['phone']];
    $spots = [[8, 6], [48, 17], [14, 34], [52, 50], [6, 66], [44, 80], [20, 92]];
@endphp
<x-student-layout :title="$ebook['title']" current="student.library">
    <p class="mt-2 text-sm text-slate">{{ __('student.read.sample') }}</p>
    <nav class="mt-4 flex max-w-2xl items-center justify-between gap-3" aria-label="{{ $ebook['title'] }}">
        @if($page > 1)<a href="{{ lroute('student.reader', [$ebook['slug'], $page - 1]) }}" class="grid size-12 place-items-center rounded-md border-2 border-ink hover:bg-ink hover:text-white" aria-label="{{ __('student.read.prev') }}"><x-icon name="arrow-right" flip class="rotate-180" /></a>@else<span class="size-12"></span>@endif
        <p class="font-bold">{{ __('student.read.page', ['page' => num($page), 'total' => num($last)]) }}</p>
        @if($page < $last)<a href="{{ lroute('student.reader', [$ebook['slug'], $page + 1]) }}" class="grid size-12 place-items-center rounded-md border-2 border-ink hover:bg-ink hover:text-white" aria-label="{{ __('student.read.next') }}"><x-icon name="arrow-right" flip /></a>@else<span class="size-12"></span>@endif
    </nav>
    <article class="protected relative mt-4 aspect-[3/4] min-h-120 w-full max-w-2xl overflow-hidden border border-line bg-white p-8 shadow-float sm:p-14">
        @if($sheet[0] === 'licence')
            <div class="flex h-full flex-col justify-between gap-8"><h2 class="text-h2!">{{ $ebook['title'] }}</h2><div class="border-t-4 border-ink pt-5"><p class="text-slate">{{ __('student.read.licence') }}</p><p class="mt-1 text-xl font-bold"><bdi>{{ $buyer['name'] }}</bdi></p><p><bdi>{{ $buyer['email'] }}</bdi><br><bdi>{{ $buyer['phone'] }}</bdi></p><p class="mt-4">{{ __('student.read.licence_body') }}</p></div><x-logo class="h-14 self-start" /></div>
        @elseif($sheet[0] === 'contents')
            <h2 class="text-h3!">{{ __('student.read.contents') }}</h2><ol class="mt-6 grid list-decimal gap-3 ps-6 text-lg">@foreach($ebook['inside'] as $line)<li>{{ $line }}</li>@endforeach</ol>
        @else
            <div lang="en" dir="ltr"><h2 class="text-h3!">{{ $sheet[1][0] }}</h2><p class="mt-5 text-lg">{{ $sheet[1][1] }}</p></div>
        @endif
        <div class="watermark" aria-hidden="true">@foreach($spots as $i => [$x, $y])<span class="mark mark-page" style="left: {{ ($x + $page * 11) % 56 }}%; top: {{ $y }}%"><bdi>{{ $texts[($i + $page) % 3] }}</bdi></span>@endforeach</div>
    </article>
    <p class="mt-4 flex max-w-2xl items-start gap-2 text-sm text-slate"><x-icon name="shield-check" class="size-5 shrink-0" />{{ __('student.lic.lead') }}</p>
    <x-go :href="lroute('student.library')" class="mt-3">{{ __('student.lib.title') }}</x-go>
    <x-guard :item="'ebook:'.$ebook['slug']" />
</x-student-layout>
