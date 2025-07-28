<?php

namespace App\Domain\Entities;

class PromotionUsageEntity
{
    public function __construct(
        private ?int $id,
        private int $promotion_id,
        private ?array $promotion,
        private int $appointment_id,
        private ?array $appointment,
        private int $client_id,
        private ?array $client,
        private float $discount_amount,
        private ?\DateTime $created_at = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getPromotionId(): int
    {
        return $this->promotion_id;
    }
    public function getPromotion(): ?array
    {
        return $this->promotion;
    }
    public function getAppointmentId(): int
    {
        return $this->appointment_id;
    }
    public function getAppointment(): ?array
    {
        return $this->appointment;
    }
    public function getClientId(): int
    {
        return $this->client_id;
    }
    public function getClient(): ?array
    {
        return $this->client;
    }
    public function getDiscountAmount(): float
    {
        return $this->discount_amount;
    }
    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'promotion_id' => $this->promotion_id,
            'promotion' => $this->promotion,
            'appointment_id' => $this->appointment_id,
            'appointment' => $this->appointment,
            'client_id' => $this->client_id,
            'client' => $this->client,
            'discount_amount' => $this->discount_amount,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
