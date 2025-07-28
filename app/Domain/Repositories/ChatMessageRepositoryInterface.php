<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ChatMessageEntity;

interface ChatMessageRepositoryInterface
{
    public function getMessages(int $userId, int $conversationId): array;

    public function loadOlder(int $userId, int $conversationId, string $before): array;

    public function updateMessageStatus(array $messageIds): void;

    public function createMessage(array $data): ChatMessageEntity;
}
