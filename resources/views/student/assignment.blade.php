@php($s = $assignment['status'])
<x-student-layout :title="$assignment['title']" current="student.assignments">
    <p class="mt-3 flex flex-wrap items-center gap-3"><x-code-tile :code="$assignment['course']['code']" size="sm" />{{ $assignment['course']['title'] }}<x-work-status :status="$s" />@if(in_array($s, ['todo', 'changes']) && $assignment['due'] !== null)<strong>{{ tcount('student.dash.due', $assignment['due']) }}</strong>@endif</p>
    <p class="mt-4 max-w-prose text-lg">{{ __("student.work.say.$s") }}</p>
    @if(in_array($s, ['changes', 'approved']))
        <section class="mt-6 rounded-lg p-5 sm:p-6 {{ $s === 'changes' ? 'bg-warning-tint' : 'bg-success-tint' }}"><h2 class="text-lg!">{{ __('student.work.feedback') }}</h2><p class="mt-2 max-w-prose">{{ $assignment['feedback'] ?: __("student.work.sample_$s") }}</p></section>
    @endif
    <div class="mt-10 grid gap-12 xl:grid-cols-2">
        <section><h2 class="text-xl!">{{ __('student.work.instructions') }}</h2><ol class="mt-4 grid list-decimal gap-3 ps-6">@foreach(__('student.work.step') as $step)<li>{{ $step }}</li>@endforeach</ol><x-go :href="lroute('student.player', $assignment['course']['slug'])" class="mt-4">{{ __('student.work.to_course') }}</x-go></section>
        <section>
            @if($s !== 'todo')<h2 class="text-xl!">{{ __('student.work.your_file') }}</h2><p class="mt-4 mb-8 flex items-center gap-4 rounded-md border border-line bg-white p-4"><x-icon name="file-text" class="size-7 text-runway" /><bdi class="grow font-bold">assignment.pdf</bdi><span class="text-sm text-slate">2.1 MB</span></p>@endif
            @if(in_array($s, ['todo', 'changes']))
                <h2 class="text-xl!">{{ $s === 'todo' ? __('student.work.upload') : __('student.work.again') }}</h2>
                <form method="post" action="{{ lroute('student.assignment.submit', $assignment['id']) }}" x-data="upload(@js(['none' => __('student.work.err_none'), 'type' => __('student.work.err_type'), 'size' => __('student.work.err_size')]))" @submit.prevent="send" class="mt-4" novalidate>@csrf
                    {{-- The file input has no name, so the browser never sends the file. --}}
                    <label @dragover.prevent="over = true" @dragleave="over = false" @drop.prevent="over = false; take($event.dataTransfer.files[0])" :class="over && 'border-runway bg-runway-tint'" class="grid cursor-pointer justify-items-center gap-1 rounded-lg border-2 border-dashed border-field bg-white p-7 text-center has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-runway">
                        <x-icon name="upload" class="size-8 text-runway" /><span class="font-bold break-all" x-text="file ? file.name : @js(__('student.work.pick'))">{{ __('student.work.pick') }}</span><span class="text-sm text-slate" x-text="file ? (file.size / 1048576).toFixed(1) + ' MB' : @js(__('student.work.rules'))">{{ __('student.work.rules') }}</span>
                        <input type="file" class="sr-only" accept=".pdf,.docx,.jpg,.jpeg,.png" aria-describedby="file-error" @change="take($event.target.files[0])">
                    </label>
                    <p id="file-error" role="alert" class="mt-2 flex items-start gap-2 text-sm font-bold text-error" x-show="error" x-cloak><x-icon name="triangle-alert" class="mt-0.5 size-4" /><span x-text="error"></span></p>
                    <div x-show="busy" x-cloak class="mt-4"><p role="status" class="text-sm">{{ __('student.work.uploading') }}</p><div class="mt-1 h-2.5 overflow-hidden rounded-full bg-line"><span class="block h-full bg-runway" :style="`width:${done}%`"></span></div></div>
                    <button class="btn btn-primary mt-4 w-full sm:w-auto" :disabled="busy">{{ __('student.work.submit') }}</button><p class="mt-3 text-sm text-slate">{{ __('student.work.note') }}</p>
                </form>
            @endif
        </section>
    </div>
</x-student-layout>
