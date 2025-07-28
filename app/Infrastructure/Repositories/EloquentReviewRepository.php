<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\ReviewEntity;
use App\Domain\Repositories\ReviewRepositoryInterface;
use App\Models\Review;

class EloquentReviewRepository implements ReviewRepositoryInterface
{
    public function getAll(int $serviceId): array
    {
        $reviews = Review::with(['service', 'client', 'provider'])->where('service_id', $serviceId)->get();

        return $reviews->map(fn(Review $review) => $this->toEntity($review))->all();
    }

    public function getAllForProvider(int $providerId): array
    {
        $reviews = Review::with(['service', 'client', 'provider'])
            ->where('provider_id', $providerId)
            ->get();

        return $reviews->map(fn(Review $review) => $this->toEntity($review))->all();
    }

    public function getById(int $id): ?ReviewEntity
    {
        $review = Review::with(['service', 'client', 'provider'])->find($id);
        if (!$review) {
            return null;
        }
        return $this->toEntity($review);
    }

    public function create(ReviewEntity $entity): ReviewEntity
    {
        $review = Review::create([
            'appointment_id' => $entity->getAppointmentId(),
            'client_id' => $entity->getClientId(),
            'provider_id' => $entity->getProviderId(),
            'service_id' => $entity->getServiceId(),
            'rating' => $entity->getRating(),
            'comment' => $entity->getComment(),
            'is_anonymous' => $entity->getIsAnonymous(),
        ]);

        $review->load(['service', 'client', 'provider']);

        return $this->toEntity($review);
    }

    public function update(int $id, ReviewEntity $entity): ReviewEntity
    {
        $review = Review::findOrFail($id);
        $review->update([
            'appointment_id' => $entity->getAppointmentId(),
            'client_id' => $entity->getClientId(),
            'provider_id' => $entity->getProviderId(),
            'service_id' => $entity->getServiceId(),
            'rating' => $entity->getRating(),
            'comment' => $entity->getComment(),
            'is_anonymous' => $entity->getIsAnonymous(),
        ]);

        $review->load(['service', 'client', 'provider']);

        return $this->toEntity($review);
    }

    public function delete(int $id): bool
    {
        return Review::destroy($id) > 0;
    }

    public function findByAppointmentId(int $appointmentId): ?ReviewEntity
    {
        $model = Review::where('appointment_id', $appointmentId)->first();
        return $model ? $this->toEntity($model) : null;
    }


    public function toEntity(Review $review): ReviewEntity
    {
        $client = null;
        if (!$review->is_anonymous) {
            $client = optional($review->client)?->only(['id', 'first_name', 'last_name', 'email']);
        }

        return new ReviewEntity(
            id: $review->id,
            appointment_id: $review->appointment_id,
            appointment: optional($review->appointment)?->toArray(),
            client_id: $review->client_id,
            client: $client,
            provider_id: $review->provider_id,
            provider: optional($review->provider)?->only(['id', 'business_name']),
            service_id: $review->service_id,
            service: optional($review->service)?->only(['id', 'name']),
            rating: $review->rating,
            comment: $review->comment,
            is_anonymous: (bool)$review->is_anonymous,
            created_at: new \DateTime($review->created_at),

        );
    }
}
