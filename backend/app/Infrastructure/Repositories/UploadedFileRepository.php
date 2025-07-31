<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\UploadedFileEntity;
use App\Domain\Repositories\UploadedFileRepositoryInterface;
use App\Models\UploadedFile;

class UploadedFileRepository implements UploadedFileRepositoryInterface
{
    public function store(array $data): UploadedFileEntity
    {
        $file = UploadedFile::create($data);
        return new UploadedFileEntity(
            $file->id,
            $file->message_id,
            $file->type,
            $file->original_name,
            $file->path,
            $file->mime_type,
            $file->uploaded_by,
            $file->created_at
        );
    }

    public function findById(int $id): ?UploadedFileEntity
    {
        $file = UploadedFile::find($id);
        return $file ? new UploadedFileEntity(
            $file->id,
            $file->message_id,
            $file->type,
            $file->original_name,
            $file->path,
            $file->mime_type,
            $file->uploaded_by,
            $file->created_at
        ) : null;
    }

    public function updateMessageId(int $fileId, int $messageId): bool
    {
        $updated = UploadedFile::where('id', $fileId)
            ->whereNull('message_id')
            ->update(['message_id' => $messageId]);

        return $updated > 0;
    }
}
