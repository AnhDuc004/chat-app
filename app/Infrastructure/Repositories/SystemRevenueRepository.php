<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\SystemRevenue;
use App\Domain\Repositories\SystemRevenueRepositoryInterface;
use App\Models\SystemRevenue as SystemRevenueModel;

class SystemRevenueRepository implements SystemRevenueRepositoryInterface
{
    public function create(array $data): SystemRevenue
    {
        $model = SystemRevenueModel::create($data);
        return $this->toEntity($model);
    }

    public function getAll(): array
    {
        return SystemRevenueModel::with('provider')->get()->map(fn($model) => $this->toEntity($model)->toArray())->all();
    }

    public function getTotalRevenueByDateRange(string $from, string $to): float
    {
        return SystemRevenueModel::whereBetween('revenue_date', [$from, $to])->sum('commission_amount');
    }

    public function getPaginatedWithFilters(array $filters): array
    {
        $query = SystemRevenueModel::with('provider')
            ->filterAppointmentId($filters['search_appointment_id'] ?? null)
            ->filterProviderName($filters['search_provider_name'] ?? null)
            ->filterDateRange($filters['from_date'] ?? null, $filters['to_date'] ?? null)
            ->sortByColumn($filters['sort_by'] ?? 'id', $filters['sort_order'] ?? 'desc');

        $totalCount = $query->count();
        $page = $filters['page'] ?? 1;
        $perPage = $filters['per_page'] ?? 10;
        $offset = ($page - 1) * $perPage;

        $revenues = $query->offset($offset)->limit($perPage)->get();
        $data = $revenues->map(fn($model) => $this->toEntity($model)->toArray())->all();

        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalCount,
                'total_pages' => ceil($totalCount / $perPage),
                'from' => $offset + 1,
                'to' => min($offset + $perPage, $totalCount)
            ]
        ];
    }

    private function toEntity(SystemRevenueModel $model): SystemRevenue
    {
        $provider = $model->provider;
        $providerFullName = $provider ? trim(($provider->first_name ?? '') . ' ' . ($provider->last_name ?? '')) : '[Không có provider]';
        return new SystemRevenue(
            $model->id,
            $model->appointment_id,
            $model->provider_id,
            (float)$model->commission_amount,
            (float)$model->commission_rate,
            (float)$model->appointment_amount,
            $model->revenue_date,
            $model->created_at,
            $providerFullName
        );
    }
}
