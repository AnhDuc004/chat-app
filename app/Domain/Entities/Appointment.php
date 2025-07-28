<?php

namespace App\Domain\Entities;

class Appointment
{
    public function __construct(
        public ?int $id,
        public int $provider_id,
        public array $provider,
        public int $client_id,
        public array $client,
        public int $service_id,
        public array $service,
        public string $appointment_date,
        public string $appointment_time,
        public string $end_time,
        public string $status,
        public ?string $notes = null,
        public ?string $provider_notes = null,
        public float $total_amount = 0,
        public float $discount_amount = 0,
        public float $commission_amount = 0,
        public string $payment_status = 'pending',
        public string $payment_method = 'stripe',
        public ?string $payment_transaction_id = null,
        public ?string $cancelled_at = null,
        public ?int $cancelled_by = null,
        public ?string $cancellation_reason = null,
        public ?int $promotion_id = null,
        public $promotionUsage = null,
        public array $review,
        public ?string $created_at = null,
        public ?string $updated_at = null
    ) {}
    public function getServiceId(): int
    {
        return $this->service_id;
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
