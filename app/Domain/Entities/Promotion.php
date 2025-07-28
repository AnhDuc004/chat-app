<?php

namespace App\Domain\Entities;

use DateTime;

class Promotion
{
    public function __construct(
        private ?int $id,
        private ?int $providerId,
        private string $code,
        private string $name,
        private ?string $description,
        private string $discountType,
        private float $discountValue,
        private float $minOrderAmount,
        private ?float $maxDiscountAmount = null,
        private ?int $usageLimit = null,
        private int $usedCount = 0,
        private DateTime $startDate,
        private DateTime $endDate,
        private bool $isActive = true,
        private array $provider,
    ) {}

    // GETTERS
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getProviderId(): ?int
    {
        return $this->providerId;
    }
    public function getProvider(): array
    {
        return $this->provider;
    }
    public function getCode(): string
    {
        return $this->code;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function getDiscountType(): string
    {
        return $this->discountType;
    }
    public function getDiscountValue(): float
    {
        return $this->discountValue;
    }
    public function getMinOrderAmount(): float
    {
        return $this->minOrderAmount;
    }
    public function getMaxDiscountAmount(): ?float
    {
        return $this->maxDiscountAmount;
    }
    public function getUsageLimit(): ?int
    {
        return $this->usageLimit;
    }
    public function getUsedCount(): int
    {
        return $this->usedCount;
    }
    public function getStartDate(): DateTime
    {
        return $this->startDate;
    }
    public function getEndDate(): DateTime
    {
        return $this->endDate;
    }
    public function isActive(): bool
    {
        return $this->isActive;
    }


    // SETTERS
    public function setProviderId(int $providerId): void
    {
        $this->providerId = $providerId;
    }
    public function setCode(string $code): void
    {
        $this->code = $code;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
    public function setDiscountType(string $discountType): void
    {
        $this->discountType = $discountType;
    }
    public function setDiscountValue(float $discountValue): void
    {
        $this->discountValue = $discountValue;
    }
    public function setMinOrderAmount(float $minOrderAmount): void
    {
        $this->minOrderAmount = $minOrderAmount;
    }
    public function setMaxDiscountAmount(?float $maxDiscountAmount): void
    {
        $this->maxDiscountAmount = $maxDiscountAmount;
    }
    public function setUsageLimit(?int $usageLimit): void
    {
        $this->usageLimit = $usageLimit;
    }
    public function setUsedCount(int $usedCount): void
    {
        $this->usedCount = $usedCount;
    }
    public function setStartDate(DateTime $startDate): void
    {
        $this->startDate = $startDate;
    }
    public function setEndDate(DateTime $endDate): void
    {
        $this->endDate = $endDate;
    }
    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    // toArray
    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'provider_id' => $this->getProviderId(),
            'provider_name' => $this->getProvider(),
            'code' => $this->getCode(),
            'name' => $this->getName(),
            'description' => $this->getDescription(),
            'discount_type' => $this->getDiscountType(),
            'discount_value' => $this->getDiscountValue(),
            'min_order_amount' => $this->getMinOrderAmount(),
            'max_discount_amount' => $this->getMaxDiscountAmount(),
            'usage_limit' => $this->getUsageLimit(),
            'used_count' => $this->getUsedCount(),
            'start_date' => $this->getStartDate()->format('Y-m-d'),
            'end_date' => $this->getEndDate()->format('Y-m-d'),
            'is_active' => $this->isActive(),
        ];
    }
}
