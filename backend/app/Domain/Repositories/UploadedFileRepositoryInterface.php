<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\UploadedFileEntity;

interface UploadedFileRepositoryInterface
{
    public function store(array $data): UploadedFileEntity;
    public function findById(int $id): ?UploadedFileEntity;
    public function updateMessageId(int $fileId, int $messageId): bool;
}
