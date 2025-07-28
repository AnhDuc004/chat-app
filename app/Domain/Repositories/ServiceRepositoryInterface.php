<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Service;
use Illuminate\Support\Collection;

interface ServiceRepositoryInterface
{
    public function getAll(): array;
    public function getAllServiceByProviderId(int $providerId): array;
    public function findById(int $id): ?Service;
    public function create(array $data): Service;
    public function update(int $id, array $data): Service;
    /**
     * Lấy danh sách dịch vụ có phân trang
     *
     * @param int $perPage
     * @param int $page
     * @param array $filters
     * @param string|null $search
     * @return mixed
     */
    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null);
    public function getTopUsedServicesByClients(int $limit = 10): Collection;
}
