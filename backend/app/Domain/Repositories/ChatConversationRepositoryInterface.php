<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ChatConversationEntity;
use DateTime;

interface ChatConversationRepositoryInterface
{
    public function getConversations(int $userId): array;

    public function createConversation(int $userId1, int $userId2): void;

    public function getConversationById(int $userId, int $conversationId): ?ChatConversationEntity;

    public function getOrCreateConversation(int $userId1, int $userId2): ChatConversationEntity;

    public function updateLastMessage(int $conversationId, int $lastMessageId, DateTime $lastMessageAt): void;
}
