@props(['variant' => 'secondary'])

@php
    $classes = [
        'primary' => 'bg-cyan-600 text-white hover:bg-cyan-700',
        'secondary' => 'bg-slate-200 text-slate-800 hover:bg-slate-300',
        'dark' => 'bg-slate-900 text-white hover:bg-slate-700',
    ][$variant] ?? 'bg-slate-200 text-slate-800 hover:bg-slate-300';
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium transition '.$classes]) }}>
    {{ $slot }}
</a>
