<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ProviderInvoice;
use App\Domain\Entities\ProviderInvoiceEntity;

interface ProviderInvoiceRepositoryInterface
{
    public function getAllProviderInvoiceRevenues(array $filters = []): array;
    public function getTotalProviderInvoiceRevenues(): array;
    public function getByProviderAndPeriod(int $providerId, string $start, string $end): ?ProviderInvoiceEntity;
    public function incrementFields(int $id, float $gross, float $commission): void;
    public function create(array $data): ProviderInvoiceEntity;
}
