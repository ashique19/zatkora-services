@props([
    'emoji',
    'label',
    'subtitle',
    'href' => null,
    'enabled' => true,
])

@php
    $baseClass = 'dashboard-action-tile flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-white px-3 py-2.5 text-start shadow-xs transition';
    $stateClass = $enabled && $href !== null
        ? 'dashboard-action-tile--live hover:border-teal-300 hover:shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--app-accent)]'
        : 'dashboard-action-tile--disabled pointer-events-none opacity-55';
@endphp

@if ($enabled && $href !== null)
    <a href="{{ $href }}" class="{{ $baseClass }} {{ $stateClass }} tap-action">
        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-teal-50 text-sm" aria-hidden="true">{{ $emoji }}</span>
        <span class="min-w-0">
            <span class="dashboard-action-tile__label block truncate text-xs font-semibold text-slate-900">{{ $label }}</span>
            <span class="dashboard-action-tile__subtitle block truncate text-[11px] text-slate-500">{{ $subtitle }}</span>
        </span>
    </a>
@else
    <div class="{{ $baseClass }} {{ $stateClass }}" aria-disabled="true">
        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-sm grayscale" aria-hidden="true">{{ $emoji }}</span>
        <span class="min-w-0">
            <span class="dashboard-action-tile__label block truncate text-xs font-semibold text-slate-900">{{ $label }}</span>
            <span class="dashboard-action-tile__subtitle block truncate text-[11px] text-slate-500">{{ $subtitle }}</span>
        </span>
    </div>
@endif