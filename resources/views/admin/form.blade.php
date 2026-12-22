@php
    $name = $section['name'];
    $list = lroute('admin.section', $name);
    $title = $row ? \App\Prototype\Content::localize($row['title'] ?? $row['name'] ?? $row['question'] ?? $row['quote'] ?? $row['id']) : __("admin.new.$name");
    $texts = collect($section['fields'])->contains(fn ($f) => in_array($f[0], ['t4', 't4long', 'lines', 'agenda'], true));
@endphp
<x-admin.layout :title="Str::limit($title, 90)" :current="$name" :back="$list">
    <x-admin.form :action="$row ? lroute('admin.update', [$name, $row['id']]) : lroute('admin.store', $name)" :method="$row ? 'PUT' : 'POST'" :cancel="$list" :languages="$texts" :button="$row ? null : __('admin.new.'.$name)">
        @foreach($section['fields'] as $key => $field)
            <x-admin.input :name="$key" :kind="$field[0]" :options="value($field[1] ?? []) ?? []" :required="$field[2] ?? false" :label="isset($field[3]) ? __('admin.f.'.$field[3]) : null" :value="$row[$key] ?? ($name === 'coupons' && $key === 'code' ? ($row['id'] ?? null) : ($field[0] === 'toggle' ? true : null))" />
        @endforeach
    </x-admin.form>
</x-admin.layout>
