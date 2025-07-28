<?php

namespace App\Infrastructure\Services;

use App\Application\Services\SystemMessageServiceInterface;
use App\Domain\Entities\ChatConversationEntity;
use App\Domain\Entities\ChatMessageEntity;
use App\Domain\Repositories\ChatConversationRepositoryInterface;
use App\Domain\Repositories\ChatMessageRepositoryInterface;
use App\Events\MessageSent;
use DateTime;

class SystemMessageService implements SystemMessageServiceInterface
{
    public function __construct(
        private ChatConversationRepositoryInterface $conversationRepo,
        private ChatMessageRepositoryInterface $messageRepo
    ) {}

    public function getConversations(int $userId): array
    {
        return $this->conversationRepo->getConversations($userId);
    }

    public function createConversation(int $userId1, int $userId2): void
    {
        $this->conversationRepo->createConversation($userId1, $userId2);
    }

    public function getConversationById(int $userId, int $conversationId): ?ChatConversationEntity
    {
        return $this->conversationRepo->getConversationById($userId, $conversationId);
    }

    public function getMessages(int $userId, int $conversationId): array
    {
        return $this->messageRepo->getMessages($userId, $conversationId);
    }

    public function updateMessageStatus(array $messageIds): void
    {
        $this->messageRepo->updateMessageStatus($messageIds);
    }

    public function loadOlder(int $userId, int $conversationId, string $before): array
    {
        return $this->messageRepo->loadOlder($userId, $conversationId, $before);
    }

    public function getOrCreateConversation(int $userId1, int $userId2): ChatConversationEntity
    {
        return $this->conversationRepo->getOrCreateConversation($userId1, $userId2);
    }

    public function createMessage(array $data): ChatMessageEntity
    {
        return $this->messageRepo->createMessage($data);
    }

    public function updateLastMessage(int $conversationId, int $lastMessageId, DateTime $lastMessageAt): void
    {
        $this->conversationRepo->updateLastMessage($conversationId, $lastMessageId, $lastMessageAt);
    }

    public function dispatchMessageEvent(ChatMessageEntity $message): void
    {
        broadcast(new MessageSent($message));
    }
}
