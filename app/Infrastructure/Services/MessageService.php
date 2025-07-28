<?php

namespace App\Infrastructure\Services;

use App\Application\Services\MessageServiceInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Models\Message;

class MessageService implements MessageServiceInterface
{
    public function __construct(private MessageRepositoryInterface $messageRepository) {}

    public function getMessagesByRoomId(int $roomId, int $perPage)
    {
        return $this->messageRepository->getByRoomId($roomId, $perPage);
    }
}
