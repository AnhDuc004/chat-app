<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\MessageEntity;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Models\Message as MessageModel;

class MessageRepository implements MessageRepositoryInterface
{
    public function save(MessageEntity $entity): MessageEntity
    {
        $model = new MessageModel();

        $model->room_id = $entity->getRoomId();
        $model->user_id = $entity->getUserId();
        $model->content = $entity->getContent();
        $model->type = $entity->getType();
        $model->status = $entity->getStatus();
        $model->metadata = $entity->getMetadata();
        $model->sent_at = $entity->getSentAt() ?? now();
        $model->created_at = $entity->getCreatedAt() ?? now();
        $model->updated_at = $entity->getUpdatedAt() ?? now();

        $model->save();

        return $this->toEntity($model);
    }

    public function getByRoomId(int $roomId, int $perPage)
    {
        return MessageModel::with(['room', 'user'])->where('room_id', $roomId)
            ->orderBy('created_at', 'asc')
            ->paginate($perPage);
    }

    public function findByIdWithRelations(int $id): MessageEntity
    {
        $model = MessageModel::with(['user', 'room'])->findOrFail($id);
        return $this->toEntity($model);
    }

    public function toEntity(MessageModel $model): MessageEntity
    {
        return new MessageEntity(
            $model->id,
            $model->room_id,
            $model->room ? $model->room->only(['id', 'name']) : [],
            $model->user_id,
            $model->user ? $model->user->only(['id', 'name', 'avatar']) : [],
            $model->content,
            $model->type,
            $model->status,
            $model->metadata,
            $model->sent_at,
            $model->created_at,
            $model->updated_at,
        );
    }
}
