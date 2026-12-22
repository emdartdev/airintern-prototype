@props(['current'])
@php($item = 'flex min-h-11 items-center gap-3 rounded-md px-3 text-sm leading-snug hover:bg-paper aria-[current]:bg-runway-tint aria-[current]:font-bold aria-[current]:text-runway-deep lg:min-h-9')
<nav aria-label="{{ __('admin.menu') }}" {{ $attributes }}>
    <a href="{{ lroute('admin.overview') }}" class="{{ $item }}" @if($current === 'overview') aria-current="page" @endif><x-icon name="layout-dashboard" class="size-4.5" />{{ __('admin.s.overview') }}</a>
    @foreach(\App\Prototype\AdminSections::GROUPS as $group => $sections)
        <p class="px-3 pt-4 pb-1 text-sm font-bold">{{ __("admin.g.$group") }}</p>
        @foreach($sections as $name)<a href="{{ lroute('admin.section', $name) }}" class="{{ $item }}" @if($current === $name) aria-current="page" @endif><x-icon :name="\App\Prototype\AdminSections::ICONS[$name]" class="size-4.5 text-slate" />{{ __("admin.s.$name") }}</a>@endforeach
    @endforeach
    <div class="mt-3 border-t border-line pt-3"><a href="{{ lroute('admin.settings') }}" class="{{ $item }}" @if($current === 'settings') aria-current="page" @endif><x-icon name="settings" class="size-4.5" />{{ __('admin.s.settings') }}</a></div>
</nav>
