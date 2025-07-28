<?php

namespace App\Infrastructure\Services;

use App\Application\Services\ReviewServiceInterface;
use App\Domain\Entities\ReviewEntity;

class ReviewService implements ReviewServiceInterface
{
    public function buildReviewEntityFromData(array $data): ReviewEntity
    {
        return new ReviewEntity(
            id: $data['id'] ?? null,
            appointment_id: $data['appointment_id'],
            client_id: $data['client_id'],
            provider_id: $data['provider_id'],
            service_id: $data['service_id'],
            rating: $data['rating'],
            comment: $data['comment'] ?? null,
            is_anonymous: $data['is_anonymous'] ?? false
        );
    }
}
