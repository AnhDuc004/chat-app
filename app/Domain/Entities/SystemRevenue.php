<?php

namespace App\Domain\Entities;

class SystemRevenue
{
    public function __construct(
        private int $id,
        private int $appointmentId,
        private int $providerId,
        private float $commissionAmount,
        private float $commissionRate,
        private float $appointmentAmount,
        private string $revenueDate,
        private string $createdAt,
        private string $providerFullName
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'appointment_id' => $this->appointmentId,
            'provider_id' => $this->providerId,
            'commission_amount' => $this->commissionAmount,
            'commission_rate' => $this->commissionRate,
            'appointment_amount' => $this->appointmentAmount,
            'revenue_date' => $this->revenueDate,
            'created_at' => $this->createdAt,
            'provider_full_name' => $this->providerFullName,
        ];
    }
}
