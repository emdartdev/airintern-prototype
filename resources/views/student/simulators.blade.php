<x-student-layout :title="__('student.nav.simulators')">
    <div class="mt-8 grid gap-4">@foreach($systems as $key => $sys)
        @php($m = $mine[$key] ?? null)
        <section class="grid gap-5 rounded-lg p-6 sm:grid-cols-[1fr_auto] sm:items-center {{ $m ? 'on-ink' : 'border border-line bg-white' }}">
            <div><h2 class="flex items-center gap-4 text-2xl!"><span class="code text-base {{ $m ? 'text-sign' : '' }}">{{ $sys['code'] }}</span>{{ $sys['name'] }}</h2>
                @if($m)<p class="mt-2 flex flex-wrap gap-x-4"><span>{{ __('catalog.sims.plan.'.$m['plan']) }}</span><span>{{ __('student.subs.until', ['date' => ldate(today()->addDays($m['in']))]) }}</span></p><p class="mt-4 text-ink-muted">{{ __('student.sims.sessions', ['left' => num($m['left']), 'total' => num($m['total'])]) }}</p><x-progress :value="(int) ($m['left'] / $m['total'] * 100)" :label="$sys['name']" class="mt-2 max-w-sm bg-ink-line! [&>span]:bg-sign!" />
                @else<p class="mt-1 text-slate">{{ __('student.sims.none') }}</p>@endif</div>
            @if($m && config("academy.simulators.$key.live"))<x-button :href="config('academy.simulators.'.$key.'.url')">{{ __('catalog.sims.open', ['name' => $sys['name']]) }}<x-icon name="external-link" /></x-button>
            @elseif($m)<p class="inline-flex min-h-12 items-center gap-3 rounded-md border-2 border-dashed border-ink-line px-5 font-bold"><x-icon name="clock" />{{ __('home.simulators.soon') }}</p>
            @else<x-button variant="outline" :href="lroute('simulators', ['system' => $key]).'#plans'">{{ __('student.sims.see') }}</x-button>@endif
        </section>@endforeach</div>
</x-student-layout>
