<?php

namespace App\Application\UseCases\Messages;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Helpers\DomainException;
use Illuminate\Support\Facades\Log;

class UpdateMessageUseCase
{
    public function __construct(
        protected MessageRepositoryInterface $messageRepo,
        protected AuthServiceInterface $authService,
    ) {}

    public function execute(array $data): void
    {
        $user = $this->authService->getCurrentUser();
        $message = $this->messageRepo->findById($data['id']);
        Log::info("mess", $message->toArray());

        if ($message->getUserId() !== $user->getId()) {
            throw new DomainException('You are not the sender.');
        }

        $message->setContent($data['content']);
        $message->setEditedAt(new \DateTime());
        $message->setUpdatedAt(new \DateTime());

        $this->messageRepo->save($message);
    }
}
