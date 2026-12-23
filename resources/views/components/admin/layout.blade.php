{{-- Admin shell: dense side menu on desktop, a fold-out menu on phones. No public header, footer or contact buttons. --}}
@props(['title', 'current', 'lead' => null, 'back' => null])
@php($languages = config('academy.locales'))
<x-layout :title="$title.' | '.__('admin.area')" bare>
    <header class="on-ink sticky top-0 z-30">
        <div class="flex h-14 items-center gap-1 px-4 lg:px-6">
            <a href="{{ lroute('admin.overview') }}" class="me-auto flex h-11 items-center gap-3"><x-logo reversed class="h-10" /><span class="border-s border-ink-line ps-3 font-bold">{{ __('admin.area') }}</span></a>
            <div class="max-sm:hidden"><x-site.menu :label="$languages[app()->getLocale()]['label']" align="end" :name="__('ui.nav.language')"><x-site.languages class="flex min-h-11 items-center rounded-sm px-3 hover:bg-runway-tint aria-[current]:font-bold aria-[current]:text-runway" /></x-site.menu></div>
            <a href="{{ lroute('home') }}" class="flex h-11 items-center gap-2 rounded-sm px-2.5 font-semibold hover:bg-ink-soft"><x-icon name="external-link" class="size-4" /><span class="max-sm:sr-only">{{ __('admin.site') }}</span></a>
        </div>
    </header>
    <div class="lg:grid lg:grid-cols-[14.5rem_minmax(0,1fr)]">
        <aside class="border-line bg-white max-lg:border-b lg:min-h-[calc(100dvh-3.5rem)] lg:border-e">
            <details class="lg:hidden"><summary class="flex min-h-12 items-center gap-3 px-4 font-bold"><x-icon name="menu" class="text-runway" /><span class="grow">{{ __('admin.s.'.$current) }}</span><span class="text-sm font-normal text-slate">{{ __('admin.menu') }}</span><x-icon name="chevron-down" class="turn" /></summary><x-admin.nav :current="$current" class="px-2" /><div class="mx-4 mt-3 flex flex-wrap gap-x-2 border-t border-line py-3 sm:hidden"><x-site.languages class="flex min-h-11 items-center rounded-sm px-3 aria-[current]:font-bold aria-[current]:text-runway" /></div></details>
            <x-admin.nav :current="$current" class="sticky top-14 max-h-[calc(100dvh-3.5rem)] overflow-y-auto px-2 py-3 max-lg:hidden" />
        </aside>
        <main id="main" tabindex="-1" class="min-w-0 px-4 pt-5 pb-28 outline-none lg:px-8 lg:pt-7">
            @if($back)<a href="{{ $back }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-runway"><x-icon name="arrow-right" flip class="size-4 -scale-x-100 rtl:scale-x-100!" />{{ __('admin.s.'.$current) }}</a>@endif
            <div class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-3">
                <div class="me-auto min-w-0"><h1 class="text-2xl! break-words">{{ $title }}</h1>@if($lead)<p class="mt-1 text-sm text-slate">{{ $lead }}</p>@endif</div>
                {{ $actions ?? '' }}
            </div>
            @if(session('done'))<p role="status" class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-md bg-success-tint px-4 py-2.5 font-bold text-success"><span class="flex items-center gap-2"><x-icon name="circle-check" />{{ session('done') }}</span>@if(session('see'))<a href="{{ session('see') }}" class="flex min-h-11 items-center underline underline-offset-4">{{ __('admin.see') }}</a>@endif</p>@endif
            {{ $slot }}
        </main>
    </div>
    {{-- One confirmation box for every risky action. Buttons fill it with data-confirm. --}}
    <dialog id="confirm" aria-labelledby="confirm-title" class="m-auto w-[min(28rem,calc(100vw-2rem))] rounded-lg bg-white p-6 text-ink shadow-float">
        <h2 id="confirm-title" class="text-xl! break-words"></h2><p id="confirm-body" class="mt-2 text-slate"></p>
        <form method="post" class="mt-6 flex flex-wrap gap-3">@csrf<input type="hidden" name="_method" value="POST"><button type="button" data-close class="btn btn-outline">{{ __('admin.cancel') }}</button><button class="btn bg-error text-white" id="confirm-ok"></button></form>
    </dialog>
</x-layout>
