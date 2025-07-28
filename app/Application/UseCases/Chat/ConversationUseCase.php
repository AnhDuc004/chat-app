<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\SystemMessageServiceInterface;
use App\Domain\Entities\ChatConversationEntity;
use App\Helpers\DomainException;

class ConversationUseCase
{
    public function __construct(
        private SystemMessageServiceInterface $systemMessageService,
        private AuthServiceInterface $authService
    ) {}

    public function getConversations(): array
    {
        $user = $this->authService->getCurrentUser();

        return $this->systemMessageService->getConversations($user->getId());
    }

    public function createConversation(int $receiverId): array
    {
        $user = $this->authService->getCurrentUser();
        $authId = $user->getId();

        if ($receiverId === $authId) {
            throw new DomainException('You cannot create a conversation with yourself', 400);
        }

        $conversation = $this->systemMessageService->getOrCreateConversation($authId, $receiverId);

        return $conversation->toArray();
    }

    public function getConversationById(int $conversationId): array
    {
        $user = $this->authService->getCurrentUser();

        $conversation = $this->systemMessageService->getConversationById($user->getId(), $conversationId);

        if (!$conversation) {
            throw new DomainException('Conversation not found', 404);
        }

        return $conversation->toArray();
    }
}
