<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Promotion;

interface PromotionRepositoryInterface
{
    public function create(Promotion $promotion): Promotion;
    public function update(int $id, Promotion $promotion): Promotion;
    public function toggleActive(int $id): void;
    public function getAll(int $providerId): array;
    public function findById(int $id): ?Promotion;
    public function findPromotionForPayment(int $id): ?Promotion;
    public function paginate(int $providerId, int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null);
    public function findValidPromotion(string $code, float $orderAmount, \DateTime $now): ?Promotion;
    public function findByCode(string $code): ?Promotion;
    public function incrementUsedCount(int $promotionId): void;
    public function getPromosForClient(int $providerId, int $clientId, float $orderAmount): array;
    public function decreaseUsedCount(int $promotionId): void;
}
