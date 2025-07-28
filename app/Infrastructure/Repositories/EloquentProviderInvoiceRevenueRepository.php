<?php

namespace App\Infrastructure\Repositories;

use App\Models\ProviderInvoice;
use App\Domain\Repositories\ProviderInvoiceRepositoryInterface;
use App\Domain\Entities\ProviderInvoiceEntity as EntitiesProviderInvoice;
use Illuminate\Support\Facades\DB;

class EloquentProviderInvoiceRevenueRepository implements ProviderInvoiceRepositoryInterface
{
    public function getAllProviderInvoiceRevenues(array $filters = []): array
    {
        $query = ProviderInvoice::with('provider:id,email');

        if (!empty($filters['provider_id'])) {
            $query->where('provider_id', $filters['provider_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query
            ->orderByDesc('invoice_date')
            ->get()
            ->map(function ($item) {
                return new EntitiesProviderInvoice(
                    id: $item->id,
                    providerId: $item->provider_id,
                    invoiceNumber: $item->invoice_number,
                    invoiceDate: $item->invoice_date,
                    dueDate: $item->due_date,
                    periodStart: $item->period_start,
                    periodEnd: $item->period_end,
                    totalAppointments: $item->total_appointments,
                    grossRevenue: $item->gross_revenue,
                    commissionAmount: $item->commission_amount,
                    netAmount: $item->net_amount,
                    status: $item->status,
                    paidAt: $item->paid_at,
                    provider: $item->provider ? [
                        'id' => $item->provider->id,
                        'business_name' => $item->provider->business_name,
                    ] : null,
                );
            })
            ->map(fn($entity) => $entity->toArray())
            ->all();
    }

    public function getTotalProviderInvoiceRevenues(): array
    {
        return [
            'total_gross' => (float) ProviderInvoice::sum('gross_revenue'),
            'total_commission' => (float) ProviderInvoice::sum('commission_amount'),
            'total_net' => (float) ProviderInvoice::sum('net_amount'),
            'total_invoices' => (int) ProviderInvoice::count(),
        ];
    }

    public function create(array $data): EntitiesProviderInvoice
    {
        $model = ProviderInvoice::create($data);
        return $this->toEntity($model);
    }


    public function getByProviderAndPeriod(int $providerId, string $start, string $end): ?EntitiesProviderInvoice
    {
        $model = ProviderInvoice::where('provider_id', $providerId)
            ->where('period_start', $start)
            ->where('period_end', $end)
            ->first();

        return $model ? $this->toEntity($model) : null;
    }

    public function incrementFields(int $id, float $gross, float $commission): void
    {
        ProviderInvoice::where('id', $id)->update([
            'total_appointments' => DB::raw('total_appointments + 1'),
            'gross_revenue' => DB::raw('gross_revenue + ' . $gross),
            'commission_amount' => DB::raw('commission_amount + ' . $commission),
            'net_amount' => DB::raw('net_amount + ' . ($gross - $commission)),
        ]);
    }

    private function toEntity(ProviderInvoice $model): EntitiesProviderInvoice
    {
        return new EntitiesProviderInvoice(
            id: $model->id,
            providerId: $model->provider_id,
            invoiceNumber: $model->invoice_number,
            invoiceDate: $model->invoice_date,
            dueDate: $model->due_date,
            periodStart: $model->period_start,
            periodEnd: $model->period_end,
            totalAppointments: $model->total_appointments,
            grossRevenue: $model->gross_revenue,
            commissionAmount: $model->commission_amount,
            netAmount: $model->net_amount,
            status: $model->status,
            paidAt: $model->paid_at,
        );
    }
}
