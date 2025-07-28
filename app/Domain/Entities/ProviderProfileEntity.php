<?php

namespace App\Domain\Entities;

class ProviderProfileEntity
{
    public function __construct(
        private  ?int $id,
        private  int $user_id,
        private ?array $user,
        private  string $business_name,
        private  ?string $business_description,
        private  ?string $business_address,
        private  ?string $business_phone,
        private  ?string $business_email,
        private  ?string $business_website,
        private  ?string $business_license,
        private  ?string $tax_number,
        private  ?float $commission_rate,
        private  string $status,
        private  bool $is_approved,
        private  ?\DateTime $approved_at,
        private  ?int $approved_by,
        private  bool $is_rejected,
        private  ?\DateTime $rejected_at,
        private  ?int $rejected_by,
        private  ?\DateTime $created_at,
        private  ?\DateTime $updated_at
    ) {}

    // Getter methods
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUserId(): int
    {
        return $this->user_id;
    }
    public function getUser(): array
    {
        return $this->user;
    }
    public function getBusinessName(): string
    {
        return $this->business_name;
    }
    public function getBusinessDescription(): ?string
    {
        return $this->business_description;
    }
    public function getBusinessAddress(): ?string
    {
        return $this->business_address;
    }
    public function getBusinessPhone(): ?string
    {
        return $this->business_phone;
    }
    public function getBusinessEmail(): ?string
    {
        return $this->business_email;
    }
    public function getBusinessWebsite(): ?string
    {
        return $this->business_website;
    }
    public function getBusinessLicense(): ?string
    {
        return $this->business_license;
    }
    public function getTaxNumber(): ?string
    {
        return $this->tax_number;
    }
    public function getCommissionRate(): ?float
    {
        return $this->commission_rate;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function isApproved(): bool
    {
        return $this->is_approved;
    }
    public function getApprovedAt(): ?\DateTime
    {
        return $this->approved_at;
    }
    public function getApprovedBy(): ?int
    {
        return $this->approved_by;
    }
    public function isRejected(): bool
    {
        return $this->is_rejected;
    }
    public function getRejectedAt(): ?\DateTime
    {
        return $this->rejected_at;
    }
    public function getRejectedBy(): ?int
    {
        return $this->rejected_by;
    }
    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => $this->user,
            'business_name' => $this->business_name,
            'business_description' => $this->business_description,
            'business_address' => $this->business_address,
            'business_phone' => $this->business_phone,
            'business_email' => $this->business_email,
            'business_website' => $this->business_website,
            'business_license' => $this->business_license,
            'tax_number' => $this->tax_number,
            'commission_rate' => $this->commission_rate,
            'status' => $this->status,
            'is_approved' => $this->is_approved,
            'approved_at' => $this->approved_at?->format('Y-m-d H:i:s'),
            'approved_by' => $this->approved_by,
            'is_rejected' => $this->is_rejected,
            'rejected_at' => $this->rejected_at?->format('Y-m-d H:i:s'),
            'rejected_by' => $this->rejected_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
