<?php

namespace App\Domain\Entities;

class ReviewEntity
{
    public function __construct(
        private ?int $id,
        private int $appointment_id,
        private int $client_id,
        private int $provider_id,
        private int $service_id,
        private int $rating,
        private ?string $comment,
        private bool $is_anonymous,
        private ?\DateTime $created_at = null,
        private ?array $appointment = null,
        private ?array $client = null,
        private ?array $provider = null,
        private ?array $service = null,

    ) {
        $this->appointment = $appointment;
        $this->client = $client;
        $this->provider = $provider;
        $this->service = $service;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAppointmentId()
    {
        return $this->appointment_id;
    }

    public function getClientId()
    {
        return $this->client_id;
    }

    public function getClient()
    {
        return $this->client;
    }

    public function getProviderId()
    {
        return $this->provider_id;
    }

    public function getServiceId()
    {
        return $this->service_id;
    }

    public function getRating()
    {
        return $this->rating;
    }

    public function getComment()
    {
        return $this->comment;
    }

    public function getIsAnonymous()
    {
        return $this->is_anonymous;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'appointment' => $this->appointment,
            'client' => $this->client,
            'provider' => $this->provider,
            'service' => $this->service,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'is_anonymous' => $this->is_anonymous,
            'created_at' => $this->created_at?->format('Y-m-d\TH:i:s')
        ];
    }
}
