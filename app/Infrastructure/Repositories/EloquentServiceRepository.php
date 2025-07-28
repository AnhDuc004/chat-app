<?php

namespace App\Infrastructure\Repositories;

use App\Models\User;
use App\Domain\Entities\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Service as ServiceModel;
use App\Domain\Repositories\ServiceRepositoryInterface;

class EloquentServiceRepository implements ServiceRepositoryInterface
{
    public function getAll(): array
    {
        return ServiceModel::where('is_active', true)
            ->with('provider.providerProfile', 'category')
            ->get()
            ->map(fn($model) => $this->toEntity($model))
            ->toArray();
    }

    public function getAllServiceByProviderId(int $providerId): array
    {
        return ServiceModel::where('provider_id', $providerId)
            ->with('provider.providerProfile', 'category')
            ->get()
            ->map(fn($model) => $this->toEntity($model)->toArray())->all();
    }

    public function findById(int $id): ?Service
    {
        $model = ServiceModel::with('provider.providerProfile', 'category')->find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function create(array $data): Service
    {
        $model = ServiceModel::create([
            'provider_id' => $data['provider_id'],
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'image_url' => $data['image_url'] ?? null,
            'is_active' => $data['is_active'],
        ]);
        $model->load('provider.providerProfile', 'category');

        return $this->toEntity($model);
    }

    public function update(int $id, array $data): Service
    {
        $model = ServiceModel::findOrFail($id);
        $merged = array_merge($model->toArray(), $data);
        $model->update($merged);
        $model = ServiceModel::with('provider.providerProfile')->find($id);
        return $this->toEntity($model);
    }

    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null)
    {
        $query = ServiceModel::query();

        // Filter
        if (isset($filters['provider_id'])) {
            $query->where('provider_id', $filters['provider_id']);
        }
        if (isset($filters['price'])) {
            $query->where('price', $filters['price']);
        }
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $paginator */
        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $paginator->getCollection()->transform(function ($model) {
            return $this->toEntity($model);
        });

        return $paginator;
    }

    public function getTopUsedServicesByClients(int $limit = 10): Collection
    {
        return ServiceModel::select(
            'services.id',
            'services.provider_id',
            'services.category_id',
            'services.name',
            'services.description',
            'services.price',
            'services.duration_minutes',
            'services.image_url',
            'services.is_active',
            DB::raw('COUNT(appointments.id) AS usage_count')
        )
        ->join('appointments', function ($join) {
            $join->on('appointments.service_id', '=', 'services.id')
                ->whereIn('appointments.status', ['confirmed', 'completed']);
            })
        ->groupBy(
            'services.id',
            'services.provider_id',
            'services.category_id',
            'services.name',
            'services.description',
            'services.price',
            'services.duration_minutes',
            'services.image_url',
            'services.is_active',
        )
        ->orderByDesc('usage_count')
        ->limit($limit)
        ->get();
    }

    private function toEntity(ServiceModel $model): Service
    {
        return new Service(
            $model->id,
            $model->provider_id,
            $model->category_id,
            $model->name,
            $model->description,
            $model->price,
            $model->duration_minutes,
            $model->image_url,
            $model->is_active,
            provider: optional($model->provider?->providerProfile)?->only(['id', 'business_name', 'business_address', 'business_phone', 'business_email']),
            category: optional($model->category)?->only(['id', 'name']),
        );
    }
}
