<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\NotificationEntity;
use App\Domain\Repositories\NotificationRepositoryInterface;
use App\Models\Notification;

class NotificationRepository implements NotificationRepositoryInterface
{

    public function getNotis(int $userId): array
    {
        $models = Notification::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return $models->map(fn($model) => $this->toEntity($model)->toArray())->all();
    }

    public function createNotification(array $data): NotificationEntity
    {
        $model = Notification::create([
            'user_id'         => $data['user_id'],
            'type'            => $data['type'],
            'title'           => $data['title'],
            'message'         => $data['message'],
            'data'            => $data['data'] ?? null,
            'is_read'         => $data['is_read'] ?? false,
            'sent_via_email'  => $data['sent_via_email'] ?? false,
            'email_sent_at'   => $data['email_sent_at'] ?? null,
            'created_at'      => $data['created_at'] ?? now(),
        ]);

        return $this->toEntity($model);
    }

    private function toEntity(Notification $model): NotificationEntity
    {
        return new NotificationEntity(
            userId: $model->user_id,
            type: $model->type,
            title: $model->title,
            message: $model->message,
            data: $model->data ?? [],
            isRead: $model->is_read,
            sentViaEmail: $model->sent_via_email,
            emailSentAt: $model->email_sent_at,
            createdAt: $model->created_at,
            id: $model->id
        );
    }
}
