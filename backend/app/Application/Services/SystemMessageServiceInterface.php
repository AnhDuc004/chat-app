<?php

namespace App\Application\Services;

use App\Domain\Entities\ChatConversationEntity;
use App\Domain\Entities\ChatMessageEntity;
use DateTime;

interface SystemMessageServiceInterface
{
    public function getConversations(int $userId): array;

    public function createConversation(int $userId1, int $userId2): void;

    public function getConversationById(int $userId, int $conversationId): ?ChatConversationEntity;

    public function getMessages(int $userId, int $conversationId): array;

    public function updateMessageStatus(array $messageIds): void;

    public function loadOlder(int $userId, int $conversationId, string $before): array;

    public function getOrCreateConversation(int $userId1, int $userId2): ChatConversationEntity;

    public function createMessage(array $data): ChatMessageEntity;

    public function updateLastMessage(int $conversationId, int $lastMessageId, DateTime $lastMessageAt): void;

    public function dispatchMessageEvent(ChatMessageEntity $message): void;
}
