{{-- Button that opens the shared confirmation box. --}}
@props(['action', 'title', 'body' => '', 'ok', 'method' => 'POST'])
<button type="button" data-confirm="{{ json_encode(compact('action', 'title', 'body', 'ok', 'method'), JSON_UNESCAPED_UNICODE) }}" {{ $attributes }}>{{ $slot }}</button>
