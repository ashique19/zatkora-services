@php
    $itemIcons = [
        'dashboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        'customers' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'pos' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
        'payments_dues' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>',
    ];
    $iconPath = $itemIcons[$item['id'] ?? ''] ?? null;

    $class = 'app-nav-link admin-sidebar-nav__item group flex items-center gap-2.5 rounded-xl px-3 transition';
    $class .= $nested
        ? ' admin-sidebar-nav__item--nested py-2 text-[13px] font-medium'
        : ' py-2.5 text-[13.5px] font-medium tracking-[-0.01em]';

    if ($item['active']) {
        $class .= ' app-nav-link--active bg-teal-50/90 font-semibold text-teal-800 ring-1 ring-inset ring-teal-200/70';
    } else {
        $class .= ' text-[var(--app-text)] hover:bg-slate-100/80';
    }
    if (! $item['enabled']) {
        $class .= ' admin-sidebar-nav__item--disabled opacity-50';
    }
@endphp

@if ($item['enabled'] && $item['href'])
    <a href="{{ $item['href'] }}" class="{{ $class }}">
        @if ($iconPath && ! $nested)
            <svg class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-teal-600' : 'text-slate-400 group-hover:text-teal-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                {!! $iconPath !!}
            </svg>
        @elseif ($nested)
            <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $item['active'] ? 'bg-teal-600' : 'bg-slate-300 group-hover:bg-teal-500' }}" aria-hidden="true"></span>
        @endif
        <span class="truncate">{{ $item['label'] }}</span>
    </a>
@else
    <span class="{{ $class }}" aria-disabled="true">
        <span class="truncate">{{ $item['label'] }}</span>
    </span>
@endif