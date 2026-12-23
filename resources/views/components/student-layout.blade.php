{{-- Student area: side menu on desktop, a fold-out menu on phones. --}}
@props(['title', 'lead' => null, 'current' => null, 'popup' => false])
@php
    $links = \App\Prototype\Navigation::student();
    $current ??= route_base();
    $here = collect($links)->firstWhere('route', $current) ?? $links[0];
@endphp
<x-layout :title="$title">
    <div class="wrap grid gap-x-14 pb-section lg:grid-cols-[15.5rem_minmax(0,1fr)]">
        <aside class="no-print max-lg:-mx-gutter max-lg:border-b max-lg:border-line max-lg:bg-white lg:pt-10">
            <details class="lg:hidden"><summary class="flex min-h-14 items-center gap-3 px-gutter font-bold"><x-icon :name="$here['icon']" class="text-runway" /><span class="grow">{{ $here['label'] }}</span><span class="shrink-0 text-sm font-normal text-slate">{{ __('student.nav.label') }}</span><x-icon name="chevron-down" class="turn" /></summary><div class="px-gutter pb-4"><x-student-nav :links="$links" :current="$current" /></div></details>
            <div class="sticky top-24 max-lg:hidden"><p class="px-3 text-sm text-slate">{{ __('ui.account.sample') }}</p><x-student-nav :links="$links" :current="$current" class="mt-2" /></div>
        </aside>
        <div class="min-w-0 pt-8 lg:pt-10">
            <h1 class="text-h3! sm:text-4xl!">{{ $title }}</h1>
            @if($lead)<p class="mt-2 text-slate">{{ $lead }}</p>@endif
            {{ $slot }}
        </div>
    </div>
    @php($pop = $popup ? app(\App\Prototype\Learner::class)->notices()->first(fn ($n) => $n['popup'] && $n['new'] && ! in_array($n['id'], \App\Prototype\Content::closedNotices(), true)) : null)
    @if($pop)<dialog data-autoopen="{{ $pop['id'] }}" aria-label="{{ $pop['title'] }}" class="m-auto max-h-[calc(100dvh-2rem)] w-[min(36rem,calc(100vw-2rem))] rounded-lg bg-white p-0 text-ink shadow-float" x-data="notice(@js($pop['id']))" @close="close"><x-student-notice :notice="$pop" large class="border-0!" /><div class="px-5 pb-5"><button type="button" class="btn btn-primary w-full" data-close>{{ __('ui.close') }}</button></div></dialog>@endif
</x-layout>
