<?php

namespace App\Infrastructure\Services;

use App\Application\Services\MessageServiceInterface;
use App\Domain\Entities\MessageEntity;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Helpers\DomainException;
use App\Models\Message;

class MessageService implements MessageServiceInterface
{
    public function __construct(private MessageRepositoryInterface $messageRepository) {}

    public function getMessagesByRoomId(int $roomId, int $perPage)
    {
        return $this->messageRepository->getByRoomId($roomId, $perPage);
    }

    public function updateMessage($id, array $data): MessageEntity
    {
        $message = $this->messageRepository->findById($id);
        $message->setContent($data['content']);
        $message->setUpdatedAt(now());
        return $this->messageRepository->update($message);
    }

    public function prepare(string $type, ?array $metadata): ?array
    {
        switch ($type) {
            case 'image':
                if (!isset($metadata['url'], $metadata['width'], $metadata['height'])) {
                    throw new DomainException("Image metadata must include url, width, height.");
                }
                return $metadata;

            case 'video':
                if (!isset($metadata['url'], $metadata['duration'])) {
                    throw new DomainException("Video metadata must include url, duration.");
                }
                return $metadata;

            case 'file':
                if (!isset($metadata['url'], $metadata['name'], $metadata['size'])) {
                    throw new DomainException("File metadata must include url, name, size.");
                }
                return $metadata;

            case 'emoji':
                if (!isset($metadata['emoji'])) {
                    throw new DomainException("Emoji metadata must include emoji.");
                }
                return $metadata;

            case 'text':
            default:
                return null;
        }
    }
}
