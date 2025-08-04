<?php

namespace App\Application\UseCases\Messages;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\MessageStatusRepositoryInterface;
use App\Events\MessageRead;

class MarkMessageAsReadUseCase
{
    public function __construct(
        private MessageStatusRepositoryInterface $messageStatusRepo,
        private AuthServiceInterface $authService
    ) {}

    public function execute(int $messageId)
    {
        $userId = $this->authService->getCurrentUser()->getId();
        broadcast(new MessageRead($messageId, $userId))->toOthers();

        return $this->messageStatusRepo->markAsRead($messageId, $userId);
    }
}
