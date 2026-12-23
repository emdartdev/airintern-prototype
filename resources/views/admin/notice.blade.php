@php
    $list = lroute('admin.section', 'notices');
    $o = fn ($g, $keys) => collect($keys)->mapWithKeys(fn ($k) => [$k => __("admin.o.$g.$k")])->all();
    $routes = collect(['all-access', 'courses.index', 'events.index', 'master-classes.index', 'simulators', 'ebooks.index', 'contact', 'consultation'])->mapWithKeys(fn ($r) => [$r => __("pages.$r")])->all();
    $blank = array_fill_keys(array_keys(config('academy.locales')), '');
    $t = fn ($key) => [...$blank, ...array_map('strval', old($key, $row[$key] ?? []))];
    $src = fn ($k) => empty($row[$k]) ? '' : asset($row[$k]);
    $start = ['format' => old('format', $row['format'] ?? 'text'), 'image' => $src('image'), 'image_bn' => $src('image_bn'), 'type' => old('type', $row['type'] ?? 'bar'), 'style' => old('style', $row['style'] ?? 'info'), 'closable' => $errors->any() ? (bool) old('closable') : ($row['closable'] ?? true), 'title' => $t('title'), 'text' => $t('text'), 'link' => $t('link'), 'route' => old('route', $row['route'] ?? '') ?? ''];
