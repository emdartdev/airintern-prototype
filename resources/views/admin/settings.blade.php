<x-admin.layout :title="__('admin.s.settings')" current="settings">
    <x-admin.form :action="lroute('admin.settings.save')" :languages="false">
        <h2 class="text-lg! sm:col-span-2">{{ __('admin.set.contact') }}</h2>
        <x-admin.input name="contact[phone]" :label="__('admin.f.phone')" :value="$contact['phone']" required /><x-admin.input name="contact[email]" :label="__('admin.f.email')" :value="$contact['email']" required />
        <x-admin.input name="contact[address]" :label="__('admin.set.address')" :value="$contact['address']" required class="sm:col-span-2" />
        <x-admin.input name="contact[whatsapp]" kind="url" :label="__('admin.set.whatsapp')" :value="$contact['whatsapp']" required /><x-admin.input name="contact[messenger]" kind="url" :label="__('admin.set.messenger')" :value="$contact['messenger']" required />
        <fieldset class="mt-4 border-t border-line pt-6 sm:col-span-2"><legend class="float-start mb-1 w-full text-lg font-bold">{{ __('admin.set.languages') }}</legend><p class="clear-both text-sm text-slate">{{ __('admin.set.english') }}</p><div class="mt-2 flex flex-wrap gap-x-8">@foreach(config('academy.locales') as $code => $l)<label class="flex min-h-11 items-center gap-3"><input type="checkbox" name="languages[]" value="{{ $code }}" class="size-5 accent-runway" @checked(! in_array($code, $hidden, true)) @disabled($code === 'en')><span lang="{{ $l['html'] }}">{{ $l['label'] }}</span></label>@endforeach</div></fieldset>
        <div class="mt-4 border-t border-line pt-6 sm:col-span-2"><h2 class="text-lg!">{{ __('admin.set.simulators') }}</h2><p class="mt-1 text-sm text-slate">{{ __('admin.set.live_hint') }}</p></div>
        @foreach($simulators as $key => $sim)<x-admin.input :name="'simulators['.$key.'][url]'" kind="url" :label="ucfirst($key)" :value="$sim['url']" required /><x-admin.input :name="'simulators['.$key.'][live]'" kind="toggle" :label="__('admin.set.live')" :value="$sim['live']" class="self-center pt-5 sm:col-span-1!" />@endforeach
    </x-admin.form>
</x-admin.layout>
