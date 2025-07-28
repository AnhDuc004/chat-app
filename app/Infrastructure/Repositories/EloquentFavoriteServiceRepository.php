<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\FavoriteServiceEntity;
use App\Domain\Repositories\FavoriteRepositoryInterface;
use App\Models\FavoriteService;
use Illuminate\Support\Facades\Auth;

class EloquentFavoriteServiceRepository implements FavoriteRepositoryInterface
{
    public function remove(int $clientId, int $serviceId): bool
    {
        return FavoriteService::where('client_id', $clientId)
            ->where('service_id', $serviceId)
            ->delete() > 0;
    }


    public function getFavoritesByClient(int $clientId): array
    {
        $models = FavoriteService::with(['service', 'client'])
            ->where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function add(int $clientId, int $serviceId): FavoriteServiceEntity
    {
        $model = FavoriteService::create([
            'client_id' => $clientId,
            'service_id' => $serviceId,
        ]);

        $model->load(['service', 'client']);

        return $this->toEntity($model);
    }

    public function exists(int $clientId, int $serviceId): bool
    {
        return FavoriteService::where('client_id', $clientId)
            ->where('service_id', $serviceId)
            ->exists();
    }


    private function toEntity(FavoriteService $model): FavoriteServiceEntity
    {
        return new FavoriteServiceEntity(
            id: $model->id,
            client_id: $model->client_id,
            client: $model->client->only(['id', 'first_name', 'last_name', 'email']),
            service_id: $model->service_id,
            service: $model->service->only(['id', 'name', 'price', 'duration_minutes']),
            image_url: $model->service->image_url,
            created_at: $model->created_at ? new \DateTime($model->created_at) : null,
            service_name: $model->service->name ?? null
        );
    }
}
