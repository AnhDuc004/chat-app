<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\NotificationEntity;

interface NotificationRepositoryInterface
{
    public function createNotification(array $data): NotificationEntity;

    public function getNotis(int $userId): array;
}
