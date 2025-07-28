<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\PromotionUsageEntity;

interface PromotionUsageInterface
{
    public function create(PromotionUsageEntity $promotion): PromotionUsageEntity;

    public function hasUserUsedPromotion(int $userId, int $promotionId): bool;

    public function deleteByUserAndPromotion(int $userId, int $promotionId): void;
}
