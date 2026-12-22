@php($product = $content->product($row['item']))
<x-admin.layout :title="$row['id']" current="orders" :back="lroute('admin.section', 'orders')">
    <x-slot:actions><x-admin.badge :status="$row['status']" /></x-slot:actions>
    <div class="grid max-w-3xl gap-6 rounded-md border border-line bg-white p-5 sm:p-7">
        <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-3">@foreach(['student' => \App\Prototype\Content::localize($row['name']), 'date' => ldate(today()->subDays($row['days'])), 'method' => $row['method']] as $k => $v)<div><dt class="text-sm text-slate">{{ $k === 'method' ? __('shop.checkout.pay') : __("admin.f.$k") }}</dt><dd class="font-bold">{{ $v }}</dd></div>@endforeach</dl>
        <div class="flex items-baseline justify-between gap-4 border-y border-line py-4"><span>{{ $product['title'] ?? $row['item'] }}</span><strong class="text-xl"><x-price :amount="$product['price'] ?? 0" /></strong></div>
        <div class="-ms-2.5 flex flex-wrap gap-2 empty:hidden"><x-admin.doing :section="$section" :row="$row" class="btn btn-outline ms-2.5" /></div>
    </div>
</x-admin.layout>
