@props(['menu', 'variant' => 'desktop'])

@php
    /** @var array{businessName: string, groups: list<array<string, mixed>>} $menu */
    $groupIcons = [
        'sales' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 14l2 2 4-4m-9 8h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
        'purchases' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'payments' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>',
        'reports' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'settings' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
    ];
    $defaultGroupIcon = '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>';
@endphp

<div class="admin-sidebar-nav flex h-full flex-col bg-[var(--app-surface)]" data-variant="{{ $variant }}">
    <div class="admin-sidebar-nav__header flex items-center gap-3 border-b px-4 py-4" style="border-color: var(--app-border)">
        <x-plumber.logo-mark class="h-9 w-9 shrink-0 rounded-xl text-[var(--app-accent)]" :name="$menu['businessName']" />
        <div class="min-w-0">
            <span class="admin-sidebar-nav__brand-name block truncate text-sm font-bold tracking-tight text-[var(--app-text)]" title="{{ $menu['businessName'] }}">
                {{ $menu['businessName'] }}
            </span>
            <span class="block truncate text-[11px] font-medium text-[var(--app-muted)]">Zatkora Services</span>
        </div>
    </div>

    <nav class="admin-sidebar-nav__scroll flex flex-1 flex-col gap-1 overflow-y-auto px-3 py-3.5" aria-label="{{ __('admin_nav.aria') }}">
        @foreach ($menu['groups'] as $block)
            @if ($block['type'] === 'link')
                @php $item = $block['items'][0]; @endphp
                @include('components.admin.sidebar-nav-item', ['item' => $item, 'nested' => false])
            @else
                @php $iconPath = $groupIcons[$block['id'] ?? ''] ?? $defaultGroupIcon; @endphp
                <div
                    class="admin-sidebar-nav__group"
                    x-data="{ open: {{ $block['expanded'] ? 'true' : 'false' }} }"
                >
                    <button
                        type="button"
                        class="admin-sidebar-nav__group-toggle app-nav-link group flex w-full items-center justify-between gap-2.5 rounded-xl px-3 py-2.5 text-[13.5px] font-medium tracking-[-0.01em] text-[var(--app-text)] transition hover:bg-slate-100/80"
                        @click="open = !open"
                        :aria-expanded="open"
                    >
                        <span class="flex min-w-0 items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                {!! $iconPath !!}
                            </svg>
                            <span class="truncate">{{ $block['label'] }}</span>
                        </span>
                        <x-app.icon name="chevron" class="h-3.5 w-3.5 shrink-0 text-slate-400 transition-transform duration-150" x-bind:class="open ? 'rotate-90 rtl:-rotate-90 text-teal-600' : '-rotate-90 rtl:rotate-90'" />
                    </button>
                    <div class="admin-sidebar-nav__children mt-1 ms-4 space-y-0.5 border-s border-slate-200/80 ps-2.5" x-show="open" x-cloak>
                        @foreach ($block['items'] as $item)
                            @include('components.admin.sidebar-nav-item', ['item' => $item, 'nested' => true])
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </nav>
</div>