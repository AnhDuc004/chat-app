<?php

namespace App\Application\UseCases\Chat;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\SystemMessageServiceInterface;

class MessageUseCase
{

    public function __construct(
        private AuthServiceInterface $authService,
        private SystemMessageServiceInterface $systemMessageService
    ) {}

    public function getMessages(int $conversationId): array
    {
        $user = $this->authService->getCurrentUser();

        return $this->systemMessageService->getMessages($user->getId(), $conversationId);
    }

    public function updateMessageStatus(array $messageIds): void
    {
        $this->systemMessageService->updateMessageStatus($messageIds);
    }

    public function loadOlder(int $conversationId, string $before): array
    {
        $user = $this->authService->getCurrentUser();

        return $this->systemMessageService->loadOlder($user->getId(), $conversationId, $before);
    }

    public function sendMessage(array $data): void
    {
        $user = $this->authService->getCurrentUser();
        $data['sender_id'] = $user->getId();

        $conversation = $this->systemMessageService->getOrCreateConversation($data['sender_id'], $data['receiver_id']);

        $data['conversation_id'] = $conversation->getId();

        $message = $this->systemMessageService->createMessage($data);

        $this->systemMessageService->updateLastMessage($conversation->getId(), $message->getId(), $message->getCreatedAt());

        $this->systemMessageService->dispatchMessageEvent($message);
    }
}
