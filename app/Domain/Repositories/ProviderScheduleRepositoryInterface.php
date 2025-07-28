<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ProviderScheduleEntity;

interface ProviderScheduleRepositoryInterface
{
    public function getAll(): array;
    public function getById(int $id): ?ProviderScheduleEntity;
    public function create(array $data): ProviderScheduleEntity;
    public function update(int $id, array $data): ProviderScheduleEntity;
    public function delete(int $id): bool;
    public function getByProviderAndDayOfWeek(int $providerId, int $dayOfWeek): ?ProviderScheduleEntity;
}
