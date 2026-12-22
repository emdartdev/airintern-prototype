{{--
    The certificate. It borrows the boarding pass structure: a main part, a tear
    line and a stub with the code. The printable A4 version is x-certificate-sheet.
--}}
@props(['name', 'course', 'code', 'completed', 'issued'])
<article {{ $attributes->class('relative grid rounded-lg border border-line bg-white shadow-float sm:grid-cols-[1fr_13.5rem]') }}>
    <div class="flex flex-col p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <x-logo />
            <p class="text-sm text-slate">{{ __('home.certificate.title') }}</p>
        </div>
        <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-5">
            <div class="w-full"><dt class="text-sm text-slate">{{ __('home.certificate.name') }}</dt><dd class="text-3xl font-extrabold leading-tight">{{ $name }}</dd></div>
            <div class="w-full"><dt class="text-sm text-slate">{{ __('home.certificate.course') }}</dt><dd class="flex flex-wrap items-center gap-3 text-xl font-bold leading-tight">{{ $course['title'] }} <x-code-tile :code="$course['code']" size="sm" /></dd></div>
            <div><dt class="text-sm text-slate">{{ __('home.certificate.completed') }}</dt><dd class="font-bold">{{ $completed }}</dd></div>
            <div><dt class="text-sm text-slate">{{ __('home.certificate.issued') }}</dt><dd class="font-bold">{{ $issued }}</dd></div>
        </dl>
        <p class="mt-8 w-44 border-t border-ink pt-2 text-sm text-slate">{{ __('home.certificate.signature') }}</p>
    </div>
    <div class="flex items-center gap-5 border-t-2 border-dashed border-field p-6 sm:flex-col sm:justify-center sm:border-t-0 sm:border-s-2 sm:text-center">
        <x-qr :text="route('verify', $code)" class="size-24 shrink-0 sm:size-28" />
        <div>
            <p class="text-sm text-slate">{{ __('home.certificate.code') }}</p>
            <p lang="en" class="code mt-1 whitespace-nowrap font-bold">{{ $code }}</p>
            <p class="mt-2 text-sm text-slate">{{ __('home.certificate.verify') }}</p>
        </div>
    </div>
</article>
