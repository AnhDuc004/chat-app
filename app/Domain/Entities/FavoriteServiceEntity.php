<?php

namespace App\Domain\Entities;

class FavoriteServiceEntity
{
    public function __construct(
        private ?int $id,
        private ?int $client_id,
        private array $client,
        private ?int $service_id,
        private array $service,
        private ?string $image_url,
        private ?\DateTime $created_at = null,
        private ?string $service_name = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    public function getClient(): array
    {
        return $this->client;
    }

    public function getServiceId(): ?int
    {
        return $this->service_id;
    }

    public function getService(): array
    {
        return $this->service;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function getImageUrl(): ?string
    {
        return $this->image_url;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'client' => $this->client,
            'service_id' => $this->service_id,
            'service' => $this->service,
            'service_name' => $this->service_name,
            'image_url' => $this->image_url ? asset('storage/services/' . $this->image_url) : null,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
