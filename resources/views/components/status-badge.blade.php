@props(['type' => 'neutral'])

@php
    $classes = [
        'success' => 'bg-emerald-100 text-emerald-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'danger' => 'bg-rose-100 text-rose-800',
        'info' => 'bg-cyan-100 text-cyan-800',
        'neutral' => 'bg-slate-100 text-slate-700',
    ][$type] ?? 'bg-slate-100 text-slate-700';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded px-2 py-1 text-xs font-semibold '.$classes]) }}>
    {{ $slot }}
</span>
