<x-student-layout :title="__('student.nav.subscriptions')" :lead="__('student.subs.note')">
    @if(request('state') === 'empty')<div class="mt-10 border-s-4 border-sign ps-6"><p class="text-xl font-bold">{{ __('student.subs.empty') }}</p><x-button :href="lroute('simulators')" class="mt-4">{{ __('student.sims.see') }}</x-button></div>
    @else<ul class="mt-6 grid gap-4">@foreach($subscriptions as $s)
        @php($k = $s['in'] < 0 ? 'ended' : ($s['in'] < 14 ? 'soon' : 'active'))
        <li class="flex flex-wrap items-center gap-x-6 gap-y-3 rounded-lg border border-line bg-white p-5"><div class="grow basis-56"><p class="text-lg font-bold">{{ $s['product']['title'] }}</p><p class="text-slate">{{ __('student.subs.until', ['date' => ldate(today()->addDays($s['in']))]) }}</p></div><x-status :tone="['ended' => 'neutral', 'soon' => 'warning', 'active' => 'success'][$k]">{{ __("student.subs.$k") }}</x-status>@if($k !== 'active')<x-button :variant="$k === 'soon' ? 'primary' : 'outline'" :href="lroute('cart', ['add' => $s['item']])">{{ __('student.subs.renew') }} <x-price :amount="$s['product']['price']" /></x-button>@endif</li>@endforeach</ul>@endif
</x-student-layout>
