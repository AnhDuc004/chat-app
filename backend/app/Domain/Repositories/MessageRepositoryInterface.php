<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\MessageEntity;

interface MessageRepositoryInterface
{
    public function save(MessageEntity $message): MessageEntity;

    public function getByRoomId(int $roomId, int $perPage);

    public function findByIdWithRelations(int $id): ?MessageEntity;

    public function softDelete(int $id): bool;

    public function update(MessageEntity $message): MessageEntity;

    public function findById(int $id): ?MessageEntity;
}
