@props(['status'])
<x-status :tone="['todo' => 'neutral', 'submitted' => 'info', 'review' => 'info', 'changes' => 'warning', 'approved' => 'success'][$status]" {{ $attributes }}>{{ __("student.work.status.$status") }}</x-status>
