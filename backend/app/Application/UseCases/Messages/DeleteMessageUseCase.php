<?php

namespace App\Application\UseCases\Messages;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Helpers\DomainException;


class DeleteMessageUseCase
{
    public function __construct(
        private MessageRepositoryInterface $messageRepo,
        private AuthServiceInterface $authService
    ) {}

    public function execute(int|string $messageId): bool
    {
        $message = $this->messageRepo->findByIdWithRelations($messageId);

        if (!$message) {
            throw new DomainException('Message not found', 404);
        }

        if ($message->getUserId() !== $this->authService->getCurrentUser()->getId()) {
            throw new DomainException('You are not the sender', 403);
        }

        return $this->messageRepo->softDelete($messageId);
    }
}
