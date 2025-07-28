<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\ProviderScheduleEntity;
use App\Domain\Repositories\ProviderScheduleRepositoryInterface;
use App\Models\ProviderSchedule;

class EloquentProviderScheduleRepository implements ProviderScheduleRepositoryInterface
{
    public function getAll(): array
    {
        return ProviderSchedule::all()->map(fn($s) => $this->toEntity($s))->toArray();
    }

    public function getById(int $id): ?ProviderScheduleEntity
    {
        $model = ProviderSchedule::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function create(array $data): ProviderScheduleEntity
    {
        $model = ProviderSchedule::create($data);
        return $this->toEntity($model);
    }

    public function update(int $id, array $data): ProviderScheduleEntity
    {
        $model = ProviderSchedule::find($id);

        if (!$model) {
            null;
        }

        $data = $model->update($data);

        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return ProviderSchedule::destroy($id) > 0;
    }

    public function getByProviderAndDayOfWeek(int $providerId, int $dayOfWeek): ?ProviderScheduleEntity
    {
        $model = ProviderSchedule::where('provider_id', $providerId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', 1)
            ->first();

        return $model ? $this->toEntity($model) : null;
    }


    private function toEntity(ProviderSchedule $model): ProviderScheduleEntity
    {
        return new ProviderScheduleEntity(
            id: $model->id,
            provider: optional($model->provider?->providerProfile)?->only(['id', 'business_name']),
            provider_id: $model->provider_id,
            day_of_week: $model->day_of_week,
            start_time: $model->start_time?->format('H:i'),
            end_time: $model->end_time?->format('H:i'),
            break_start_time: optional($model->break_start_time)?->format('H:i'),
            break_end_time: optional($model->break_end_time)?->format('H:i'),
            is_active: $model->is_active
        );
    }
}
