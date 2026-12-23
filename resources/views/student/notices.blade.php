<x-student-layout :title="__('student.nav.notices')">
    @if($notices->isEmpty())
        <div class="mt-8 rounded-lg border border-line bg-white px-5 py-14 text-center"><x-icon name="bell" class="mx-auto size-9 text-slate" /><h2 class="mt-3 text-xl!">{{ __('student.note.none') }}</h2><p class="mt-1 text-slate">{{ __('student.note.none_body') }}</p></div>
    @else
        <div class="mt-8 grid max-w-4xl gap-5">@foreach($notices as $n)<x-student-notice :notice="$n" />@endforeach</div>
    @endif
</x-student-layout>
