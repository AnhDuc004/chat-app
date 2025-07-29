<?php

namespace App\Application\UseCases\Messages;

use App\Domain\Entities\MessageEntity;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Application\Interfaces\AuthServiceInterface;
use App\Application\Services\AuthServiceInterface as ServicesAuthServiceInterface;
use App\Events\MessageSent;
use App\Models\Message;

class SendMessageUseCase
{
    public function __construct(
        private MessageRepositoryInterface $messageRepo,
        private ServicesAuthServiceInterface $authService,
    ) {}

    public function execute(array $data): MessageEntity
    {
        $user = $this->authService->getCurrentUser();

        $message = new MessageEntity(
            id: null,
            room_id: $data['room_id'],
            room: [],
            user_id: $user->getId(),
            user: [],
            content: $data['content'],
            type: $data['type'] ?? 'text',
            status: 'sent',
            metadata: $data['metadata'] ?? null,
            sent_at: new \DateTime(),
            created_at: new \DateTime(),
            updated_at: new \DateTime()
        );

        $savedMessage = $this->messageRepo->save($message);

        $fullMessage = $this->messageRepo->findByIdWithRelations($savedMessage->getId());

        event(new MessageSent($fullMessage));

        return $savedMessage;
    }
}
