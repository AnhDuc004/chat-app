<?php

namespace App\Infrastructure\Services;

use App\Application\Services\SystemRevenueServiceInterface;
use App\Domain\Repositories\SystemRevenueRepositoryInterface;
use App\Domain\Entities\SystemRevenue;

class SystemRevenueService implements SystemRevenueServiceInterface
{
    public function __construct(
        private SystemRevenueRepositoryInterface $repository
    ) {}

    public function create(array $data): SystemRevenue
    {
        return $this->repository->create($data);
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getTotalRevenueByDateRange(string $from, string $to): float
    {
        return $this->repository->getTotalRevenueByDateRange($from, $to);
    }

    public function getPaginatedWithFilters(array $filters): array
    {
        return $this->repository->getPaginatedWithFilters($filters);
    }
}
