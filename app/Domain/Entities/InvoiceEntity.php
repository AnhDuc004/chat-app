<?php 

namespace App\Domain\Entities;

class InvoiceEntity
{
    public function __construct(
        private ?int $id,
        private int $invoice_id,
        private int $appointment_id,
        private string $service_name,
        private \DateTime $appointment_date,
        private float $amount,
        private float $commission_rate,
        private float $commission_amount,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInvoiceId(): int
    {
        return $this->invoice_id;
    }

    public function getAppointmentId(): int
    {
        return $this->appointment_id;
    }

    public function getServiceName(): string
    {
        return $this->service_name;
    }

    public function getAppointmentDate(): \DateTime
    {
        return $this->appointment_date;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCommissionRate(): float
    {
        return $this->commission_rate;
    }

    public function getCommissionAmount(): float
    {
        return $this->commission_amount;
    }

    public  function toArray(): array
    {
        return [
            'id' => $this->id,
            'invoice_id' => $this->invoice_id,
            'appointment_id' => $this->appointment_id,
            'service_name' => $this->service_name,
            'appointment_date' => $this->appointment_date,
            'amount' => $this->amount,
            'commission_rate' => $this->commission_rate,
            'commission_amount' => $this->commission_amount,
        ];
    }
}
