{{-- Pick one length of access, then add it to the cart. plans: key => price --}}
@props(['plans', 'type', 'labels', 'notes' => null, 'button', 'default' => null])
@php($default ??= array_key_first($plans))
<form action="{{ lroute('cart') }}" {{ $attributes->class('grid gap-3') }}>
    @foreach($plans as $key => $price)
        <label class="flex cursor-pointer items-center gap-4 rounded-md border border-field bg-white px-5 py-4 text-ink has-checked:border-runway has-checked:bg-runway-tint has-checked:ring-2 has-checked:ring-runway has-focus-visible:outline-3 has-focus-visible:outline-offset-4 has-focus-visible:outline-runway">
            <input type="radio" name="add" value="{{ $type }}:{{ $key }}" class="size-5 accent-runway" @checked($key === $default)>
            <span class="grow"><span class="block text-xl font-bold leading-snug">{{ $labels[$key] }}</span>@isset($notes[$key])<span class="text-sm text-slate">{{ $notes[$key] }}</span>@endisset</span>
            <x-price :amount="$price" class="text-2xl" />
        </label>
    @endforeach
    <button class="btn btn-primary mt-2">{{ $button }}</button>
</form>
