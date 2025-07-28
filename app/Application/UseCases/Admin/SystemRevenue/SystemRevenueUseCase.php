<?php

namespace App\Application\UseCases\Admin\SystemRevenue;

use App\Application\Services\SystemRevenueServiceInterface;
use App\Domain\Entities\SystemRevenue;

class SystemRevenueUseCase
{
    public function __construct(private SystemRevenueServiceInterface $service) {}

    /**
     * @return SystemRevenue[]
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }

    public function create(array $data): SystemRevenue
    {
        return $this->service->create($data);
    }

    public function getTotalRevenueByDateRange(string $from, string $to): float
    {
        return $this->service->getTotalRevenueByDateRange($from, $to);
    }

    public function getPaginatedWithFilters(array $filters): array
    {
        return $this->service->getPaginatedWithFilters($filters);
    }
}
