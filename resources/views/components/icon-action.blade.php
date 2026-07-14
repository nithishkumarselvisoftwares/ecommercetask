@props([
    'type' => 'view',
    'label' => '',
    'href' => null,
    'method' => null,
    'color' => 'slate',
    'confirm' => null,
])

@php
    $iconMap = [
        'view' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="3"/>',
        'edit' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.25 2.25 0 1 1 3.182 3.182L8.25 19.463l-4.5 1.125 1.125-4.5 11.987-11.6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.625 18.375 8.25"/>',
        'delete' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 7.5h12M9 7.5V6a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 6v1.5m-6 0h6M8.25 7.5l.75 12h6l.75-12"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 11.25v4.5M13.5 11.25v4.5"/>',
        'address' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21s6-4.5 6-10.5A6 6 0 0 0 6 10.5C6 16.5 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.25"/>',
        'download' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v10m0 0 4-4m-4 4-4-4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15v3A1.5 1.5 0 0 0 6 19.5h12a1.5 1.5 0 0 0 1.5-1.5v-3"/>',
    ];
    $buttonClass = [
        'slate' => 'border-slate-300 text-slate-700 hover:border-slate-400 hover:bg-slate-50',
        'sky' => 'border-sky-200 text-sky-700 hover:bg-sky-50',
        'amber' => 'border-amber-300 text-amber-700 hover:border-amber-400 hover:bg-amber-50',
        'rose' => 'border-rose-200 text-rose-700 hover:bg-rose-50',
        'emerald' => 'border-emerald-200 text-emerald-700 hover:bg-emerald-50',
    ][$color] ?? 'border-slate-300 text-slate-700 hover:bg-slate-50';
@endphp

@if($href)
    <a
        href="{{ $href }}"
        aria-label="{{ $label }}"
        class="group relative inline-flex h-10 w-10 items-center justify-center rounded-xl border text-sm font-semibold transition {{ $buttonClass }}"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">{!! $iconMap[$type] ?? $iconMap['view'] !!}</svg>
        <span role="tooltip" class="pointer-events-none absolute bottom-full left-1/2 z-50 mb-2 -translate-x-1/2 whitespace-nowrap rounded-lg bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100">{{ $label }}</span>
    </a>
@else
    <form method="POST" action="{{ $method }}" class="group relative inline-block" @if($confirm) data-confirm="{{ $confirm }}" onsubmit="return window.confirm(this.dataset.confirm)" @endif>
        @csrf
        @method('DELETE')
        <button
            type="submit"
            aria-label="{{ $label }}"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border text-sm font-semibold transition {{ $buttonClass }}"
        >
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">{!! $iconMap[$type] ?? $iconMap['delete'] !!}</svg>
        </button>
        <span role="tooltip" class="pointer-events-none absolute bottom-full left-1/2 z-50 mb-2 -translate-x-1/2 whitespace-nowrap rounded-lg bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">{{ $label }}</span>
    </form>
@endif
