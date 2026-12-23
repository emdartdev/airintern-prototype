{{--
    PROTOTYPE ONLY. To remove: delete this folder and the <x-prototype.bar /> line
    in layout.blade.php. Tool text stays in English on purpose.
--}}
@php($labels = [
    'role' => ['Role', ['guest' => 'Guest', 'student' => 'Student in progress', 'completed' => 'Completed a course', 'affiliate' => 'Active affiliate', 'admin' => 'Admin']],
    'campaign' => ['Campaign', ['on' => 'On', 'off' => 'Off']],
    'notices' => ['Notices', ['image' => 'On, image popup', 'popup' => 'On, text popup', 'bar' => 'Bar only', 'off' => 'Off']],
])
<details lang="en" dir="ltr" class="float no-print left-4 rtl:left-auto rtl:right-4 max-w-[calc(100vw-2rem)] rounded-md border-2 border-dashed border-ink bg-white text-ink shadow-float open:z-50">
    <summary class="flex min-h-11 items-center gap-2 px-3 text-sm font-bold"><x-icon name="sliders-horizontal" class="size-4" />Prototype</summary>
    <form method="post" action="{{ route('prototype.state') }}" class="grid w-80 max-w-full gap-4 border-t border-line p-4">
        @csrf
        @foreach($labels as $key => [$label, $options])
            <fieldset>
                <legend class="mb-1.5 text-sm font-bold">{{ $label }}</legend>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($options as $value => $text)
                        <button name="{{ $key }}" value="{{ $value }}" @if($state->get($key) === $value) aria-pressed="true" @else aria-pressed="false" @endif class="min-h-11 rounded-sm border border-field px-3 text-sm aria-pressed:border-runway aria-pressed:bg-runway aria-pressed:font-bold aria-pressed:text-white">{{ $text }}</button>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <a href="{{ route('prototype.index') }}" class="go text-sm">Every screen and state</a>
    </form>
</details>
