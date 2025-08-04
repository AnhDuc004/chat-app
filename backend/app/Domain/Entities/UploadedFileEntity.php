<?php

namespace App\Domain\Entities;

class UploadedFileEntity
{
    public function __construct(
        public ?int $id,
        public ?int $messageId,
        public string $type,
        public string $originalName,
        public string $path,
        public string $mimeType,
        public int $uploadedBy,
        public ?\DateTime $createdAt = null,
    ) {}

    public function getUrl(): string
    {
        return url('storage/' . $this->path);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'message_id' => $this->messageId,
            'type' => $this->type,
            'original_name' => $this->originalName,
            'path' => $this->path,
            'mime_type' => $this->mimeType,
            'uploaded_by' => $this->uploadedBy,
            'created_at' => $this->createdAt?->format('Y-m-d H:i:s'),
            'url' => $this->getUrl(),
        ];
    }
}
