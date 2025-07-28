<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\InvoiceEntity;
use App\Domain\Repositories\InvoiceRepositoryInterface;
use App\Domain\Entities\ProviderInvoiceEntity;
use App\Models\Invoice;
use App\Models\ProviderInvoice;
use FontLib\TrueType\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use NunoMaduro\Collision\Provider;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    public function getAll(): array
    {
        return ProviderInvoice::with('provider')
            ->get()
            ->map(fn($model) => $this->toEntity($model))
            ->all();
    }

    public function create(array $data): InvoiceEntity
    {
        $model = Invoice::create($data);

        return new InvoiceEntity(
            id: $model->id,
            invoice_id: $model->invoice_id,
            appointment_id: $model->appointment_id,
            service_name: $model->service_name,
            appointment_date: new \DateTime($model->appointment_date),
            amount: (float) $model->amount,
            commission_rate: (float) $model->commission_rate,
            commission_amount: (float) $model->commission_amount,
        );
    }

    public function search(array $filters = [])
    {
        $query = ProviderInvoice::query()
            ->with(['provider.providerProfile', 'invoices'])
            ->orderBy('created_at', 'desc');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('invoice_code', 'like', '%' . $filters['search'] . '%')
                    ->orWhereHas('user', function ($qUser) use ($filters) {
                        $qUser->where('name', 'like', '%' . $filters['search'] . '%');
                    });
            });
        }

        return $query->get();
    }


    public function findById(int $id): ?ProviderInvoiceEntity
    {
        $model = ProviderInvoice::with('provider')->find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function findByIdWithDetails(int $id): ?ProviderInvoiceEntity
    {
        $model = ProviderInvoice::with('invoices')->find($id);
        if (!$model) {
            return null;
        }
        return $this->toEntity($model);
    }

    public function paginateWithFilter(array $filters, int $perPage = 15, ?string $businessName = null): LengthAwarePaginator
    {
        $query = ProviderInvoice::with(['provider.providerProfile']);

        // Filter theo provider_id
        if (!empty($filters['provider_id'])) {
            $query->where('provider_id', $filters['provider_id']);
        }

        if (!empty($businessName)) {
            $query->whereHas('provider.providerProfile', function ($q) use ($businessName) {
                $q->where('business_name', 'like', '%' . $businessName . '%');
            });
        }

        // Filter theo status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter theo khoảng thời gian giao nhau
        if (!empty($filters['period_start']) && !empty($filters['period_end'])) {
            $query->where('period_start', '>=', $filters['period_start'])
                ->where('period_end', '<=', $filters['period_end']);
        } else {
            if (!empty($filters['period_start'])) {
                $query->where('period_end', '>=', $filters['period_start']);
            }
            if (!empty($filters['period_end'])) {
                $query->where('period_start', '<=', $filters['period_end']);
            }
        }

        $paginator = $query->paginate($perPage);

        $paginator->setCollection(
            $paginator->getCollection()->map(fn($model) => $this->toEntity($model))
        );
        return $paginator;
    }

    private function toEntity(ProviderInvoice $model): ProviderInvoiceEntity
    {
        $providerArr = null;

        if ($model->provider) {
            $providerProfile = $model->provider->providerProfile;

            $providerArr = [
                'id' => $model->provider->id,
                'first_name' => $model->provider->first_name ?? null,
                'last_name' => $model->provider->last_name ?? null,
                'full_name' => trim(($model->provider->first_name ?? '') . ' ' . ($model->provider->last_name ?? '')),
                'business_name' => $providerProfile?->business_name,
                'business_address' => $providerProfile?->business_address,
                'business_phone' => $providerProfile?->business_phone,
                'business_email' => $providerProfile?->business_email,
            ];
        }

        return new ProviderInvoiceEntity(
            $model->id,
            $model->provider_id,
            $model->invoice_number,
            $this->formatDate($model->invoice_date),
            $this->formatDate($model->due_date),
            $this->formatDate($model->period_start),
            $this->formatDate($model->period_end),
            $model->total_appointments,
            $model->gross_revenue,
            $model->commission_amount,
            $model->net_amount,
            $model->status,
            $this->formatDateTime($model->paid_at),
            provider: $providerArr,
        );
    }


    private function formatDate($date): ?string
    {
        if (!$date) return null;

        if (is_string($date)) {
            return $date;
        }

        if (method_exists($date, 'format')) {
            return $date->format('Y-m-d');
        }

        return null;
    }

    private function formatDateTime($dateTime): ?string
    {
        if (!$dateTime) return null;

        if (is_string($dateTime)) {
            return $dateTime;
        }

        if (method_exists($dateTime, 'format')) {
            return $dateTime->format('Y-m-d H:i:s');
        }

        return null;
    }
}
