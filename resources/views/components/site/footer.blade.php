@php($c = config('academy.contact'))
<footer class="border-t border-ink-line on-ink no-print">
    <div class="wrap grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr] lg:gap-8">
        <div>
            <x-logo reversed class="h-11" />
            <p class="mt-5 max-w-sm text-ink-muted">{{ __('ui.footer.intro') }}</p>
            <h2 class="mt-7 text-lg!">{{ __('ui.footer.contact') }}</h2>
            <ul class="mt-2 grid gap-2 text-ink-muted">
                @foreach(['phone' => 'phone', 'mail' => 'email', 'map-pin' => 'address'] as $icon => $key)<li class="flex items-center gap-3"><x-icon :name="$icon" /><bdi>{{ $c[$key] }}</bdi></li>@endforeach
            </ul>
            <ul class="-ms-3 mt-4 flex" aria-label="{{ __('ui.footer.follow') }}">
                @foreach(['facebook' => 'Facebook', 'youtube' => 'YouTube', 'instagram' => 'Instagram'] as $key => $name)<li><a href="{{ $c[$key] }}" target="_blank" rel="noopener" class="grid size-11 place-items-center hover:text-sign" aria-label="{{ $name }} {{ __('ui.new_tab') }}"><x-icon set="brands" :name="$key" /></a></li>@endforeach
            </ul>
        </div>
        @foreach(\App\Prototype\Navigation::footer() as $title => $links)
            <nav aria-label="{{ $title }}">
                <h2 class="text-lg!">{{ $title }}</h2>
                <ul class="mt-2">@foreach($links as $link)<li><a href="{{ $link['url'] }}" class="inline-flex min-h-11 items-center text-ink-muted hover:text-white hover:underline">{{ $link['label'] }}</a></li>@endforeach</ul>
            </nav>
        @endforeach
    </div>
    <div class="border-t border-ink-line">
        <div class="wrap grid gap-4 pt-6 pb-24 text-sm text-ink-muted">
            <div class="flex flex-wrap justify-between gap-x-10">
                <div class="flex flex-wrap gap-x-6">@foreach(\App\Prototype\Navigation::policies() as $link)<a href="{{ $link['url'] }}" class="inline-flex min-h-11 items-center underline underline-offset-4 hover:text-white">{{ $link['label'] }}</a>@endforeach</div>
                <div class="flex flex-wrap gap-x-6"><x-site.languages class="inline-flex min-h-11 items-center hover:text-white aria-[current]:font-bold aria-[current]:text-white" /></div>
            </div>
            <p class="max-w-3xl">{{ __('ui.footer.trademark') }}</p>
            <p>{{ __('ui.footer.copyright', ['year' => date('Y')]) }}</p>
        </div>
    </div>
</footer>
