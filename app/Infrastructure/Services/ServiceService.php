<?php

namespace App\Infrastructure\Services;

use App\Domain\Entities\Service;
use Illuminate\Support\Collection;
use App\Application\Services\ServiceServiceInterface;
use App\Domain\Repositories\ServiceRepositoryInterface;

class ServiceService implements ServiceServiceInterface
{
    public function __construct(
        private ServiceRepositoryInterface $serviceRepository
    ) {}

    public function getServiceById(int $id): ?Service
    {
        return $this->serviceRepository->findById($id);
    }

    public function updateService(int $id, array $data): ?Service
    {
        $existing = $this->serviceRepository->findById($id);
        if (!$existing) {
            return null;
        }
        $service = new Service(
            $id,
            $data['provider_id'] ?? $existing->getProviderId(),
            $data['category_id'] ?? $existing->getCategoryId(),
            $data['name'] ?? $existing->getName(),
            $data['description'] ?? $existing->getDescription(),
            $data['price'] ?? $existing->getPrice(),
            $data['duration_minutes'] ?? $existing->getDurationMinutes(),
            $data['image_url'] ?? $existing->getImageUrl(),
            $data['is_active'] ?? $existing->isActive(),
            $data['provider'] ?? null,
            $data['category'] ?? null
        );
        return $this->serviceRepository->update($id, $data);
    }

    public function createService(array $data): Service
    {
        return $this->serviceRepository->create($data);
    }

    public function getAllServices(): array
    {
        return $this->serviceRepository->getAll();
    }

    public function getAllServiceByProvider(int $providerId): array
    {
        return $this->serviceRepository->getAllServiceByProviderId($providerId);
    }
    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null)
    {
        $paginator = $this->serviceRepository->paginate($perPage, $page, $filters, $search);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        ];
    }

    public function getTopUsedServices(int $limit = 10): Collection
    {
        return $this->serviceRepository->getTopUsedServicesByClients($limit);
    }
}
