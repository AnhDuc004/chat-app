<?php

namespace App\Domain\Entities;

class ChatMessageEntity
{
    public function __construct(
        private ?int $id,
        private int $conversation_id,
        private int $sender_id,
        private int $receiver_id,
        private string $message,
        private string $message_type = 'text',
        private ?string $attachment_url = null,
        private bool $is_read = false,
        private ?\DateTime $read_at = null,
        private ?\DateTime $created_at = null,
        private ?\DateTime $updated_at = null,
        private array $sender = [],
        private array $receiver = [],
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getConversationId(): int
    {
        return $this->conversation_id;
    }

    public function getSenderId(): int
    {
        return $this->sender_id;
    }

    public function getReceiverId(): int
    {
        return $this->receiver_id;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getMessageType(): string
    {
        return $this->message_type;
    }

    public function getAttachmentUrl(): ?string
    {
        return $this->attachment_url;
    }

    public function getIsRead(): bool
    {
        return $this->is_read;
    }

    public function getReadAt(): ?\DateTime
    {
        return $this->read_at;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    public function getSender(): array
    {
        return $this->sender;
    }

    public function getReceiver(): array
    {
        return $this->receiver;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'sender_id' => $this->sender_id,
            'receiver_id' => $this->receiver_id,
            'message' => $this->message,
            'message_type' => $this->message_type,
            'attachment_url' => $this->attachment_url,
            'is_read' => $this->is_read,
            'read_at' => $this->read_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'sender' => $this->sender,
            'receiver' => $this->receiver,
        ];
    }
}
