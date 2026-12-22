{{-- The one main action of a course page, by role and by what the student already has. --}}
@props(['course'])
@php($mine = in_array($state->role(), ['guest', 'admin'], true) ? null : app(\App\Prototype\Learner::class)->enrolment($course['slug']))
@if($mine && $mine['certificate'])
    <x-button :href="lroute('student.certificate', $mine['certificate'])" {{ $attributes }}>{{ __('course.cta.certificate') }}</x-button>
@elseif($mine)
    <x-button :href="lroute('student.player', $course['slug'])" {{ $attributes }}>{{ __('course.cta.continue') }}</x-button>
@elseif($state->role() === 'admin')
    <x-button variant="outline" :href="lroute('admin.edit', ['courses', $course['slug']])" {{ $attributes }}>{{ __('course.cta.manage') }}</x-button>
@else
    <x-button :href="lroute('cart', ['add' => 'course:'.$course['slug']])" {{ $attributes }}>{{ __('ui.enroll') }}</x-button>
@endif
