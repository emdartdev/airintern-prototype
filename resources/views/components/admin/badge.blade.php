@props(['status'])
@php($tone = \App\Prototype\AdminSections::tone($status))
<x-status :tone="$tone" :icon="['off' => 'x', 'draft' => 'pencil', 'refunded' => 'rotate-ccw', 'new' => 'mail'][$status] ?? null" class="whitespace-nowrap">{{ __("admin.o.status.$status") }}</x-status>
