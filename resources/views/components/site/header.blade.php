@php
    $nav = \App\Prototype\Navigation::main();
    $role = $state->role();
    $account = $state->isGuest() ? [] : \App\Prototype\Navigation::account($role);
    $current = config('academy.locales')[app()->getLocale()]['label'];
    $here = route_base();
    $item = 'flex min-h-11 items-center rounded-sm px-3 hover:bg-runway-tint aria-[current]:font-bold aria-[current]:text-runway';
    $accountName = $role === 'admin' ? __('ui.account.sample_admin') : __('ui.account.sample');
@endphp
<header class="on-ink no-print sticky top-0 z-30">
    <div class="wrap flex h-16 items-center gap-1 xl:h-18">
        <a href="{{ lroute('home') }}" class="me-auto flex h-11 items-center xl:me-4"><x-logo reversed class="h-11 xl:h-12" /></a>

        <nav aria-label="{{ __('ui.nav.main') }}" class="me-auto hidden items-center xl:flex">
            @foreach($nav as $link)
                @isset($link['children'])
                    <x-site.menu :label="$link['label']">
                        @foreach($link['children'] as $child)<a href="{{ $child['url'] }}" class="{{ $item }}" @if($child['route'] === $here) aria-current="page" @endif>{{ $child['label'] }}</a>@endforeach
                    </x-site.menu>
                @else
                    <a href="{{ $link['url'] }}" @if($link['route'] === $here) aria-current="page" @endif class="flex h-11 items-center rounded-sm px-2.5 font-semibold whitespace-nowrap hover:bg-ink-soft aria-[current]:underline aria-[current]:decoration-sign aria-[current]:decoration-2 aria-[current]:underline-offset-8">{{ $link['label'] }}</a>
                @endisset
            @endforeach
        </nav>

        <a href="{{ lroute('verify') }}" class="hidden h-11 items-center gap-2 rounded-sm px-2.5 font-semibold whitespace-nowrap hover:bg-ink-soft md:flex"><x-icon name="shield-check" class="text-sign" />{{ __('ui.nav.verify') }}</a>
        <div class="hidden xl:block">
            <x-site.menu :label="$current" align="end" :name="__('ui.nav.language').': '.$current"><x-site.languages :class="$item" /></x-site.menu>
        </div>
        <a href="{{ lroute('cart') }}" class="relative grid size-11 place-items-center rounded-sm hover:bg-ink-soft" aria-label="{{ __('ui.nav.cart') }}"><x-icon name="shopping-cart" />@if($n = count(session('cart', [])))<span class="absolute end-0 top-0.5 grid size-5 place-items-center rounded-full bg-sign text-xs font-bold leading-none text-ink">{{ num($n) }}</span>@endif</a>
        @if($state->isGuest())
            <a href="{{ lroute('login') }}" class="hidden h-11 items-center rounded-md border-2 border-ink-line px-4 font-bold whitespace-nowrap hover:border-white xl:flex">{{ __('ui.nav.login') }}</a>
        @else
            <div class="hidden xl:block">
                <x-site.menu :label="$accountName" align="end" :name="__('ui.nav.account')">
                    @foreach($account as $link)<a href="{{ $link['url'] }}" class="{{ $item }}">{{ $link['label'] }}</a>@endforeach
                </x-site.menu>
            </div>
        @endif
        <button type="button" data-dialog="mobile-menu" class="-me-2 flex h-11 items-center gap-2 px-2 font-bold xl:hidden"><x-icon name="menu" class="size-6" /><span class="max-sm:sr-only">{{ __('ui.nav.menu') }}</span></button>
    </div>
</header>

{{-- Mobile and tablet menu --}}
<dialog id="mobile-menu" aria-label="{{ __('ui.nav.menu') }}" class="on-ink ms-auto me-0 h-dvh max-h-none w-full max-w-md overflow-y-auto p-0">
    <div class="flex h-16 items-center justify-between px-gutter">
        <x-logo reversed class="h-11" />
        <button type="button" data-close class="-me-3 grid size-11 place-items-center" aria-label="{{ __('ui.nav.close_menu') }}"><x-icon name="x" class="size-6" /></button>
    </div>
    <div class="grid gap-6 px-gutter pb-12 pt-2">
        <div class="grid gap-3">
            @if($state->isGuest())
                <x-button :href="lroute('login')">{{ __('ui.nav.login') }}</x-button>
            @else
                <p class="font-bold">{{ $accountName }}</p>
                <div class="flex flex-wrap gap-x-5">@foreach($account as $link)<a href="{{ $link['url'] }}" class="flex min-h-11 items-center underline underline-offset-4">{{ $link['label'] }}</a>@endforeach</div>
            @endif
            <a href="{{ lroute('verify') }}" class="btn btn-outline"><x-icon name="shield-check" />{{ __('ui.nav.verify') }}</a>
        </div>
        <nav aria-label="{{ __('ui.nav.main') }}">
            @foreach($nav as $link)
                @isset($link['children'])
                    <details class="border-t border-ink-line" @if($loop->first) open @endif>
                        <summary class="flex min-h-13 items-center justify-between text-lg font-bold">{{ $link['label'] }}<x-icon name="chevron-down" class="turn" /></summary>
                        <div class="grid pb-3 ps-4">@foreach($link['children'] as $child)<a href="{{ $child['url'] }}" class="flex min-h-11 items-center text-ink-muted hover:text-white">{{ $child['label'] }}</a>@endforeach</div>
                    </details>
                @else
                    <a href="{{ $link['url'] }}" class="flex min-h-13 items-center border-t border-ink-line text-lg font-bold">{{ $link['label'] }}</a>
                @endisset
            @endforeach
        </nav>
        <div class="border-t border-ink-line pt-4">
            <p class="flex items-center gap-2 font-bold"><x-icon name="languages" />{{ __('ui.nav.language') }}</p>
            <div class="mt-2 grid grid-cols-2 gap-2"><x-site.languages class="flex min-h-11 items-center justify-center rounded-md border border-ink-line aria-[current]:border-sign aria-[current]:font-bold aria-[current]:text-sign" /></div>
        </div>
    </div>
</dialog>
