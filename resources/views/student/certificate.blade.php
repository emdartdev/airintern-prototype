@php($link = route('verify', $certificate['code']))
<x-student-layout :title="__('student.cert.view')" current="student.certificates">
    <div class="no-print mt-5 flex flex-wrap gap-3"><button type="button" onclick="print()" class="btn btn-primary"><x-icon name="download" />{{ __('student.cert.download') }}</button><x-copy :text="$certificate['code']" :label="__('student.cert.copy_code')" /><x-copy :text="$link" :label="__('student.cert.copy_link')" /><button type="button" class="btn btn-outline" x-data x-show="navigator.share" x-cloak @click="navigator.share({ title: 'Air Intern Academy', url: @js($link) }).catch(() => {})"><x-icon name="share-2" />{{ __('student.cert.share') }}</button></div>
    <p class="no-print mt-3 text-sm text-slate">{{ __('student.cert.download_hint') }}</p>
    <x-certificate-sheet :certificate="$certificate" class="mt-6" />
</x-student-layout>
