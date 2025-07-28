<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ProviderProfileEntity;

interface ProviderProfileRepositoryInterface
{
    public function registerAsProvider(array $data): void;

    public function getProviderProfileByUserId(int $userId): ?ProviderProfileEntity;

    public function getProviderProfileById(int $userId): ?ProviderProfileEntity;

    public function getProviderInfoForClient(int $userId): ?ProviderProfileEntity;

    public function getApprovedProvidersByAdmin(): array;

    public function getPendingProvidersByAdmin(): array;

    public function getRejectedProvidersByAdmin(): array;

    public function approveProviderByAdmin(int $approvedId, int $id): void;

    public function rejectProviderByAdmin(int $rejectedId, int $id): void;
}
