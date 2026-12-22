@props(['links', 'current'])
<nav aria-label="{{ __('student.nav.label') }}" {{ $attributes }}>
    @foreach($links as $link)<a href="{{ $link['url'] }}" @if($link['route'] === $current) aria-current="page" @endif class="flex min-h-11 items-center gap-3 rounded-md px-3 leading-snug hover:bg-line aria-[current]:bg-runway-tint aria-[current]:font-bold aria-[current]:text-runway-deep"><x-icon :name="$link['icon']" class="shrink-0" />{{ $link['label'] }}</a>@endforeach
    <form method="post" action="{{ lroute('logout') }}" class="mt-2 border-t border-line pt-2">@csrf<button class="flex min-h-11 w-full items-center gap-3 rounded-md px-3 hover:bg-line"><x-icon name="log-out" flip />{{ __('student.nav.logout') }}</button></form>
</nav>
