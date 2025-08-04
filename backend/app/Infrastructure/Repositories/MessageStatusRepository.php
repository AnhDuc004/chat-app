<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\MessageStatusEntity;
use App\Domain\Repositories\MessageStatusRepositoryInterface;
use App\Models\MessageStatus;

class MessageStatusRepository implements MessageStatusRepositoryInterface
{
    public function markAsRead(int $messageId, int $userId): MessageStatusEntity
    {
        $status = MessageStatus::updateOrCreate(
            ['message_id' => $messageId, 'user_id' => $userId],
            ['status' => 'read', 'read_at' => now()]
        );

        return new MessageStatusEntity(
            $status->message_id,
            $status->user_id,
            $status->status,
            $status->read_at?->toDateTimeString()
        );
    }

    public function getReadersByMessage(int $messageId): array
    {
        return MessageStatus::with('user')
            ->where('message_id', $messageId)
            ->whereNotNull('read_at')
            ->get()
            ->map(fn($status) => [
                'user_id' => $status->user_id,
                'username' => $status->user->username ?? '',
                'avatar' => $status->user->avatar
                    ? url('storage/avatar/' . $status->user->avatar)
                    : null
            ])
            ->toArray();
    }
}
