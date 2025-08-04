<?php

namespace App\Application\Services;

use App\Domain\Entities\MessageEntity;

interface MessageServiceInterface
{
    public function getMessagesByRoomId(int $roomId, int $perPage);
    public function updateMessage($id, array $data): MessageEntity;
    public function prepare(string $type, ?array $metadata): ?array;
}
