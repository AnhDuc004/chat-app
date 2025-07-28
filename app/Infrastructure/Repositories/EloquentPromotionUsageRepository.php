<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\PromotionUsageEntity;
use App\Domain\Repositories\PromotionUsageInterface;
use App\Models\PromotionUsage;

class EloquentPromotionUsageRepository implements PromotionUsageInterface
{
    public function create(PromotionUsageEntity $promotion): PromotionUsageEntity
    {
        $model = PromotionUsage::create([
            'promotion_id' => $promotion->getPromotionId(),
            'appointment_id' => $promotion->getAppointmentId(),
            'client_id' => $promotion->getClientId(),
            'discount_amount' => $promotion->getDiscountAmount(),
        ]);

        return $this->toEntity($model->load(['promotion', 'appointment', 'client']));
    }

    public function hasUserUsedPromotion(int $userId, int $promotionId): bool
    {
        return PromotionUsage::where('client_id', $userId)
            ->where('promotion_id', $promotionId)
            ->exists();
    }

    public function deleteByUserAndPromotion(int $userId, int $promotionId): void
    {
        PromotionUsage::where('client_id', $userId)
            ->where('promotion_id', $promotionId)
            ->delete();
    }

    private function toEntity(PromotionUsage $model): PromotionUsageEntity
    {
        return new PromotionUsageEntity(
            id: $model->id,
            promotion_id: $model->promotion_id,
            promotion: optional($model->promotion)?->only(['id', 'code', 'name']),
            appointment_id: $model->appointment_id,
            appointment: optional($model->appointment)?->only(['id', 'appointment_date']),
            client_id: $model->client_id,
            client: optional($model->client)?->only(['id', 'first_name', 'last_name', 'email']),
            discount_amount: $model->discount_amount,
            created_at: $model->used_at ? new \DateTime($model->used_at) : null,
        );
    }
}
