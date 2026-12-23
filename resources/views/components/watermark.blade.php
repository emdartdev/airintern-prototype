{{-- The buyer's name, email and number. They jump to new places on the video. Put it inside a relative box. --}}
@php($buyer = app(\App\Prototype\Learner::class)->buyer())
<div x-data="watermark({{ config('academy.protect.seconds') }})" class="watermark" aria-hidden="true">
    @foreach([$buyer['name'], $buyer['email'], $buyer['phone']] as $i => $text)<span x-ref="m{{ $i }}" class="mark" :style="place[{{ $i }}]"><bdi>{{ $text }}</bdi></span>@endforeach
</div>
