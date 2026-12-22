@props(['cart'])
<dl class="grid gap-2">
    <div class="flex justify-between gap-4"><dt>{{ __('shop.cart.subtotal') }}</dt><dd><x-price :amount="$cart->subtotal()" class="font-normal!" /></dd></div>
    @if($cart->discount())<div class="flex justify-between gap-4 text-success"><dt>{{ __('shop.cart.discount') }} (<bdi class="code text-sm">{{ $cart->coupon() }}</bdi>)</dt><dd><bdi dir="ltr" class="font-bold">−৳{{ num($cart->discount()) }}</bdi></dd></div>@endif
    <div class="flex items-baseline justify-between gap-4 border-t-2 border-ink pt-3"><dt class="font-bold">{{ __('shop.cart.total') }}</dt><dd><x-price :amount="$cart->total()" class="text-3xl" /></dd></div>
</dl>
