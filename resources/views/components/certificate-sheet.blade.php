{{-- The full certificate. On screen it scales with its box; on paper it fills A4 landscape. Sizes are in cqw. --}}
@props(['certificate'])
@php($c = $certificate)
<div {{ $attributes->class('cert-box') }}><article class="cert">
    <div class="cert-main">
        <header><x-logo class="cert-logo" /><p>{{ __('home.certificate.title') }}</p></header>
        <div>
            <p class="cert-small">{{ __('student.cert.presented') }}</p><h2 class="cert-name">{{ $c['name'] }}</h2>
            <p class="cert-small">{{ __('student.cert.has') }}</p><p class="cert-course">{{ $c['course']['title'] }}</p>
        </div>
        <footer>@foreach(['student.cert.director', 'student.cert.instructor'] as $who)<p class="cert-sign">{{ __($who) }}</p>@endforeach</footer>
    </div>
    <div class="cert-stub">
        <p class="code cert-code3">{{ $c['course']['code'] }}</p>
        <dl><div><dt>{{ __('home.certificate.completed') }}</dt><dd>{{ ldate($c['completed']) }}</dd></div><div><dt>{{ __('home.certificate.issued') }}</dt><dd>{{ ldate($c['issued']) }}</dd></div><div><dt>{{ __('home.certificate.code') }}</dt><dd class="code">{{ $c['code'] }}</dd></div></dl>
        <div><x-qr :text="route('verify', $c['code'])" class="cert-qr" /><p class="cert-check">{{ __('student.cert.check') }}<br><bdi dir="ltr">{{ preg_replace('#^https?://#', '', route('verify')) }}</bdi></p></div>
    </div>
</article></div>
