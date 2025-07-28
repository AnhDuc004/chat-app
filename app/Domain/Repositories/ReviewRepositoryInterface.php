<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ReviewEntity;

interface ReviewRepositoryInterface
{
    public function getAll(int $serviceId): array;
    public function getAllForProvider(int $providerId): array;
    public function getById(int $id): ?ReviewEntity;
    public function create(ReviewEntity $review): ReviewEntity;
    public function update(int $id, ReviewEntity $review): ReviewEntity;
    public function delete(int $id): bool;
    public function findByAppointmentId(int $appointmentId): ?ReviewEntity;
}
