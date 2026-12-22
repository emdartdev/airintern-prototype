@php($t = fn ($v) => \App\Prototype\Content::localize($v))
<x-admin.layout :title="$t($row['assignment'])" current="reviews" :back="lroute('admin.section', 'reviews')">
    <x-slot:actions><x-admin.badge :status="$row['status']" /></x-slot:actions>
    <dl class="mb-6 flex flex-wrap gap-x-10 gap-y-3 border-y border-line py-3 text-sm">@foreach(['student' => $t($row['name']), 'course' => $content->course($row['course'])['title'], 'date' => tcount('admin.day_ago', $row['days'])] as $k => $v)<div><dt class="text-slate">{{ __("admin.f.$k") }}</dt><dd class="font-bold">{{ $v }}</dd></div>@endforeach</dl>
    <div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_24rem]">
        <section><h2 class="text-lg!">{{ __('admin.review.file') }}</h2><p class="mt-2 flex items-center gap-3 text-sm"><x-icon name="file-text" class="text-runway" /><bdi class="font-bold">assignment.pdf</bdi><span class="text-slate" dir="ltr">2.1 MB</span></p>
            <x-photo :what="__('admin.review.preview')" size="1200 × 900" ratio="4/3" class="mt-3" /></section>
        <form method="post" action="{{ lroute('admin.decide', $row['id']) }}" novalidate x-data="{ choice: @js(old('decision', in_array($row['status'], ['approved', 'changes']) ? $row['status'] : 'approved')), busy: false }" @submit="busy = true" @pageshow.window="busy = false" class="xl:sticky xl:top-20 xl:self-start">
            @csrf
            <fieldset><legend class="mb-2 text-lg font-bold">{{ __('admin.review.decision') }}</legend><div class="grid gap-2">@foreach(['approved' => ['do.approve', 'circle-check', 'text-success'], 'changes' => ['review.ask', 'square-pen', 'text-warning']] as $v => [$l, $icon, $tone])<label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-md border border-field bg-white px-4 has-checked:border-runway has-checked:bg-runway-tint has-checked:font-bold has-focus-visible:outline-3 has-focus-visible:outline-runway"><input type="radio" name="decision" value="{{ $v }}" x-model="choice" class="size-4 accent-runway"><x-icon :name="$icon" :class="$tone" />{{ __("admin.$l") }}</label>@endforeach</div></fieldset>
            <label for="feedback" class="mt-5 mb-1 block text-sm font-bold">{{ __('admin.review.feedback') }}<span class="font-normal text-slate" x-show="choice === 'approved'"> ({{ __('forms.optional') }})</span></label>
            <textarea id="feedback" name="feedback" rows="6" class="field py-2.5" aria-describedby="feedback-help" @error('feedback') aria-invalid="true" @enderror>{{ old('feedback', $row['feedback'] ?? '') }}</textarea>
            <div id="feedback-help"><p class="mt-1 text-sm text-slate">{{ __('admin.review.feedback_hint') }}</p>@error('feedback')<p role="alert" class="mt-1 flex items-start gap-2 text-sm font-bold text-error"><x-icon name="triangle-alert" class="mt-0.5 size-4" />{{ $message }}</p>@enderror</div>
            <button class="btn btn-primary mt-4 w-full" :disabled="busy"><span x-text="choice === 'approved' ? @js(__('admin.do.approve')) : @js(__('admin.review.ask'))">{{ __('admin.do.approve') }}</span></button>
            @if($next)<x-go :href="lroute('admin.edit', ['reviews', $next['id']])" class="mt-3">{{ __('admin.review.next') }}</x-go>@endif
        </form>
    </div>
</x-admin.layout>
