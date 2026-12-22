@php($missing = ($enrolment['lessons_left'] ? 1 : 0) + $enrolment['work']->where('status', '!=', 'approved')->count())
<x-student-layout :title="__('student.cert.progress_title')" current="student.learning">
    <p class="mt-3 flex flex-wrap items-center gap-3 text-lg"><x-code-tile :code="$enrolment['course']['code']" size="sm" />{{ $enrolment['course']['title'] }}</p>
    <p class="mt-6 rounded-md p-4 text-xl font-bold {{ $missing ? 'bg-warning-tint text-warning' : 'bg-success-tint text-success' }}">{{ $missing ? tcount('student.cert.missing', $missing) : __('student.cert.ready') }}</p>
    <x-requirements :enrolment="$enrolment" class="mt-8 max-w-2xl" />
    @if($enrolment['certificate'])<x-button :href="lroute('student.certificate', $enrolment['certificate'])" class="mt-6">{{ __('student.cert.view') }}</x-button>@endif
</x-student-layout>
