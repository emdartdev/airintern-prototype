<x-student-layout :title="$session['title']" current="student.live">
    <x-protected-video :url="$session['recording_url']" :title="$session['title']" :thumb="$session['thumb']" class="mt-6 rounded-lg" />
    <p class="mt-3 flex items-start gap-2 text-sm text-slate"><x-icon name="shield-check" class="size-5 shrink-0" />{{ __('student.player.protected') }}</p>
    <x-go :href="lroute('student.live')" class="mt-4">{{ __('student.nav.live') }}</x-go>
    <x-guard :item="(['class' => 'mc'][$session['type']] ?? $session['type']).':'.$session['slug']" />
</x-student-layout>
