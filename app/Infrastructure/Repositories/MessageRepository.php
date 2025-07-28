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
        return MessageModel::where('room_id', $roomId)
            ->orderBy('sent_at', 'desc')
            ->paginate($perPage);
    }

    public function toEntity(MessageModel $model): MessageEntity
    {
        return new MessageEntity(
            id: $model->id,
            room_id: $model->room_id,
            user_id: $model->user_id,
            content: $model->content,
            type: $model->type,
            status: $model->status,
            metadata: $model->metadata,
            sent_at: $model->sent_at,
            created_at: $model->created_at,
            updated_at: $model->updated_at
        );
    }
}
