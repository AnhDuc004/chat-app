<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\FavoriteServiceEntity;

interface FavoriteRepositoryInterface
{
    public function add(int $clientId, int $serviceId): FavoriteServiceEntity;

    public function remove(int $clientId, int $serviceId): bool;

    public function getFavoritesByClient(int $clientId): array;

    public function exists(int $clientId, int $serviceId): bool;
}
