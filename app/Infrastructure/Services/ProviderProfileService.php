<?php

namespace App\Infrastructure\Services;

use App\Application\Services\ProviderProfileServiceInterface;
use App\Domain\Entities\ProviderProfileEntity;
use App\Domain\Repositories\ProviderProfileRepositoryInterface;

class ProviderProfileService implements ProviderProfileServiceInterface
{

    public function __construct(private ProviderProfileRepositoryInterface $providerRepo) {}

    public function registerAsProvider(array $data): void
    {
        $this->providerRepo->registerAsProvider($data);
    }

    public function getProviderProfileByUserId(int $userId): ?ProviderProfileEntity
    {
        return $this->providerRepo->getProviderProfileByUserId($userId);
    }

    public function getProviderProfileById(int $id): ?ProviderProfileEntity
    {
        return $this->providerRepo->getProviderProfileById($id);
    }

    public function getProviderInfoForClient(int $userId): ?ProviderProfileEntity
    {
        return $this->providerRepo->getProviderInfoForClient($userId);
    }
}
