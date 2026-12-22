@php
    $name = $section['name'];
    $label = fn ($key) => __('admin.f.'.(['id' => $name === 'orders' ? 'number' : 'code', 'days' => 'date'][$key] ?? $key));
    $filterText = fn ($v) => $section['filter_labels'] ? __($section['filter_labels'].".$v") : match ($section['filter']) { 'status' => __("admin.o.status.$v"), 'type' => __("admin.o.type.$v"), 'group' => \App\Prototype\AdminSections::get('faq')['fields']['group'][1][$v], default => $v };
    $main = array_key_first(array_filter($section['columns'], fn ($k) => $k === 'text')) ?? array_key_first($section['columns']);
    $opens = $section['edit'] && ($section['fields'] || in_array($name, ['notices', 'reviews', 'orders', 'messages'], true));
    $canEdit = $section['fields'] || $name === 'notices';
@endphp
<x-admin.layout :title="__('admin.s.'.$name)" :current="$name">
    @if($section['create'])<x-slot:actions><x-button :href="lroute('admin.create', $name)"><x-icon name="plus" />{{ __("admin.new.$name") }}</x-button></x-slot:actions>
    @endif
    @if($all)
        <div class="mb-4 flex flex-wrap items-center gap-x-6 gap-y-3">
            <form role="search" class="flex w-full gap-2 sm:w-80">
                @if(request('show'))<input type="hidden" name="show" value="{{ request('show') }}">@endif
                <label for="q" class="sr-only">{{ __('admin.search') }}</label><input id="q" type="search" name="q" value="{{ $q }}" placeholder="{{ __('admin.search') }}" class="field min-h-11!"><button class="grid size-11 shrink-0 place-items-center rounded-md border border-field bg-white" aria-label="{{ __('admin.search') }}"><x-icon name="search" /></button>
            </form>
            @if($values->count() > 1)
                <nav aria-label="{{ __('admin.filter') }}" class="flex max-w-full gap-1 overflow-x-auto">@foreach([null, ...$values] as $v)<a href="{{ lroute('admin.section', [$name, ...array_filter(['show' => $v, 'q' => $q])]) }}" @if(request('show') == $v) aria-current="true" @endif class="flex min-h-11 min-w-11 shrink-0 items-center justify-center rounded-md px-3 text-sm whitespace-nowrap hover:bg-line aria-[current]:bg-ink aria-[current]:font-bold aria-[current]:text-white">{{ $v === null ? __('admin.all') : $filterText($v) }}</a>@endforeach</nav>
            @endif
        </div>
    @endif
    @if($rows->isEmpty())
        <div class="rounded-lg border border-line bg-white px-5 py-14 text-center"><x-icon :name="$all ? 'search' : \App\Prototype\AdminSections::ICONS[$name]" class="mx-auto size-9 text-slate" /><h2 class="mt-3 text-xl!">{{ $all ? __('admin.not_found') : __('admin.none') }}</h2>@if($all)<a href="{{ lroute('admin.section', $name) }}" class="go mt-1">{{ __('admin.clear') }}</a>@else<p class="mt-1 text-slate">{{ $section['create'] ? __('admin.none_body') : __('admin.none_wait') }}</p>@endif</div>
    @else
        <p class="mb-2 text-sm text-slate" role="status">{{ tcount('admin.count', $rows->count()) }}</p>
        {{-- A table on wide screens. On phones each row becomes a block; the roles keep it a table for screen readers. --}}
        <table role="table" class="w-full border-y border-line bg-white text-sm max-xl:block xl:border-x">
            <thead role="rowgroup" class="max-xl:sr-only"><tr role="row" class="border-b border-line text-start">@foreach($section['columns'] as $key => $kind)<th role="columnheader" scope="col" @class(['px-3 py-2.5 text-start font-bold text-slate', 'text-end' => $kind === 'price'])>{{ $label($key) }}</th>@endforeach<th role="columnheader" scope="col" class="px-3"><span class="sr-only">{{ __('admin.actions') }}</span></th></tr></thead>
            <tbody role="rowgroup" class="max-xl:block">
                @foreach($rows as $row)
                    @php($title = \App\Prototype\Content::localize($row[$main]))
                    <tr role="row" class="border-line max-xl:flex max-xl:flex-wrap max-xl:items-center max-xl:gap-x-4 max-xl:gap-y-1 max-xl:px-3 max-xl:py-3 [&:not(:last-child)]:border-b xl:hover:bg-paper">
                        @foreach($section['columns'] as $key => $kind)
                            <td role="cell" @class(['align-middle xl:px-3 xl:py-1.5', 'max-xl:order-first max-xl:w-full text-base font-bold xl:min-w-40' => $key === $main, 'xl:text-end' => $kind === 'price'])>
                                @if($key !== $main && ! in_array($kind, ['status', 'code', 'price', 'course', 'product', 'text'], true) && ! str_starts_with($kind, 'option'))<span class="text-slate xl:hidden">{{ $label($key) }}: </span>@endif
                                @if($key === $main && $opens)<a href="{{ lroute('admin.edit', [$name, $row['id']]) }}" class="inline-flex min-h-11 items-center hover:text-runway hover:underline"><x-admin.cell :kind="$kind" :value="$row[$key] ?? ''" :row="$row" /></a>@else<x-admin.cell :kind="$kind" :value="$row[$key] ?? ''" :row="$row" />@endif
                            </td>
                        @endforeach
                        <td role="cell" class="max-xl:w-full xl:px-2 xl:py-1.5"><div class="-ms-2.5 flex flex-wrap items-center xl:ms-0 xl:flex-nowrap xl:justify-end">
                            <x-admin.doing :section="$section" :row="$row" class="inline-flex min-h-11 items-center rounded-sm px-2.5 text-sm font-bold whitespace-nowrap text-runway hover:bg-runway-tint" />
                            @if($opens)<a href="{{ lroute('admin.edit', [$name, $row['id']]) }}" class="inline-flex min-h-11 items-center rounded-sm px-2.5 text-sm font-bold text-runway hover:bg-runway-tint" aria-label="{{ ($canEdit ? __('admin.edit') : __('admin.open')).': '.$title }}">{{ $canEdit ? __('admin.edit') : __('admin.open') }}</a>@endif
                            @if($name === 'certificates')<a href="{{ lroute('verify', $row['id']) }}" class="inline-flex min-h-11 items-center rounded-sm px-2.5 text-sm font-bold whitespace-nowrap text-runway hover:bg-runway-tint">{{ __('admin.do.view') }}</a>@endif
                            @if($section['delete'])
                                @if($section['linked'] && ! isset($row['added']))<button type="button" data-tell="{{ __('admin.delete_no', ['name' => $title]) }}" class="grid size-11 place-items-center rounded-sm text-slate hover:bg-line" aria-label="{{ __('admin.delete').': '.$title }}"><x-icon name="trash-2" class="size-4.5" /></button>
                                @else<x-admin.confirm method="DELETE" :action="lroute('admin.delete', [$name, $row['id']])" :title="__('admin.delete_ask', ['name' => Str::limit($title, 60)])" :body="__('admin.delete_body')" :ok="__('admin.delete')" class="grid size-11 place-items-center rounded-sm text-error hover:bg-error-tint" :aria-label="__('admin.delete').': '.$title"><x-icon name="trash-2" class="size-4.5" /></x-admin.confirm>@endif
                            @endif
                        </div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-admin.layout>
