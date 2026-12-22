{{--
    Prototype form with validation, loading, success and error states.
    In production, point it at a route and keep the same fields and messages.
    ?form=error on the address shows the failed state first.
--}}
@props(['button', 'doneTitle' => '', 'doneBody' => '', 'busy' => null, 'go' => null, 'variant' => 'primary', 'again' => true, 'note' => true])
<div x-data="demoForm(@js(['messages' => __('forms.err'), 'fail' => request('form') === 'error', 'go' => $go]))" {{ $attributes }}>
    <form x-ref="form" novalidate @submit.prevent="submit" x-show="state !== 'done'" class="grid gap-5">
        <p role="alert" x-show="state === 'failed'" x-cloak class="flex items-start gap-3 rounded-md bg-error-tint p-4 text-error"><x-icon name="triangle-alert" class="mt-0.5" />{{ __('forms.err.failed') }}</p>
        {{ $slot }}
        <div>
            <button class="btn btn-{{ $variant }} w-full sm:w-auto" :disabled="state === 'busy'" :class="state === 'busy' && 'opacity-70'"><span x-text="state === 'busy' ? @js($busy ?? __('forms.sending')) : @js($button)">{{ $button }}</span></button>
            @if($note)<p class="mt-3 text-sm text-slate">{{ __('forms.note') }}</p>@endif
        </div>
    </form>
    <div x-show="state === 'done'" x-cloak x-ref="done" tabindex="-1" role="status" class="rounded-lg bg-success-tint p-6 outline-none">
        <x-icon name="circle-check" class="size-9 text-success" />
        <p class="mt-3 text-xl font-bold">{{ $doneTitle }}</p>
        <p class="mt-1">{{ $doneBody ?: __('forms.reply') }}</p>
        @if($again)<button type="button" class="go mt-2" @click="again">{{ __('forms.again') }}</button>@endif
    </div>
</div>
