<?php


namespace App\Infrastructure\Services;

use App\Application\Services\ProviderInvoiceServiceInterface;
use App\Domain\Repositories\ProviderInvoiceRepositoryInterface;

class ProviderInvoiceService implements ProviderInvoiceServiceInterface
{
    public function __construct(
        private ProviderInvoiceRepositoryInterface $repository
    ) {}

    public function getProviderInvoiceRevenues(array $filters = []): array
    {
        $invoices = $this->repository->getAllProviderInvoiceRevenues();
        $totals = $this->repository->getTotalProviderInvoiceRevenues();

        return [
            'totals' => $totals,
            'invoices' => $invoices,
        ];
    }
}
