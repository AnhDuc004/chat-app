<?php

namespace App\Infrastructure\Repositories;

use App\Models\UserPresence;
use App\Domain\Entities\PresenceEntity;
use App\Domain\Repositories\PresenceRepositoryInterface;

class PresenceRepository implements PresenceRepositoryInterface
{
    public function updatePresence(PresenceEntity $presence): PresenceEntity
    {
        $model = UserPresence::updateOrCreate(
            ['user_id' => $presence->getUserId()],
            [
                'status' => $presence->getStatus(),
                'custom_message' => $presence->getCustomMessage(),
                'last_seen' => $presence->getLastSeen(),
            ]
        );

        return $this->toEntity($model);
    }

    public function getPresenceByUserId(int $userId): ?PresenceEntity
    {
        $model = UserPresence::where('user_id', $userId)->first();
        return $this->toEntity($model);
    }

    public function getAllUserPresence(): array
    {
        return UserPresence::all()
            ->map(fn($m) => $this->toEntity($m))
            ->toArray();
    }

    private function toEntity(UserPresence $model): PresenceEntity
    {
        return new PresenceEntity(
            userId: $model->user_id,
            status: $model->status,
            customMessage: $model->custom_message,
            lastSeen: $model->last_seen
        );
    }
}
