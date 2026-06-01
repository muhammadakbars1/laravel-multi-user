@props(['type' => 'success'])

@php
    $classes = [
        'success' => 'bg-emerald-100 text-emerald-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'danger' => 'bg-rose-100 text-rose-800',
        'info' => 'bg-cyan-100 text-cyan-800',
    ][$type] ?? 'bg-slate-100 text-slate-800';
@endphp

<div {{ $attributes->merge(['class' => 'rounded-lg px-4 py-3 text-sm font-medium '.$classes]) }}>
    {{ $slot }}
</div>
