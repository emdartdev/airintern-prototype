{{--
    AI Learning Assistant, on its own so any page can hold it.
    PROTOTYPE: answers are scripted samples. The key is read once to choose a sample
    state and then cleared. It is never stored, logged or sent, and the input has no name.
    ?assistant=connected|invalid|credit|error opens a state directly.
--}}
@props(['heading' => false])
@php
    $providers = ['gemini' => 'Google Gemini', 'openai' => 'OpenAI', 'claude' => 'Anthropic Claude'];
    $config = ['start' => request('assistant'), 'providers' => $providers, 'q' => array_values(__('student.ai.q')), 'a' => array_values(\Illuminate\Support\Arr::only(__('student.ai.a'), [0, 1, 2])), 'other' => __('student.ai.a.other')];
@endphp
<section x-data="assistant(@js($config))" aria-label="{{ __('student.ai.title') }}" {{ $attributes->class('flex flex-col overflow-hidden bg-white') }}>
    @if($heading){{ $heading }}@endif

    {{-- Connect --}}
    <div x-show="view === 'connect'" class="overflow-y-auto p-5">
        <h3>{{ __('student.ai.connect') }}</h3><p class="mt-2 text-slate">{{ __('student.ai.what_key') }}</p>
        <form @submit.prevent="connect" novalidate class="mt-5 grid gap-4">
            <fieldset><legend class="mb-2 font-bold">{{ __('student.ai.provider') }}</legend><div class="grid gap-2">@foreach($providers as $k => $name)<label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-md border border-field px-4 has-checked:border-runway has-checked:bg-runway-tint has-checked:font-bold"><input type="radio" name="ai-provider" value="{{ $k }}" x-model="provider" class="size-4 accent-runway" @checked($loop->first)>{{ $name }}</label>@endforeach</div></fieldset>
            <details class="rounded-md bg-paper"><summary class="flex min-h-11 items-center justify-between px-4 font-bold">{{ __('student.ai.guide') }}<x-icon name="chevron-down" class="turn" /></summary><ol class="grid list-decimal gap-2 px-4 pb-4 ps-9">@foreach(__('student.ai.step') as $step)<li>{{ $step }}</li>@endforeach</ol></details>
            <div x-id="['key']"><label :for="$id('key')" class="mb-1.5 block font-bold">{{ __('student.ai.key') }}</label><input x-ref="key" type="password" autocomplete="off" spellcheck="false" dir="ltr" class="field code" :id="$id('key')" :aria-invalid="!!problem"><p role="alert" x-show="problem" x-text="problem" x-cloak class="mt-1.5 text-sm font-bold text-error"></p><p class="mt-2 text-sm text-slate">{{ __('student.ai.key_note') }}</p></div>
            <button class="btn btn-primary" :disabled="busy" data-empty="{{ __('student.ai.empty') }}"><span x-text="busy ? @js(__('student.ai.checking')) : @js(__('student.ai.button'))">{{ __('student.ai.button') }}</span></button>
        </form>
    </div>

    {{-- Problems with the key --}}
    @foreach(['invalid' => 'error', 'credit' => 'warning'] as $k => $tone)
        <div x-show="view === '{{ $k }}'" x-cloak class="p-5"><div role="alert" class="rounded-md p-5 {{ $tone === 'error' ? 'bg-error-tint' : 'bg-warning-tint' }}"><x-icon name="{{ $k === 'invalid' ? 'key-round' : 'wallet' }}" class="size-7 {{ $tone === 'error' ? 'text-error' : 'text-warning' }}" /><h3 class="mt-3">{{ __("student.ai.$k") }}</h3><p class="mt-1">{{ __("student.ai.{$k}_body") }}</p></div><div class="mt-4 flex flex-wrap gap-3">@if($k === 'credit')<button type="button" class="btn btn-primary" @click="view = 'chat'">{{ __('student.ai.retry') }}</button>@endif<button type="button" class="btn {{ $k === 'credit' ? 'btn-outline' : 'btn-primary' }}" @click="reset">{{ __('student.ai.change') }}</button></div></div>
    @endforeach

    {{-- Chat --}}
    <div x-show="view === 'chat'" x-cloak class="flex min-h-0 grow flex-col">
        <div class="flex min-h-12 items-center gap-2 border-b border-line px-4 text-sm"><x-icon name="circle-check" class="size-4 text-success" /><span class="grow" x-text="@js(__('student.ai.connected', ['name' => '%'])).replace('%', providers[provider])"></span><button type="button" class="min-h-11 shrink-0 text-error underline underline-offset-4" @click="asking = true" x-show="!asking">{{ __('student.ai.remove') }}</button></div>
        <div x-show="asking" class="border-b border-line bg-error-tint px-5 py-3" role="alert"><p>{{ __('student.ai.remove_ask') }}</p><div class="mt-1 flex gap-6"><button type="button" class="min-h-11 font-bold text-error underline underline-offset-4" @click="reset">{{ __('student.ai.remove') }}</button><button type="button" class="min-h-11 font-bold underline underline-offset-4" @click="asking = false">{{ __('student.ai.keep') }}</button></div></div>
        <div x-ref="log" class="grow overflow-y-auto p-5" aria-live="polite">
            <div x-show="!messages.length"><p class="text-lg font-bold">{{ __('student.ai.start') }}</p></div>
            <template x-for="(m, i) in messages" :key="i"><div class="mb-4"><p x-show="m.q" class="ms-8 rounded-md bg-runway-tint px-4 py-3" x-text="m.q"></p><div x-show="m.a" class="mt-3 border-s-4 border-sign ps-4"><p class="text-sm font-bold text-warning">{{ __('student.ai.sample') }}</p><p class="mt-1" x-text="m.a"></p></div>
                <div x-show="m.failed" class="mt-3 rounded-md bg-error-tint p-4 text-error" role="alert"><p>{{ __('student.ai.error') }}</p><button type="button" class="min-h-11 font-bold underline underline-offset-4" @click="again(i)">{{ __('student.ai.retry') }}</button></div></div></template>
            <p x-show="thinking" class="flex items-center gap-3 text-slate" role="status"><span class="size-4 animate-spin rounded-full border-2 border-line border-t-runway"></span>{{ __('student.ai.thinking') }}</p>
            <div x-show="!thinking" class="mt-3 grid justify-items-start gap-2"><template x-for="(text, i) in left" :key="text"><button type="button" class="min-h-11 rounded-md border border-field px-4 py-2 text-start leading-snug hover:border-runway hover:text-runway" x-text="text" @click="send(text)"></button></template></div>
        </div>
        <form @submit.prevent="send($refs.ask.value)" class="border-t border-line p-4"><div class="flex gap-2"><input x-ref="ask" class="field min-w-0" autocomplete="off" aria-label="{{ __('student.ai.ask') }}" placeholder="{{ __('student.ai.placeholder') }}"><button class="btn btn-primary px-4!" aria-label="{{ __('student.ai.send') }}" :disabled="thinking"><x-icon name="send" flip /></button></div><p class="mt-2 text-sm text-slate">{{ __('student.ai.check') }}</p></form>
    </div>
</section>
