<?php

namespace App\Livewire\Admin;

use App\Business\BusinessContext;
use App\Enums\InvoiceDocumentType;
use App\Enums\InvoiceStatus;
use App\Livewire\Concerns\ResolvesBusinessContext;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Services\Business\BusinessDashboardService;
use App\Support\Admin\DashboardQuickActionTiles;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.pos')]
class AdminDashboard extends Component
{
    use ResolvesBusinessContext;

    public function mount(): void
    {
        $this->resolveBusiness();
        BusinessContext::set($this->business);
        app(PermissionRegistrar::class)->setPermissionsTeamId($this->business->id);
        $this->authorize('reports.view');
    }

    public function render(BusinessDashboardService $dashboardService): View
    {
        $user = auth('staff')->user();
        $snapshot = $dashboardService->snapshot($this->business);

        $draftQuotations = Invoice::query()
            ->withoutGlobalScopes()
            ->where('status', InvoiceStatus::Draft)
            ->count();

        $issuedInvoices = Invoice::query()
            ->withoutGlobalScopes()
            ->where('status', InvoiceStatus::Issued)
            ->count();

        $b2bInvoices = Invoice::query()
            ->withoutGlobalScopes()
            ->where('status', InvoiceStatus::Issued)
            ->where('document_type', InvoiceDocumentType::Standard)
            ->count();

        $b2cInvoices = Invoice::query()
            ->withoutGlobalScopes()
            ->where('status', InvoiceStatus::Issued)
            ->where('document_type', InvoiceDocumentType::Simplified)
            ->count();

        $collectedTotal = (float) InvoicePayment::query()->sum('amount');
        $todayRevenue = (float) ($snapshot['today']['gross_sales'] ?? $snapshot['today']['total_sales'] ?? 0);
        $customersCount = Customer::query()->count();
        $vatCustomersCount = Customer::query()->where('vat_registered', true)->count();

        $series = collect($snapshot['recent_sales_series'] ?? [])->map(function (array $point): array {
            $value = (float) ($point['gross_sales'] ?? $point['total'] ?? $point['value'] ?? 0);

            return [
                'label' => (string) ($point['label'] ?? $point['date'] ?? ''),
                'value' => $value,
            ];
        })->values();

        $maxSeriesValue = max(1.0, (float) $series->max('value'));
        $chartBars = $series->map(fn (array $bar): array => [
            'label' => $bar['label'],
            'value' => $bar['value'],
            'height' => (int) max(8, round(($bar['value'] / $maxSeriesValue) * 100)),
        ])->all();

        $recentInvoices = Invoice::query()
            ->withoutGlobalScopes()
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(function (Invoice $inv): array {
                $payload = is_array($inv->payload) ? $inv->payload : [];
                $buyerName = (string) (data_get($payload, 'buyer.name') ?: data_get($payload, 'customer_name') ?: 'Walk-in Client');
                $buyerPhone = preg_replace('/\D+/', '', (string) (data_get($payload, 'buyer.phone') ?: ''));
                $total = (float) (data_get($payload, 'totals.grand_total') ?? data_get($payload, 'totals.total_inc_vat') ?? 0);
                $docNumber = (string) ($inv->official_number ?: $inv->document_number ?: ('#'.$inv->id));
                $waMessage = rawurlencode("Hello {$buyerName}, here is your service document {$docNumber} for SAR ".number_format($total, 2).' from '.config('app.name', 'Taskin Lab').'.');
                $waUrl = $buyerPhone !== '' ? "https://wa.me/{$buyerPhone}?text={$waMessage}" : "https://wa.me/?text={$waMessage}";

                return [
                    'id' => $inv->id,
                    'number' => $docNumber,
                    'buyer' => $buyerName,
                    'status' => $inv->status instanceof InvoiceStatus ? $inv->status->value : (string) $inv->status,
                    'zatca_enabled' => (bool) ($inv->zatca_enabled ?? true),
                    'total' => $total,
                    'whatsapp_url' => $waUrl,
                ];
            })->all();

        $hijriDate = class_exists(\IntlDateFormatter::class)
            ? (new \IntlDateFormatter('en_US@calendar=islamic-umalqura', \IntlDateFormatter::MEDIUM, \IntlDateFormatter::NONE, config('app.timezone'), \IntlDateFormatter::TRADITIONAL))->format(now())
            : null;

        $pipelineSteps = [
            [
                'step' => 1,
                'title' => 'Quotation & Scope',
                'subtitle' => 'Prepare & send SAR service estimates to clients',
                'metric' => $draftQuotations.' active',
                'status' => $draftQuotations > 0 ? 'active' : 'ready',
                'href' => Route::has(DashboardQuickActionTiles::ROUTE_QUOTATIONS)
                    ? route(DashboardQuickActionTiles::ROUTE_QUOTATIONS)
                    : null,
                'cta' => 'Open Quotations',
            ],
            [
                'step' => 2,
                'title' => 'Invoice Generation',
                'subtitle' => 'Convert approved jobs into B2B / B2C or Non-VAT invoices',
                'metric' => $issuedInvoices.' issued',
                'status' => $issuedInvoices > 0 ? 'active' : 'ready',
                'href' => Route::has('admin.invoices.issue')
                    ? route('admin.invoices.issue', ['mode' => 'standard'])
                    : null,
                'cta' => 'Issue Invoice',
            ],
            [
                'step' => 3,
                'title' => 'ZATCA & Delivery',
                'subtitle' => '15% VAT & QR compliance (B2B: '.$b2bInvoices.' · B2C: '.$b2cInvoices.')',
                'metric' => ($b2bInvoices + $b2cInvoices).' compliant',
                'status' => ($b2bInvoices + $b2cInvoices) > 0 ? 'active' : 'ready',
                'href' => Route::has('admin.invoices') ? route('admin.invoices') : null,
                'cta' => 'View Invoices',
            ],
            [
                'step' => 4,
                'title' => 'Cash & Credit Collection',
                'subtitle' => 'Track cash, Mada, STC Pay, bank transfer & credit dues',
                'metric' => 'SAR '.number_format($collectedTotal, 2),
                'status' => $collectedTotal > 0 ? 'active' : 'ready',
                'href' => Route::has(DashboardQuickActionTiles::ROUTE_PAYMENTS_DUES)
                    ? route(DashboardQuickActionTiles::ROUTE_PAYMENTS_DUES)
                    : null,
                'cta' => 'Payments & Dues',
            ],
        ];

        return view('livewire.admin.admin-dashboard', [
            'actionTiles' => DashboardQuickActionTiles::forUser($user, $this->business),
            'pipelineSteps' => $pipelineSteps,
            'chartBars' => $chartBars,
            'recentInvoices' => $recentInvoices,
            'hijriDate' => $hijriDate,
            'kpis' => [
                'today_revenue' => $todayRevenue,
                'collected_total' => $collectedTotal,
                'issued_invoices' => $issuedInvoices,
                'customers_count' => $customersCount,
                'vat_customers_count' => $vatCustomersCount,
            ],
        ]);
    }
}
