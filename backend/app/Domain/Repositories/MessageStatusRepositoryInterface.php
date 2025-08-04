<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\MessageStatusEntity;

interface MessageStatusRepositoryInterface
{
    public function markAsRead(int $messageId, int $userId): MessageStatusEntity;
    public function getReadersByMessage(int $messageId): array;
}
