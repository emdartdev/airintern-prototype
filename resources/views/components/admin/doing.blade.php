{{-- Quick actions of one row. --}}
@props(['section', 'row', 'class' => 'inline-flex min-h-11 items-center gap-2 rounded-sm px-2.5 text-sm font-bold text-runway hover:bg-runway-tint'])
@foreach($section['do'] as $name => [$icon, , $when, $ask])
    @if($when($row))
        @php($url = lroute('admin.action', [$section['name'], $row['id'], $name]))
        @if($ask)<x-admin.confirm :action="$url" :title="__('admin.do.'.$name)" :body="__('admin.do.'.$name.'_ask')" :ok="__('admin.do.'.$name)" :class="$class">{{ __("admin.do.$name") }}</x-admin.confirm>
        @else<form method="post" action="{{ $url }}" class="contents">@csrf<button class="{{ $class }}">{{ __("admin.do.$name") }}</button></form>@endif
    @endif
@endforeach
