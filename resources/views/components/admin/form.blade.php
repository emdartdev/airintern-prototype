{{-- Admin form that really posts. Shows server errors, language tabs and a loading state. --}}
@props(['action', 'method' => 'POST', 'button' => null, 'languages' => true, 'cancel' => null])
<form method="post" enctype="multipart/form-data" action="{{ $action }}" novalidate x-data="{ lang: 'en', busy: false }" @submit="busy = true" @pageshow.window="busy = false" {{ $attributes->class('max-w-3xl') }}>
    @csrf @method($method)
    @if($errors->any())<p role="alert" class="mb-5 flex items-center gap-2 rounded-md bg-error-tint px-4 py-3 font-bold text-error"><x-icon name="triangle-alert" />{{ __('admin.errors') }}</p>@endif
    @if($languages)<x-admin.languages class="mb-5" />@endif
    <div class="grid gap-5 sm:grid-cols-2">{{ $slot }}</div>
    <div class="mt-7 flex flex-wrap gap-3"><button class="btn btn-primary max-sm:grow" :disabled="busy"><span x-text="busy ? @js(__('forms.saving')) : @js($button ?? __('admin.save'))">{{ $button ?? __('admin.save') }}</span></button>@if($cancel)<x-button variant="outline" :href="$cancel">{{ __('admin.cancel') }}</x-button>@endif</div>
</form>
