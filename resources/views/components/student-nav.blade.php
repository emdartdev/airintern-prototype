@props(['links', 'current'])
@php($unread = app(\App\Prototype\Learner::class)->notices()->where('new', true)->count())
<nav aria-label="{{ __('student.nav.label') }}" {{ $attributes }}>
    @foreach($links as $link)<a href="{{ $link['url'] }}" @if($link['route'] === $current) aria-current="page" @endif class="flex min-h-11 items-center gap-3 rounded-md px-3 leading-snug hover:bg-line aria-[current]:bg-runway-tint aria-[current]:font-bold aria-[current]:text-runway-deep"><x-icon :name="$link['icon']" class="shrink-0" /><span class="grow">{{ $link['label'] }}</span>@if($link['route'] === 'student.notices' && $unread)<span class="grid h-6 min-w-6 place-items-center rounded-full bg-error px-1.5 text-sm font-bold text-white"><span aria-hidden="true">{{ num($unread) }}</span><span class="sr-only">{{ tcount('student.note.new_count', $unread) }}</span></span>@endif</a>@endforeach
    <form method="post" action="{{ lroute('logout') }}" class="mt-2 border-t border-line pt-2">@csrf<button class="flex min-h-11 w-full items-center gap-3 rounded-md px-3 hover:bg-line"><x-icon name="log-out" flip />{{ __('student.nav.logout') }}</button></form>
</nav>
