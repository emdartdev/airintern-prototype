<x-layout :title="__('pages.resources.index')" :description="__('catalog.resources.lead')">
    <div class="wrap pb-section pt-10 lg:pt-16" x-data="{ kind: '' }">
        <h1 class="text-h2! lg:text-6xl!">{{ __('pages.resources.index') }}</h1><p class="lead mt-3 text-slate">{{ __('catalog.resources.lead') }}</p>
        <div role="group" aria-label="{{ __('catalog.resources.type') }}" class="mt-8 flex flex-wrap gap-2">
            @foreach(['' => __('catalog.filter.all')] + __('catalog.resources.kind') as $key => $label)<button type="button" @click="kind = '{{ $key }}'" :aria-pressed="kind === '{{ $key }}'" aria-pressed="{{ $key === '' ? 'true' : 'false' }}" class="min-h-11 rounded-md border border-field bg-white px-4 aria-pressed:border-runway aria-pressed:bg-runway aria-pressed:font-bold aria-pressed:text-white">{{ $label }}</button>@endforeach
        </div>
        <ul class="mt-6 rounded-lg border border-line bg-white">
            @foreach($resources as $r)
                <li x-show="!kind || kind === '{{ $r['kind'] }}'" x-data="{ done: false }" class="grid grid-cols-[auto_1fr] items-center gap-x-5 gap-y-3 border-b border-line p-5 last:border-b-0 sm:grid-cols-[auto_1fr_auto]">
                    <x-thumb :thumb="[...$r['thumb'], 'code' => $r['file']]" class="w-28 rounded-sm sm:w-44" />
                    <div><h2 class="text-lg!">{{ $r['title'] }}</h2><p class="text-slate">{{ $r['summary'] }}</p>@if($r['demo'])<x-demo :item="$r" class="mt-3 max-w-xs overflow-hidden rounded-md" />@endif<p role="status" x-show="done" x-cloak class="mt-1 text-sm font-bold text-success">{{ __('catalog.resources.done') }}</p></div>
                    @if($r['price'])<x-button variant="outline" :href="lroute('cart', ['add' => 'resource:'.$r['slug']])" class="col-start-2 justify-self-start sm:col-start-3">{{ __('catalog.buy') }} <x-price :amount="$r['price']" /></x-button>
                    @else<button type="button" @click="done = true" class="btn btn-outline col-start-2 justify-self-start sm:col-start-3"><x-icon name="download" />{{ __('catalog.resources.download') }} ({{ __('catalog.free') }})</button>@endif
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>
