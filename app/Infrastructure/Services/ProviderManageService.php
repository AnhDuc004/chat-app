<?php

namespace App\Infrastructure\Services;

use App\Application\Services\ProviderManageServiceInterface;
use App\Domain\Entities\ProviderProfileEntity;
use App\Domain\Repositories\ProviderProfileRepositoryInterface;

class ProviderManageService implements ProviderManageServiceInterface
{

    public function __construct(private ProviderProfileRepositoryInterface $providerRepo) {}

    public function getApprovedProviders(): array
    {
        return $this->providerRepo->getApprovedProvidersByAdmin();
    }

    public function getPendingProviders(): array
    {
        return $this->providerRepo->getPendingProvidersByAdmin();
    }

    public function getRejectedProviders(): array
    {
        return $this->providerRepo->getRejectedProvidersByAdmin();
    }

    public function approveProvider(int $approvedId, int $id): void
    {
        $this->providerRepo->approveProviderByAdmin($approvedId, $id);
    }

    public function rejectProvider(int $rejectedId, int $id): void
    {
        $this->providerRepo->rejectProviderByAdmin($rejectedId, $id);
    }
}
