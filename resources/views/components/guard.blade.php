{{--
    Copy protection for a page with paid content. Everything to protect sits inside .protected.
    It hides the content, warns the person and saves the attempt. A browser cannot fully stop screen
    recording: the marks identify the person, and a DRM video host adds the real block (design/HANDOFF.md).
--}}
@props(['item'])
@php($buyer = app(\App\Prototype\Learner::class)->buyer())
<div x-data="guard(@js(['url' => lroute('student.guard'), 'item' => $item, 'token' => csrf_token(), 'acts' => __('student.guard.act')]))">
    <dialog x-ref="box" @close="release" role="alertdialog" aria-labelledby="guard-title" class="m-auto w-[min(36rem,calc(100vw-2rem))] rounded-lg border-t-8 border-error bg-white p-6 text-ink shadow-float sm:p-8">
        <h2 id="guard-title" class="flex items-start gap-3 text-2xl!"><x-icon name="triangle-alert" class="mt-0.5 size-8 shrink-0 text-error" />{{ __('student.guard.title') }}</h2>
        <p class="mt-4 font-bold" x-text="acts[type]"></p>
        <p class="mt-3">{{ __('student.guard.trace') }}</p>
        <p class="mt-3">{{ __('student.guard.law') }}</p>
        <div class="mt-4 rounded-md bg-error-tint px-4 py-3 text-sm"><p class="font-bold"><bdi>{{ $buyer['name'] }}</bdi>, <bdi>{{ $buyer['email'] }}</bdi>, <bdi>{{ $buyer['phone'] }}</bdi></p><p>{{ __('student.guard.logged') }}</p></div>
        <button type="button" class="btn btn-primary mt-6 max-sm:w-full" data-close>{{ __('student.guard.ok') }}</button>
    </dialog>
    <button type="button" x-show="away && !$refs.box.open" x-cloak @click="release" class="fixed inset-0 z-50 grid place-items-center bg-ink-deep/80 p-6 text-center text-lg font-bold text-white"><span>{{ __('student.guard.hidden') }}</span></button>
    <p class="print-only">{{ __('student.guard.title') }} {{ $buyer['name'] }}, {{ $buyer['email'] }}, {{ $buyer['phone'] }}</p>
</div>
