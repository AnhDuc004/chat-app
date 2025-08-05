<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\MessageEntity;
use App\Domain\Entities\UploadedFileEntity;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Helpers\DomainException;
use App\Models\Message as MessageModel;

class MessageRepository implements MessageRepositoryInterface
{
    public function save(MessageEntity $entity): MessageEntity
    {
        if ($entity->getId()) {
            $model = MessageModel::find($entity->getId());

            if (!$model) {
                null;
            }
        } else {
            $model = new MessageModel();
            $model->created_at = $entity->getCreatedAt() ?? now();
        }

        $model->room_id = $entity->getRoomId();
        $model->user_id = $entity->getUserId();
        $model->content = $entity->getContent();
        $model->type = $entity->getType();
        $model->status = $entity->getStatus();
        $model->metadata = $entity->getMetadata();
        $model->sent_at = $entity->getSentAt() ?? now();
        $model->updated_at = $entity->getUpdatedAt() ?? now();

        $model->save();


        return $this->toEntity($model);
    }


    public function getByRoomId(int $roomId, int $perPage)
    {
        return MessageModel::with(['room', 'user', 'file'])->where('room_id', $roomId)
            ->orderBy('created_at', 'asc')
            ->paginate($perPage);
    }

    public function findByIdWithRelations(int $id): ?MessageEntity
    {
        $model = MessageModel::with(['user', 'room', 'file'])->find($id);
        if (!$model) {
            return null;
        }
        return $this->toEntity($model);
    }

    public function findById(int $id): ?MessageEntity
    {
        $mess = MessageModel::find($id);
        if (!$mess) {
            return null;
        }

        return $this->toEntity($mess);
    }

    public function softDelete(int $id): bool
    {
        $message = MessageModel::find($id);
        if (!$message) {
            null;
        }

        return $message->delete();
    }

    public function update(MessageEntity $message): MessageEntity
    {
        $model = MessageModel::findOrFail($message->getId());
        $model->content = $message->getContent();
        $model->updated_at = $message->getUpdatedAt();
        $model->save();

        return $this->toEntity($model);
    }

    public function toEntity(MessageModel $model): MessageEntity
    {
        // Map file(s) nếu có
        $files = [];
        if ($model->file) {
            // Nếu là 1 file (hasOne)
            if ($model->file instanceof \Illuminate\Database\Eloquent\Model) {
                $files[] = new UploadedFileEntity(
                    $model->file->id,
                    $model->file->message_id,
                    $model->file->type,
                    $model->file->original_name,
                    $model->file->path,
                    $model->file->mime_type,
                    $model->file->uploaded_by,
                    $model->file->created_at
                );
            }
            // Nếu là nhiều file (hasMany)
            elseif ($model->file instanceof \Illuminate\Support\Collection) {
                foreach ($model->file as $fileModel) {
                    $files[] = new UploadedFileEntity(
                        $fileModel->id,
                        $fileModel->message_id,
                        $fileModel->type,
                        $fileModel->original_name,
                        $fileModel->path,
                        $fileModel->mime_type,
                        $fileModel->uploaded_by,
                        $fileModel->created_at
                    );
                }
            }
        }

        return new MessageEntity(
            $model->id,
            $model->room_id,
            $model->room ? $model->room->only(['id', 'username']) : [],
            $model->user_id,
            $model->user ? $model->user->only(['id', 'username', 'avatar']) : [],
            $model->content,
            $model->type,
            $model->status,
            $model->metadata,
            $model->sent_at,
            $model->edited_at ? $model->edited_at : null,
            $model->created_at,
            $model->updated_at,
            $files
        );
    }
}
