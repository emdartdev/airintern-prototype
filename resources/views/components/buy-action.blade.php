{{-- The one main action of a course page, by role. --}}
@props(['course', 'compact' => false])
@php($role = $state->role())
@if($role === 'student')
    <x-button :href="lroute('student.learning')" {{ $attributes }}>{{ __('course.cta.continue') }}</x-button>
@elseif(in_array($role, ['completed', 'affiliate']))
    <x-button :href="lroute('student.certificates')" {{ $attributes }}>{{ __('course.cta.certificate') }}</x-button>
@elseif($role === 'admin')
    <x-button variant="outline" :href="lroute('admin.overview')" {{ $attributes }}>{{ __('course.cta.manage') }}</x-button>
@else
    <x-button :href="lroute('cart', ['add' => 'course:'.$course['slug']])" {{ $attributes }}>{{ __('ui.enroll') }}</x-button>
@endif
