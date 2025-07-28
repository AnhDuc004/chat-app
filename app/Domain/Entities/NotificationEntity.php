<?php

namespace App\Domain\Entities;

class NotificationEntity
{
    public function __construct(
        private int $userId,
        private string $type,
        private string $title,
        private string $message,
        private array $data = [],
        private bool $isRead = false,
        private bool $sentViaEmail = false,
        private ?\DateTime $emailSentAt = null,
        private ?\DateTime $createdAt = null,
        private ?int $id = null,
    ) {
        $this->createdAt ??= new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUserId(): int
    {
        return $this->userId;
    }
    public function getType(): string
    {
        return $this->type;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getMessage(): string
    {
        return $this->message;
    }
    public function getData(): array
    {
        return $this->data;
    }
    public function isRead(): bool
    {
        return $this->isRead;
    }
    public function isSentViaEmail(): bool
    {
        return $this->sentViaEmail;
    }
    public function getEmailSentAt(): ?\DateTime
    {
        return $this->emailSentAt;
    }
    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'user_id' => $this->getUserId(),
            'type' => $this->getType(),
            'title' => $this->getTitle(),
            'message' => $this->getMessage(),
            'data' => $this->getData(),
            'is_read' => $this->isRead(),
            'sent_via_email' => $this->isSentViaEmail(),
            'email_sent_at' => optional($this->getEmailSentAt())?->format('Y-m-d H:i:s'),
            'created_at' => $this->getCreatedAt()->format('Y-m-d H:i:s'),
        ];
    }
}
