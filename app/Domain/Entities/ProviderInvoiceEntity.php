<?php

namespace App\Domain\Entities;

class ProviderInvoiceEntity
{

    public function __construct(
        private ?int $id,
        private int $providerId,
        private string $invoiceNumber,
        private string $invoiceDate,
        private string $dueDate,
        private string $periodStart,
        private string $periodEnd,
        private int $totalAppointments,
        private float $grossRevenue,
        private float $commissionAmount,
        private float $netAmount,
        private string $status = 'draft',
        private ?string $paidAt = null,
        private ?array $provider = null,
    ) {}


    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getProviderId(): int
    {
        return $this->providerId;
    }
    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }
    public function getInvoiceDate(): string
    {
        return $this->invoiceDate;
    }
    public function getDueDate(): string
    {
        return $this->dueDate;
    }
    public function getPeriodStart(): string
    {
        return $this->periodStart;
    }
    public function getPeriodEnd(): string
    {
        return $this->periodEnd;
    }
    public function getTotalAppointments(): int
    {
        return $this->totalAppointments;
    }
    public function getGrossRevenue(): float
    {
        return $this->grossRevenue;
    }
    public function getCommissionAmount(): float
    {
        return $this->commissionAmount;
    }
    public function getNetAmount(): float
    {
        return $this->netAmount;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getPaidAt(): ?string
    {
        return $this->paidAt;
    }

    // Setters
    public function setProviderId(int $providerId): void
    {
        $this->providerId = $providerId;
    }
    public function setInvoiceNumber(string $invoiceNumber): void
    {
        $this->invoiceNumber = $invoiceNumber;
    }
    public function setInvoiceDate(string $invoiceDate): void
    {
        $this->invoiceDate = $invoiceDate;
    }
    public function setDueDate(string $dueDate): void
    {
        $this->dueDate = $dueDate;
    }
    public function setPeriodStart(string $periodStart): void
    {
        $this->periodStart = $periodStart;
    }
    public function setPeriodEnd(string $periodEnd): void
    {
        $this->periodEnd = $periodEnd;
    }
    public function setTotalAppointments(int $totalAppointments): void
    {
        $this->totalAppointments = $totalAppointments;
    }
    public function setGrossRevenue(float $grossRevenue): void
    {
        $this->grossRevenue = $grossRevenue;
    }
    public function setCommissionAmount(float $commissionAmount): void
    {
        $this->commissionAmount = $commissionAmount;
    }
    public function setNetAmount(float $netAmount): void
    {
        $this->netAmount = $netAmount;
    }
    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
    public function setPaidAt(?string $paidAt): void
    {
        $this->paidAt = $paidAt;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider ?
                [
                    'id' => $this->provider['id'] ?? null,
                    'business_name' => $this->provider['business_name'] ?? null,
                    'business_address' => $this->provider['business_address'] ?? null,
                    'business_phone' => $this->provider['business_phone'] ?? null,
                    'business_email' => $this->provider['business_email'] ?? null,
                ] : null,
            'invoice_number' => $this->invoiceNumber,
            'invoice_date' => $this->invoiceDate,
            'due_date' => $this->dueDate,
            'period_start' => $this->periodStart,
            'period_end' => $this->periodEnd,
            'total_appointments' => $this->totalAppointments,
            'gross_revenue' => $this->grossRevenue,
            'commission_amount' => $this->commissionAmount,
            'net_amount' => $this->netAmount,
            'status' => $this->status,
            'paid_at' => $this->paidAt,
        ];
    }
}
