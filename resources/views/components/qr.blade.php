{{-- A real QR code, drawn as SVG on the server. --}}
@props(['text'])
@php
    $matrix = \BaconQrCode\Encoder\Encoder::encode($text, \BaconQrCode\Common\ErrorCorrectionLevel::M())->getMatrix();
    $size = $matrix->getWidth();
    $path = '';
    for ($y = 0; $y < $size; $y++) for ($x = 0; $x < $size; $x++) if ($matrix->get($x, $y) === 1) $path .= "M$x {$y}h1v1h-1z";
@endphp
<svg viewBox="-2 -2 {{ $size + 4 }} {{ $size + 4 }}" shape-rendering="crispEdges" role="img" aria-label="QR" {{ $attributes->class('bg-white') }}><path fill="#0E1B2C" d="{{ $path }}"/></svg>
