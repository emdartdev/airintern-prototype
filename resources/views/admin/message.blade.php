@php($t = fn ($v) => \App\Prototype\Content::localize($v))
<x-admin.layout :title="$t($row['name'])" current="messages" :back="lroute('admin.section', 'messages')">
    <x-slot:actions><x-admin.badge :status="$row['status']" /></x-slot:actions>
    <article class="max-w-3xl rounded-md border border-line bg-white p-5 sm:p-7">
        <p class="text-sm text-slate">{{ __('admin.o.type.'.$row['type']) }} / {{ tcount('admin.day_ago', $row['days']) }}</p>
        <p class="mt-4 max-w-prose text-lg">{{ $t($row['message']) }}</p>
        <dl class="mt-6 grid gap-4 border-t border-line pt-5 sm:grid-cols-2"><div><dt class="text-sm text-slate">{{ __('admin.f.email') }}</dt><dd><a class="go" href="mailto:{{ $row['email'] }}"><bdi>{{ $row['email'] }}</bdi></a></dd></div><div><dt class="text-sm text-slate">{{ __('admin.f.phone') }}</dt><dd><a class="go" href="tel:{{ $row['phone'] }}"><bdi>{{ $row['phone'] }}</bdi></a></dd></div></dl>
        <div class="mt-5 flex flex-wrap gap-3"><x-admin.doing :section="$section" :row="$row" class="btn btn-primary" /><x-admin.confirm method="DELETE" :action="lroute('admin.delete', ['messages', $row['id']])" :title="__('admin.delete_ask', ['name' => $t($row['name'])])" :body="__('admin.delete_body')" :ok="__('admin.delete')" class="btn text-error hover:bg-error-tint">{{ __('admin.delete') }}</x-admin.confirm></div>
    </article>
</x-admin.layout>
