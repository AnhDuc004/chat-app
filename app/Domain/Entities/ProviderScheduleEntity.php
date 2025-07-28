<?php

namespace App\Domain\Entities;

class ProviderScheduleEntity
{
    public function __construct(
        private ?int $id,
        private int $provider_id,
        private array $provider,
        private int $day_of_week,
        private string $start_time,
        private string $end_time,
        private ?string $break_start_time,
        private ?string $break_end_time,
        private bool $is_active = true,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProviderId(): int
    {
        return $this->provider_id;
    }

    public function getProvider(): array
    {
        return $this->provider;
    }


    public function getDayOfWeek(): int
    {
        return $this->day_of_week;
    }

    public function getStartTime(): string
    {
        return $this->start_time;
    }

    public function getEndTime(): string
    {
        return $this->end_time;
    }

    public function getBreakStartTime(): ?string
    {
        return $this->break_start_time;
    }

    public function getBreakEndTime(): ?string
    {
        return $this->break_end_time;
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider,
            'day_of_week' => $this->day_of_week,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'break_start_time' => $this->break_start_time,
            'break_end_time' => $this->break_end_time,
            'is_active' => $this->is_active,
        ];
    }
}
