@php
    $list = lroute('admin.section', 'courses');
    $tabs = $row ? ['details', 'curriculum', 'assignments', 'rules'] : [];
    $tab = in_array($tab, $tabs, true) ? $tab : 'details';
@endphp
<x-admin.layout :title="$row ? \App\Prototype\Content::localize($row['title']) : __('admin.new.courses')" current="courses" :back="$list" :lead="$row ? null : __('admin.course.new_hint').' '.__('admin.course.after_create')">
    @if($row)
        <x-slot:actions><x-admin.badge :status="$row['status']" />@unless(isset($row['added']))<a href="{{ lroute($row['category'] === 'track' ? 'tracks.show' : 'courses.show', $row['id']) }}" class="go">{{ __('admin.see') }}</a>@endunless</x-slot:actions>
        <nav class="mb-6 flex gap-1 overflow-x-auto border-b border-line" aria-label="{{ __('admin.s.courses') }}">@foreach($tabs as $t)<a href="{{ lroute('admin.edit', ['courses', $row['id'], 'tab' => $t]) }}" @if($t === $tab) aria-current="page" @endif class="flex min-h-11 items-center border-b-4 border-transparent px-3 whitespace-nowrap aria-[current]:border-runway aria-[current]:font-bold">{{ __("admin.course.$t") }}</a>@endforeach</nav>
    @endif
    @if($tab === 'details')
        <x-admin.form :action="$row ? lroute('admin.update', ['courses', $row['id']]) : lroute('admin.store', 'courses')" :method="$row ? 'PUT' : 'POST'" :cancel="$list" :button="$row ? null : __('admin.new.courses')">
            @foreach($section['fields'] as $key => $field)<x-admin.input :name="$key" :kind="$field[0]" :options="value($field[1] ?? []) ?? []" :required="$field[2] ?? false" :label="isset($field[3]) ? __('admin.f.'.$field[3]) : null" :value="$row[$key] ?? null" />@endforeach
        </x-admin.form>
    @elseif($tab === 'curriculum')
        <form method="post" action="{{ lroute('admin.curriculum', $row['id']) }}" x-data="curriculum(@js($modules))" @submit="$refs.json.value = JSON.stringify(modules); busy = true" @pageshow.window="busy = false" class="max-w-4xl">
            @csrf<input type="hidden" name="modules" x-ref="json">
            @if($errors->any())<p role="alert" class="mb-5 rounded-md bg-error-tint px-4 py-3 font-bold text-error">{{ $errors->first() }}</p>@endif
            <x-admin.languages class="mb-5" />
            <p x-show="!modules.length" x-cloak class="rounded-md border border-dashed border-field bg-white p-8 text-center text-slate">{{ __('admin.course.empty') }}</p>
            <ol class="grid gap-4">
                <template x-for="(m, i) in modules" :key="m.key">
                    <li class="rounded-md border border-line bg-white" :data-module="m.key">
                        <div class="flex flex-wrap items-center gap-2 border-b border-line bg-paper p-2 sm:flex-nowrap">
                            <span class="w-24 shrink-0 px-2 whitespace-nowrap text-sm font-bold max-sm:grow" x-text="@js(__('admin.course.module', ['n' => '#'])).replace('#', count(i + 1))"></span>
                            <input class="field min-h-11! font-bold max-sm:order-last" x-model="m.title[lang]" :placeholder="m.title.en || @js(__('admin.course.module_name'))" aria-label="{{ __('admin.course.module_name') }}" :dir="lang === 'ar' ? 'rtl' : 'ltr'">
                            <div class="flex shrink-0"><button type="button" @click="move(modules, i, -1, $el)" :disabled="i === 0" class="grid size-11 place-items-center rounded-sm hover:bg-line disabled:opacity-30" aria-label="{{ __('admin.course.up') }}"><x-icon name="chevron-up" /></button><button type="button" @click="move(modules, i, 1, $el)" :disabled="i === modules.length - 1" class="grid size-11 place-items-center rounded-sm hover:bg-line disabled:opacity-30" aria-label="{{ __('admin.course.down') }}"><x-icon name="chevron-down" /></button><button type="button" @click="modules.splice(i, 1)" class="grid size-11 place-items-center rounded-sm text-error hover:bg-error-tint" aria-label="{{ __('admin.course.remove') }}"><x-icon name="trash-2" class="size-4.5" /></button></div>
                        </div>
                        <ul class="px-2 py-1">
                            <template x-for="(l, j) in m.lessons" :key="l.key">
                                <li class="flex flex-wrap items-center gap-x-2 border-line py-1 not-last:border-b max-sm:py-2 sm:flex-nowrap" :class="l.open && 'flex-wrap!'">
                                    <span class="w-8 shrink-0 text-center text-sm text-slate" x-text="count(j + 1)"></span>
                                    <input class="field min-h-11! min-w-0 max-sm:w-[calc(100%-2.5rem)]" :class="l.open && 'w-[calc(100%-2.5rem)]!'" x-model="l.title[lang]" :placeholder="l.title.en || @js(__('admin.course.lesson_name'))" aria-label="{{ __('admin.course.lesson_name') }}" :dir="lang === 'ar' ? 'rtl' : 'ltr'">
                                    <label class="flex min-h-11 shrink-0 cursor-pointer items-center gap-2 px-2 text-sm max-sm:me-auto max-sm:ps-10"><input type="checkbox" x-model="l.free" class="size-5 accent-runway">{{ __('admin.course.free') }}</label>
                                    <button type="button" @click="l.open = !l.open" :aria-expanded="!!l.open" class="flex min-h-11 shrink-0 items-center gap-1.5 rounded-sm px-2 text-sm font-bold text-runway hover:bg-runway-tint"><x-icon name="link" class="size-4" />{{ __('admin.course.links') }}<span x-show="l.video || l.meet" class="size-2 rounded-full bg-success"></span></button>
                                    <div class="flex shrink-0"><button type="button" @click="move(m.lessons, j, -1, $el)" :disabled="j === 0" class="grid size-11 place-items-center rounded-sm hover:bg-line disabled:opacity-30" aria-label="{{ __('admin.course.up') }}"><x-icon name="chevron-up" /></button><button type="button" @click="move(m.lessons, j, 1, $el)" :disabled="j === m.lessons.length - 1" class="grid size-11 place-items-center rounded-sm hover:bg-line disabled:opacity-30" aria-label="{{ __('admin.course.down') }}"><x-icon name="chevron-down" /></button><button type="button" @click="m.lessons.splice(j, 1)" class="grid size-11 place-items-center rounded-sm text-error hover:bg-error-tint" aria-label="{{ __('admin.course.remove') }}"><x-icon name="trash-2" class="size-4.5" /></button></div>
                                    <template x-if="l.open"><div class="grid w-full gap-3 rounded-md bg-paper p-3 sm:grid-cols-2"><label class="text-sm font-bold sm:col-span-2">{{ __('admin.course.video_link') }}<input type="url" dir="ltr" x-model="l.video" placeholder="https://" class="field mt-1 font-normal"><span class="mt-1 block font-normal text-slate">{{ __('admin.h.recording') }}</span></label><label class="text-sm font-bold">{{ __('admin.course.meet_link') }}<input type="url" dir="ltr" x-model="l.meet" placeholder="https://" class="field mt-1 font-normal"></label><label class="text-sm font-bold">{{ __('admin.course.live_at') }}<input type="datetime-local" dir="ltr" x-model="l.at" class="field mt-1 font-normal"></label></div></template>
                                </li>
                            </template>
                        </ul>
                        <div class="flex flex-wrap items-center gap-x-6 border-t border-line px-3 py-1"><button type="button" @click="addLesson(m)" class="go text-sm"><x-icon name="plus" class="size-4" />{{ __('admin.course.add_lesson') }}</button><label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" class="size-5 accent-runway" :checked="!!m.assignment" @change="m.assignment = $el.checked ? text() : null">{{ __('admin.course.has_assignment') }}</label></div>
                        <template x-if="m.assignment"><div class="px-3 pb-3"><input class="field min-h-11!" x-model="m.assignment[lang]" :placeholder="m.assignment.en || @js(__('admin.course.assignment_name'))" aria-label="{{ __('admin.course.assignment_name') }}" :dir="lang === 'ar' ? 'rtl' : 'ltr'"></div></template>
                    </li>
                </template>
            </ol>
            <button type="button" @click="addModule()" class="btn btn-outline mt-4"><x-icon name="plus" />{{ __('admin.course.add_module') }}</button>
            <div class="savebar sticky bottom-0 z-10 mt-6 border-t border-line bg-paper py-3" data-keep-clear><button class="btn btn-primary max-sm:w-full" :disabled="busy || !modules.length"><span x-text="busy ? @js(__('forms.saving')) : @js(__('admin.save'))">{{ __('admin.save') }}</span></button></div>
        </form>
    @elseif($tab === 'assignments')
        <p class="mb-4 max-w-prose text-slate">{{ __('admin.course.assignments_body') }}</p>
        <ul class="max-w-3xl border-y border-line bg-white">@forelse(array_filter($modules, fn ($m) => $m['assignment']) as $i => $m)<li class="flex flex-wrap items-baseline gap-x-4 border-line px-4 py-3 not-last:border-b"><span class="w-24 text-sm text-slate">{{ __('admin.course.module', ['n' => num($i + 1)]) }}</span><strong class="grow">{{ \App\Prototype\Content::localize($m['assignment']) }}</strong></li>@empty<li class="px-4 py-8 text-center text-slate">{{ __('admin.none') }}</li>@endforelse</ul>
        <x-go :href="lroute('admin.edit', ['courses', $row['id'], 'tab' => 'curriculum'])" class="mt-3">{{ __('admin.course.curriculum') }}</x-go>
    @else
        {{-- Demo form: the rule itself is fixed in Learner::PASS for the prototype. --}}
        <x-form :button="__('admin.save')" :busy="__('forms.saving')" :done-title="__('admin.saved')" done-body=" " class="max-w-xl"><x-field name="min" type="number" :label="__('admin.course.min')" :value="\App\Prototype\Learner::PASS" /><label class="flex min-h-11 items-center gap-3"><input type="checkbox" name="need_all" checked class="size-5 shrink-0 accent-runway">{{ __('admin.course.need_all') }}</label><label class="flex min-h-11 items-center gap-3"><input type="checkbox" name="auto" checked class="size-5 shrink-0 accent-runway">{{ __('admin.course.auto') }}</label></x-form>
    @endif
</x-admin.layout>
