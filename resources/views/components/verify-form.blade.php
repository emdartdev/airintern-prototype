{{-- Certificate code field. Used on the home page and the verify page. --}}
@props(['id' => 'verify-code', 'variant' => 'primary'])
<form novalidate x-data="verifyForm(@js(lroute('verify')), @js(__('ui.verify')))" @submit.prevent="submit" {{ $attributes }}>
    <label for="{{ $id }}" class="mb-2 block font-bold">{{ __('ui.verify.label') }}</label>
    <div class="flex flex-col gap-3 sm:flex-row">
        <input id="{{ $id }}" x-ref="input" x-model="code" @input="error = ''" class="field code uppercase rtl:text-right" type="text" autocomplete="off" spellcheck="false" autocapitalize="characters" placeholder="TKA-XXXX-XXXX" maxlength="20" aria-describedby="{{ $id }}-hint {{ $id }}-error" :aria-invalid="!!error">
        <button class="btn btn-{{ $variant }} shrink-0" :aria-disabled="busy"><span x-text="busy ? @js(__('ui.verify.loading')) : @js(__('ui.verify.button'))">{{ __('ui.verify.button') }}</span></button>
    </div>
    <p id="{{ $id }}-error" role="alert" class="mt-2 flex items-start gap-2 font-bold text-error" x-show="error" x-cloak><x-icon name="triangle-alert" class="mt-0.5" /><span x-text="error"></span></p>
    <p id="{{ $id }}-hint" class="mt-2 text-sm text-slate" x-show="!error">{!! preg_replace('/TKA-\w{4}-\w{4}/', '<bdi dir="ltr" class="whitespace-nowrap">$0</bdi>', e(__('ui.verify.hint'))) !!}</p>
</form>