@endphp
<x-admin.layout :title="$row ? Str::limit(\App\Prototype\Content::localize(empty($row['title']['en']) ? $row['text'] : $row['title']), 48) : __('admin.new.notices')" current="notices" :back="$list">
    @if($row)<x-slot:actions><x-admin.badge :status="\App\Prototype\AdminSections::status('notices', $row)" /></x-slot:actions>
    @endif
    <div x-data="{ n: @js($start), lang: 'en', say(key) { return this.n[key][this.lang] || this.n[key].en }, get pic() { return (this.lang === 'bn' && this.n.image_bn) || this.n.image } }" class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_25rem]">
        <form method="post" enctype="multipart/form-data" action="{{ $row ? lroute('admin.update', ['notices', $row['id']]) : lroute('admin.store', 'notices') }}" novalidate x-data="{ busy: false }" @submit="busy = true" @pageshow.window="busy = false" class="grid min-w-0 content-start gap-7">
            @csrf @method($row ? 'PUT' : 'POST')
            @if($errors->any())<p role="alert" class="flex items-center gap-2 rounded-md bg-error-tint px-4 py-3 font-bold text-error"><x-icon name="triangle-alert" />{{ __('admin.errors') }}</p>@endif
            @foreach(['format' => ['text', 'image'], 'type' => ['bar', 'popup'], 'style' => ['info', 'offer', 'urgent']] as $key => $values)
                <fieldset><legend class="mb-1.5 text-sm font-bold">{{ __($key === 'format' ? 'admin.f.notice_format' : "admin.f.$key") }}</legend><div class="flex flex-wrap gap-2">@foreach($values as $v)<label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-md border border-field bg-white px-3 text-sm has-checked:border-runway has-checked:bg-runway-tint has-checked:font-bold has-focus-visible:outline-3 has-focus-visible:outline-runway"><input type="radio" name="{{ $key }}" value="{{ $v }}" x-model="n.{{ $key }}" class="size-4 accent-runway">{{ __("admin.o.$key.$v") }}</label>@endforeach</div>@if($key === 'type')<p x-show="n.type === 'popup'" x-cloak class="mt-2 text-sm text-slate">{{ __('admin.notice.popup_hint') }}</p>@endif</fieldset>
            @endforeach
            <section x-show="n.format === 'image'" x-cloak class="grid gap-5"><x-admin.input name="image" kind="image" model="n.image" :label="__('admin.f.notice_image')" :value="$row['image'] ?? null" required :hint="__('admin.h.notice_popup').' '.__('admin.h.notice_bar')" /><x-admin.input name="image_bn" kind="image" model="n.image_bn" :value="$row['image_bn'] ?? null" :hint="__('admin.h.image')" /></section>
            <section class="grid gap-5"><x-admin.languages />
                <x-admin.input name="title" kind="t4" model="n.title" :value="$row['title'] ?? null" required x-show="n.type === 'popup' && n.format === 'text'" />
                <div><p x-show="n.format === 'image'" x-cloak class="mb-2 text-sm"><strong>{{ __('admin.notice.text_for_image') }}</strong> <span class="text-slate">{{ __('admin.notice.alt_hint') }}</span></p><x-admin.input name="text" kind="t4long" model="n.text" :value="$row['text'] ?? null" required /></div>
                <div class="grid gap-5 sm:grid-cols-2"><x-admin.input name="route" kind="select" model="n.route" :options="$routes" :value="$row['route'] ?? null" :label="__('admin.f.route')" /><x-admin.input name="link" kind="t4" model="n.link" :value="$row['link'] ?? null" class="sm:col-span-1!" /></div>
            </section>
            <fieldset><legend class="text-lg font-bold">{{ __('admin.notice.when') }}</legend><p class="mb-3 text-sm text-slate">{{ __('admin.notice.when_hint') }}</p><div class="grid gap-5 sm:grid-cols-2"><x-admin.input name="starts_at" kind="datetime" :value="$row['starts_at'] ?? now('Asia/Dhaka')->startOfDay()" required /><x-admin.input name="ends_at" kind="datetime" :value="$row['ends_at'] ?? now('Asia/Dhaka')->addDays(7)->setTime(23, 59)" required /></div>
                <div class="mt-3 flex flex-wrap gap-x-8"><x-admin.input name="enabled" kind="toggle" :value="$row['enabled'] ?? true" /><x-admin.input name="closable" kind="toggle" model="n.closable" :value="$row['closable'] ?? true" /></div></fieldset>
            <div class="flex flex-wrap gap-3"><button class="btn btn-primary max-sm:grow" :disabled="busy"><span x-text="busy ? @js(__('forms.saving')) : @js($row ? __('admin.save') : __('admin.new.notices'))">{{ __('admin.save') }}</span></button><x-button variant="outline" :href="$list">{{ __('admin.cancel') }}</x-button></div>
        </form>
        <section class="min-w-0 max-xl:order-first max-xl:max-w-md xl:sticky xl:top-20 xl:self-start" aria-label="{{ __('admin.notice.preview') }}">
            <h2 class="text-lg!">{{ __('admin.notice.preview') }}</h2>
            <div class="mt-2 overflow-hidden rounded-md border border-field bg-paper" :dir="lang === 'ar' ? 'rtl' : 'ltr'" :lang="lang">
                <div x-show="n.type === 'bar' && n.format === 'image'" x-cloak class="grid h-16 place-items-center overflow-hidden bg-line text-sm text-slate"><img x-show="pic" :src="pic || null" alt="" class="h-16 w-full object-cover"><span x-show="!pic">{{ __('admin.img.none') }}</span></div>
                <div x-show="n.type === 'bar' && n.format === 'text'" :class="'notice-' + n.style" class="flex items-center gap-3 px-4 py-1"><p class="grow py-1.5 text-sm leading-snug"><span x-text="say('text') || @js(__('admin.notice.sample'))"></span> <span x-show="n.route && say('link')" x-text="say('link')" class="font-bold underline underline-offset-4"></span></p><span x-show="n.closable" class="grid size-11 shrink-0 place-items-center"><x-icon name="x" /></span></div>
                <div class="flex h-12 items-center justify-between bg-ink px-4"><x-logo reversed class="h-9" /><x-icon name="menu" class="text-white" /></div>
                <div class="grid min-h-72 content-center p-4" :class="n.type === 'popup' && 'bg-ink-deep/60'"><div x-show="n.type === 'bar'" class="grid gap-3" aria-hidden="true"><span class="h-7 w-4/5 rounded-sm bg-line"></span><span class="h-7 w-3/5 rounded-sm bg-line"></span><span class="h-3 w-full rounded-sm bg-line"></span><span class="mt-2 h-10 w-32 rounded-sm bg-line"></span></div>
                    <div x-show="n.type === 'popup' && n.format === 'image'" x-cloak class="overflow-hidden rounded-lg bg-white shadow-float"><img x-show="pic" :src="pic || null" alt="" class="w-full"><p x-show="!pic" class="grid aspect-square place-items-center text-sm text-slate">{{ __('admin.img.none') }}</p><div class="flex gap-2 p-3"><span x-show="n.route && say('link')" x-text="say('link')" class="btn btn-primary grow text-sm"></span><span class="btn btn-outline grow text-sm">{{ __('ui.close') }}</span></div></div>
                    <div x-show="n.type === 'popup' && n.format === 'text'" x-cloak class="rounded-lg bg-white p-5 shadow-float"><x-icon name="triangle-alert" class="size-8" x-bind:class="n.style === 'urgent' ? 'text-error' : 'text-runway'" /><p class="mt-3 text-xl leading-tight font-bold" x-text="say('title') || @js(__('admin.f.title'))"></p><p class="mt-2 text-sm text-slate" x-text="say('text') || @js(__('admin.notice.sample'))"></p><div class="mt-4 flex flex-wrap gap-2"><span class="btn btn-primary text-sm">{{ __('ui.close') }}</span><span x-show="n.route && say('link')" x-text="say('link')" class="btn btn-outline text-sm hover:bg-white hover:text-ink"></span></div></div></div>
            </div>
        </section>
    </div>
</x-admin.layout>
