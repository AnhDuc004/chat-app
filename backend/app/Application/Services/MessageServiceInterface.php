<?php

namespace App\Application\Services;

interface MessageServiceInterface
{
    public function getMessagesByRoomId(int $roomId, int $perPage);
}
