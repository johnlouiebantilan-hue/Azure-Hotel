@props(['enum'])
@php
    $styles = [
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'sky' => 'bg-sky-50 text-sky-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'rose' => 'bg-rose-50 text-rose-600',
        'slate' => 'bg-slate-100 text-slate-600',
    ];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-md px-2 py-0.5 text-xs font-medium {{ $styles[$enum->color()] ?? $styles['slate'] }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $enum->label() }}
</span>
