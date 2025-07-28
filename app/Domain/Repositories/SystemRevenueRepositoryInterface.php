<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\SystemRevenue;

interface SystemRevenueRepositoryInterface
{
    public function create(array $data): SystemRevenue;
    public function getAll(): array;
    public function getTotalRevenueByDateRange(string $from, string $to): float;
    public function getPaginatedWithFilters(array $filters): array;
}
