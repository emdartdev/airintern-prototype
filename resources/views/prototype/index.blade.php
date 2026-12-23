@php($roles = ['guest' => 'Guest', 'student' => 'Student', 'completed' => 'Completed', 'affiliate' => 'Affiliate', 'admin' => 'Admin'])
<x-layout title="Every screen" bare>
    <main id="main" tabindex="-1" class="outline-none">
        <header class="on-ink"><div class="wrap pt-6 pb-10"><a href="{{ lroute('home') }}" class="inline-flex min-h-11 items-center"><x-logo reversed class="h-14" /></a>
            <h1 class="mt-8 text-h2!">Every screen and state</h1>
            <p class="lead mt-3 text-ink-muted">Each link switches to the right role by itself. Forms, cart and admin changes are kept in this browser session only.</p>
            <nav aria-label="Language of the links" class="mt-6 flex flex-wrap items-center gap-2"><span class="me-2">Open screens in</span>@foreach(config('academy.locales') as $code => $l)<a href="{{ route('prototype.index', $code === 'en' ? [] : ['lang' => $code]) }}" lang="{{ $l['html'] }}" @if($code === $lang) aria-current="true" @endif class="flex min-h-11 items-center rounded-md border border-ink-line px-4 aria-[current]:border-sign aria-[current]:font-bold aria-[current]:text-sign">{{ $l['label'] }}</a>@endforeach</nav>
            <p class="mt-4"><a class="go" href="{{ route('prototype.design') }}">Design system</a></p>
        </div></header>
        <div class="wrap pt-10 pb-28">
            @foreach($groups as $group => $rows)
                <section class="mb-14"><h2 class="text-h3!">{{ $group }}</h2><ul class="mt-4 border-b border-line">
                    @foreach($rows as $name => $row)
                        <li class="grid gap-x-8 border-t border-line py-2 lg:grid-cols-[19rem_1fr]"><a href="{{ $row['url'] }}" class="flex min-h-11 items-center justify-between gap-3 font-bold hover:text-runway hover:underline">{{ $name }}<span class="text-sm font-normal text-slate">{{ $roles[$row['role']] }}</span></a>
                            <span class="flex flex-wrap gap-x-6">@foreach($row['states'] as $state => $url)<a href="{{ $url }}" class="inline-flex min-h-11 min-w-11 items-center text-runway underline underline-offset-4 hover:text-runway-deep">{{ $state }}</a>@endforeach</span></li>
                    @endforeach
                </ul></section>
            @endforeach
        </div>
    </main>
</x-layout>
