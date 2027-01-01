<div class="admin-dashboard pb-24 lg:pb-8" data-testid="admin-dashboard">
    <header class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="app-page-title">{{ __('dashboard.title') }}</h1>
            <p class="app-page-lead">{{ __('dashboard.subtitle') }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800 ring-1 ring-inset ring-teal-200">
            <span class="h-2 w-2 rounded-full bg-teal-500"></span>
            Saudi Service Operations · SAR / 15% VAT
        </span>
    </header>

    {{-- Service-to-Cash Workflow Timeline --}}
    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5" aria-label="Service-to-Cash Workflow Timeline">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-800">Service-to-Cash Workflow</h2>
                <p class="text-xs text-slate-500">Track every client engagement from quotation through ZATCA invoicing to final collection.</p>
            </div>
        </div>

        <ol class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($pipelineSteps as $step)
                <li class="relative flex flex-col justify-between rounded-xl border border-slate-200/90 bg-slate-50/70 p-4 transition hover:border-teal-300 hover:bg-white">
                    <div>
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-teal-600 text-xs font-bold text-white shadow-sm">
                                {{ $step['step'] }}
                            </span>
                            <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">
                                {{ $step['metric'] }}
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $step['subtitle'] }}</p>
                    </div>

                    @if ($step['href'])
                        <div class="mt-3 pt-2 border-t border-slate-200/70">
                            <a href="{{ $step['href'] }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-700 hover:text-teal-900">
                                <span>{{ $step['cta'] }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Saudi Service KPIs --}}
    <section class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Key Service Metrics">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Today's Revenue</p>
            <p class="mt-1 text-lg font-bold text-slate-900">SAR {{ number_format($kpis['today_revenue'], 2) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total Collected</p>
            <p class="mt-1 text-lg font-bold text-teal-700">SAR {{ number_format($kpis['collected_total'], 2) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">ZATCA Invoices</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ $kpis['issued_invoices'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Clients (VAT B2B)</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ $kpis['customers_count'] }} <span class="text-xs font-medium text-slate-500">({{ $kpis['vat_customers_count'] }} B2B)</span></p>
        </div>
    </section>

    @if (count($actionTiles) > 0)
        <section class="dashboard-action-grid mb-4" aria-label="{{ __('dashboard.quick_actions') }}">
            @foreach ($actionTiles as $tile)
                <x-admin.dashboard-action-tile
                    :emoji="$tile['emoji']"
                    :label="$tile['label']"
                    :subtitle="$tile['subtitle']"
                    :href="$tile['href']"
                    :enabled="$tile['enabled']"
                />
            @endforeach
        </section>
    @endif
</div>