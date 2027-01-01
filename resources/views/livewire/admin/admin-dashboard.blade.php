<div class="admin-dashboard space-y-6 pb-24 lg:pb-10" data-testid="admin-dashboard">
    {{-- Executive Header --}}
    <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-teal-900 p-5 text-white shadow-sm sm:p-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-teal-200">
                <span>{{ now()->format('D, d M Y') }}</span>
                @if ($hijriDate)
                    <span aria-hidden="true">·</span>
                    <span>{{ $hijriDate }}</span>
                @endif
                <span aria-hidden="true">·</span>
                <span>KSA / SAR · 15% VAT</span>
            </div>
            <h1 class="mt-1.5 text-xl font-bold tracking-tight text-white sm:text-2xl">{{ __('dashboard.title') }}</h1>
            <p class="mt-0.5 text-sm text-slate-300">{{ __('dashboard.subtitle') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if (\Illuminate\Support\Facades\Route::has('admin.quotations'))
                <a href="{{ route('admin.quotations') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 px-3.5 py-2 text-xs font-semibold text-white ring-1 ring-white/20 backdrop-blur-xs transition hover:bg-white/20">
                    <span>+ New Quotation</span>
                </a>
            @endif
            @if (\Illuminate\Support\Facades\Route::has('admin.invoices.issue'))
                <a href="{{ route('admin.invoices.issue', ['mode' => 'standard']) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-teal-500 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-teal-400">
                    <span>+ Issue Invoice</span>
                </a>
            @endif
        </div>
    </header>

    {{-- Top KPI Cards --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Key Service Metrics">
        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.reports') ? route('admin.reports') : '#' }}" class="group block rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-teal-700">Today's Revenue</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-sm text-teal-700">﷼</span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">SAR {{ number_format($kpis['today_revenue'], 2) }}</p>
            <p class="mt-1 flex items-center justify-between text-xs text-slate-500">
                <span>Daily service billing</span>
                <span class="font-semibold text-teal-600 opacity-0 transition group-hover:opacity-100" aria-hidden="true">→</span>
            </p>
        </a>

        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.payments.dues') ? route('admin.payments.dues') : '#' }}" class="group block rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-teal-700">Total Collected</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-sm text-emerald-700">✓</span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-teal-700">SAR {{ number_format($kpis['collected_total'], 2) }}</p>
            <p class="mt-1 flex items-center justify-between text-xs text-slate-500">
                <span>Cash, Mada, STC Pay &amp; Bank</span>
                <span class="font-semibold text-teal-600 opacity-0 transition group-hover:opacity-100" aria-hidden="true">→</span>
            </p>
        </a>

        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.invoices') ? route('admin.invoices') : '#' }}" class="group block rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-teal-700">Issued Invoices</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-sm text-indigo-700">🧾</span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $kpis['issued_invoices'] }}</p>
            <p class="mt-1 flex items-center justify-between text-xs text-slate-500">
                <span>ZATCA &amp; Non-VAT documents</span>
                <span class="font-semibold text-teal-600 opacity-0 transition group-hover:opacity-100" aria-hidden="true">→</span>
            </p>
        </a>

        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.customers') ? route('admin.customers') : '#' }}" class="group block rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 group-hover:text-teal-700">Clients</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-sm text-amber-700">👥</span>
            </div>
            <p class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $kpis['customers_count'] }}</p>
            <p class="mt-1 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $kpis['vat_customers_count'] }} VAT-registered B2B</span>
                <span class="font-semibold text-teal-600 opacity-0 transition group-hover:opacity-100" aria-hidden="true">→</span>
            </p>
        </a>
    </section>

    {{-- Service-to-Cash Workflow Timeline --}}
    <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs" aria-label="Service-to-Cash Workflow Timeline">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Service-to-Cash Workflow</h2>
                <p class="text-xs text-slate-500">Logical timeline from quotation through ZATCA/Non-VAT invoicing to final payment collection.</p>
            </div>
        </div>

        <ol class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($pipelineSteps as $step)
                <li class="relative flex flex-col justify-between rounded-xl border border-slate-200/90 bg-slate-50/70 p-4 transition hover:border-teal-400 hover:bg-white hover:shadow-xs">
                    <div>
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-teal-600 text-xs font-bold text-white shadow-xs">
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
                        <div class="mt-3 border-t border-slate-200/70 pt-2.5">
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

    {{-- Analytics & Recent Activity Split --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        {{-- 7-Day Revenue Bar Chart --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs xl:col-span-7" aria-label="7-Day Service Revenue">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">7-Day Service Revenue</h2>
                    <p class="text-xs text-slate-500">Daily gross billing trend (SAR)</p>
                </div>
                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Last 7 days</span>
            </div>

            <div class="flex h-44 items-end justify-between gap-2 pt-4">
                @forelse ($chartBars as $bar)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="relative flex h-32 w-full items-end justify-center rounded-lg bg-slate-50 p-1">
                            <div
                                class="w-full max-w-10 rounded-md bg-gradient-to-t from-teal-600 to-teal-400 transition-all"
                                style="height: {{ $bar['height'] }}%"
                                title="SAR {{ number_format($bar['value'], 2) }}"
                            ></div>
                        </div>
                        <span class="truncate text-[11px] font-medium text-slate-500">{{ $bar['label'] }}</span>
                    </div>
                @empty
                    <p class="w-full py-12 text-center text-xs text-slate-400">No billing activity recorded in the last 7 days.</p>
                @endforelse
            </div>

            {{-- Saudi Payment Channels Strip --}}
            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 text-xs">
                <span class="font-semibold text-slate-600">Supported KSA Payments:</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-700">Mada</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-700">STC Pay</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-700">Apple Pay</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-700">Bank Transfer (IBAN)</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-700">Cash / Credit</span>
            </div>
        </section>

        {{-- Recent Activity & WhatsApp Dispatch --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs xl:col-span-5" aria-label="Recent Service Documents">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Recent Documents</h2>
                    <p class="text-xs text-slate-500">Latest invoices with one-click WhatsApp share</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('admin.invoices'))
                    <a href="{{ route('admin.invoices') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">View all →</a>
                @endif
            </div>

            <ul class="divide-y divide-slate-100">
                @forelse ($recentInvoices as $doc)
                    <li class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $doc['number'] }} · {{ $doc['buyer'] }}</p>
                            <div class="mt-0.5 flex items-center gap-1.5 text-xs text-slate-500">
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 font-medium uppercase text-slate-600">{{ $doc['status'] }}</span>
                                <span class="rounded px-1.5 py-0.5 font-medium {{ $doc['zatca_enabled'] ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $doc['zatca_enabled'] ? 'ZATCA 15%' : 'Excl. VAT' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <span class="text-xs font-bold text-slate-900">SAR {{ number_format($doc['total'], 2) }}</span>
                            <a
                                href="{{ $doc['whatsapp_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center rounded-lg bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-100"
                                title="Send via WhatsApp"
                            >
                                WhatsApp
                            </a>
                        </div>
                    </li>
                @empty
                    <li class="py-8 text-center text-xs text-slate-400">No invoices yet. Issue your first service invoice or quotation above.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- Quick Actions --}}
    @if (count($actionTiles) > 0)
        <section aria-label="{{ __('dashboard.quick_actions') }}">
            <h2 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('dashboard.quick_actions') }}</h2>
            <div class="dashboard-action-grid">
                @foreach ($actionTiles as $tile)
                    <x-admin.dashboard-action-tile
                        :emoji="$tile['emoji']"
                        :label="$tile['label']"
                        :subtitle="$tile['subtitle']"
                        :href="$tile['href']"
                        :enabled="$tile['enabled']"
                    />
                @endforeach
            </div>
        </section>
    @endif
</div>