@php($tone = ['valid' => ['bg-success-tint', 'text-success', 'badge-check'], 'missing' => ['bg-warning-tint', 'text-warning', 'circle-help'], 'revoked' => ['bg-error-tint', 'text-error', 'circle-x'], 'invalid' => ['bg-warning-tint', 'text-warning', 'triangle-alert']][$status] ?? null)
<x-layout :title="__('pages.verify')" :description="__('home.verify.body')">
    <div class="wrap max-w-4xl! pb-section pt-10 lg:pt-16">
        @if($status)
            <section class="overflow-hidden rounded-lg {{ $tone[0] }} p-6 sm:p-8" role="status"><div class="flex items-start gap-4"><x-icon :name="$tone[2]" class="size-10 {{ $tone[1] }}" /><div><h1 class="text-h3! sm:text-4xl!">{{ __("info.verify.$status") }}</h1><p class="mt-2">{{ $status === 'invalid' ? __('ui.verify.invalid') : __("info.verify.{$status}_body") }}</p><p class="mt-3"><span class="block text-sm">{{ __('ui.verify.label') }}</span><span lang="en" class="code font-bold">{{ $code }}</span></p></div></div></section>
            @if($status === 'valid')
                <x-certificate class="mt-8" :name="$certificate['name']" :course="$certificate['course']" :code="$code" :completed="ldate($certificate['completed'])" :issued="ldate($certificate['issued'])" />
            @elseif($status === 'revoked')
                <dl class="mt-6 grid gap-4 border-y border-line py-5 sm:grid-cols-3"><div><dt class="text-sm text-slate">{{ __('home.certificate.name') }}</dt><dd class="font-bold">{{ $certificate['name'] }}</dd></div><div><dt class="text-sm text-slate">{{ __('home.certificate.course') }}</dt><dd class="font-bold">{{ $certificate['course']['title'] }}</dd></div><div><dt class="text-sm text-slate">{{ __('info.verify.revoked_on') }}</dt><dd class="font-bold">{{ ldate($certificate['revoked']) }}</dd></div></dl>
            @endif
            <h2 class="mt-12 text-h3!">{{ __('info.verify.title') }}</h2>
        @else
            <h1 class="text-h2! lg:text-6xl!">{{ __('info.verify.title') }}</h1><p class="lead mt-3 text-slate">{{ __('home.verify.body') }}</p>
        @endif
        <x-verify-form class="mt-6 rounded-lg border-2 border-ink bg-white p-5 sm:p-8" />
        <p class="mt-5 text-slate">{{ __('info.verify.privacy') }}</p>
        @if($status && $status !== 'valid')<x-go :href="lroute('contact')" class="mt-2">{{ __('pages.contact') }}</x-go>@endif
    </div>
</x-layout>
