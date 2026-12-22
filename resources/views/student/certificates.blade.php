<x-student-layout :title="__('student.nav.certificates')">
    @if($certificates->isEmpty())<div class="mt-8 border-s-4 border-sign ps-6"><h2 class="text-2xl!">{{ __('student.cert.empty') }}</h2><p class="mt-1 text-slate">{{ __('student.cert.empty_body') }}</p></div>
    @else<div class="mt-8 grid gap-10">@foreach($certificates as $c)<div><x-certificate :name="$c['name']" :course="$c['course']" :code="$c['code']" :completed="ldate($c['completed'])" :issued="ldate($c['issued'])" /><div class="mt-4 flex flex-wrap gap-3"><x-button :href="lroute('student.certificate', $c['code'])">{{ __('student.cert.view') }}</x-button><x-copy :text="$c['code']" :label="__('student.cert.copy_code')" /></div></div>@endforeach</div>@endif
    @foreach($open as $e)<section class="mt-12"><h2 class="text-xl!">{{ $e['course']['title'] }}: {{ __('student.learn.requirements') }}</h2><x-requirements :enrolment="$e" class="mt-6 max-w-2xl" /></section>@break @endforeach
</x-student-layout>
