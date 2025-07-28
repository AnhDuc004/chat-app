<?php

namespace App\Infrastructure\Services;

use App\Helpers\DomainException;
use App\Domain\Entities\Promotion;
use App\Application\Services\PromotionServiceInterface;
use App\Domain\Repositories\PromotionRepositoryInterface;
use Illuminate\Support\Facades\Log;

class PromotionService implements PromotionServiceInterface
{
    const ERR_NOT_FOUND = 'Promotion not found';
    const ERR_MESS_TIME_NOT_VALID = 'Promotion is not valid at this time';
    const ERR_ACTIVE = 'Promotion is inactive';
    const ERR_USAGE_LIMIT = 'Promotion usage limit exceeded';
    const ERR_MIN_ORDER = 'Order amount does not meet the minimum required for this promotion';

    public function __construct(
        protected PromotionRepositoryInterface $repository
    ) {}

    public function getAllByProvider(int $providerId): array
    {
        return $this->repository->getAll($providerId);
    }

    public function getPromosForClient(int $providerId, int $clientId, float $orderAmount): array
    {
        return $this->repository->getPromosForClient($providerId, $clientId, $orderAmount);
    }

    public function getById(int $id): ?array
    {
        $promotion = $this->repository->findById($id);
        if (!$promotion) {
            return null;
        }

        $result = [
            'id' => $promotion->getId(),
            'provider_id' => $promotion->getProviderId(),
            'provider_name' => $promotion->getProvider(),
            'code' => $promotion->getCode(),
            'name' => $promotion->getName(),
            'description' => $promotion->getDescription(),
            'discount_type' => $promotion->getDiscountType(),
            'discount_value' => $promotion->getDiscountValue(),
            'min_order_amount' => $promotion->getMinOrderAmount(),
            'max_discount_amount' => $promotion->getMaxDiscountAmount(),
            'usage_limit' => $promotion->getUsageLimit(),
            'used_count' => $promotion->getUsedCount(),
            'start_date' => $promotion->getStartDate()->format('Y-m-d'),
            'end_date' => $promotion->getEndDate()->format('Y-m-d'),
            'is_active' => $promotion->isActive(),
        ];

        return $result;
    }

    public function create(array $data): Promotion
    {
        $startDate = isset($data['start_date']) ? new \DateTime($data['start_date']) : null;
        $endDate = isset($data['end_date']) ? new \DateTime($data['end_date']) : null;

        $promotion = new Promotion(
            id: null,
            providerId: $data['provider_id'] ?? null,
            code: $data['code'],
            name: $data['name'],
            description: $data['description'] ?? null,
            discountType: $data['discount_type'],
            discountValue: $data['discount_value'],
            minOrderAmount: $data['min_order_amount'] ?? 0,
            maxDiscountAmount: $data['max_discount_amount'] ?? null,
            usageLimit: $data['usage_limit'] ?? null,
            usedCount: $data['used_count'] ?? 0,
            startDate: $startDate,
            endDate: $endDate,
            isActive: $data['is_active'] ?? true,
            provider: $data['provider'] ?? []
        );


        return $this->repository->create($promotion);
    }

    public function update(int $id, array $data): Promotion
    {
        $promotion = $this->repository->findById($id);
        if (!$promotion) {
            throw new DomainException("Promotion not found", 404);
        }

        // Gán các field được truyền
        $this->updatePromotionFields($promotion, $data);

        return $this->repository->update($id, $promotion);
    }

    private function updatePromotionFields(Promotion $promotion, array $data): void
    {
        if (array_key_exists('provider_id', $data)) {
            $promotion->setProviderId($data['provider_id']);
        }
        if (array_key_exists('code', $data)) {
            $promotion->setCode($data['code']);
        }
        if (array_key_exists('name', $data)) {
            $promotion->setName($data['name']);
        }
        if (array_key_exists('description', $data)) {
            $promotion->setDescription($data['description']);
        }
        if (array_key_exists('discount_type', $data)) {
            $promotion->setDiscountType($data['discount_type']);
        }
        if (array_key_exists('discount_value', $data)) {
            $promotion->setDiscountValue($data['discount_value']);
        }
        if (array_key_exists('min_order_amount', $data)) {
            $promotion->setMinOrderAmount($data['min_order_amount']);
        }
        if (array_key_exists('max_discount_amount', $data)) {
            $promotion->setMaxDiscountAmount($data['max_discount_amount']);
        }
        if (array_key_exists('usage_limit', $data)) {
            $promotion->setUsageLimit($data['usage_limit']);
        }
        if (array_key_exists('used_count', $data)) {
            $promotion->setUsedCount($data['used_count']);
        }
        if (array_key_exists('start_date', $data)) {
            $promotion->setStartDate(new \DateTime($data['start_date']));
        }
        if (array_key_exists('end_date', $data)) {
            $promotion->setEndDate(new \DateTime($data['end_date']));
        }
        if (array_key_exists('is_active', $data)) {
            $promotion->setIsActive($data['is_active']);
        }
    }

    public function toggleActive(int $id): void
    {
        $existing = $this->repository->findById($id);

        if (!$existing) {
            throw new DomainException("Promotion with ID $id not found", 404);
        }

        $this->repository->toggleActive($id);
    }

    public function paginate(int $providerId, int $perPage, int $page, array $filters, ?string $search)
    {
        return $this->repository->paginate($providerId, $perPage, $page, $filters, $search);
    }

    public function validatePromotion(string $code, float $orderAmount): Promotion
    {
        $promotion = $this->repository->findByCode($code);
        if (!$promotion) {
            throw new DomainException('Promotion code not found');
        }

        $now = new \DateTime();
        if ($promotion->getStartDate() > $now || $promotion->getEndDate() < $now) {
            throw new DomainException('Promotion is not valid at this time');
        }

        if (!$promotion->isActive()) {
            throw new DomainException('Promotion is inactive');
        }

        if ($promotion->getUsageLimit() !== null && $promotion->getUsedCount() >= $promotion->getUsageLimit()) {
            throw new DomainException('Promotion usage limit exceeded');
        }

        if ($orderAmount < $promotion->getMinOrderAmount()) {
            throw new DomainException('Order amount does not meet the minimum required for this promotion');
        }

        return $promotion;
    }

    public function incrementUsedCount(int $promotionId): void
    {
        $promotion = $this->repository->findPromotionForPayment($promotionId);
        if (!$promotion) {
            throw new DomainException('Promotion not found');
        }

        if ($promotion->getUsageLimit() !== null && $promotion->getUsedCount() >= $promotion->getUsageLimit()) {
            throw new DomainException('Promotion usage limit exceeded');
        }

        $this->repository->incrementUsedCount($promotionId);
    }
    public function decreaseUsedCount(int $promotionId): void
    {
        $this->repository->decreaseUsedCount($promotionId);
    }

    public function applyPromotion(string $code, float $orderAmount): array
    {
        $promotion = $this->repository->findByCode($code);
        if (!$promotion) {
            throw new DomainException(self::ERR_NOT_FOUND, 404);
        }

        $now = new \DateTime();
        if ($promotion->getStartDate() > $now || $promotion->getEndDate() < $now) {
            throw new DomainException(self::ERR_MESS_TIME_NOT_VALID, 400);
        }

        if (!$promotion->isActive()) {
            throw new DomainException(self::ERR_ACTIVE, 400);
        }

        if ($promotion->getUsageLimit() !== null && $promotion->getUsedCount() >= $promotion->getUsageLimit()) {
            throw new DomainException(self::ERR_USAGE_LIMIT, 400);
        }

        if ($orderAmount < $promotion->getMinOrderAmount()) {
            throw new DomainException(self::ERR_MIN_ORDER, 400);
        }

        $discountAmount = 0;
        if ($promotion->getDiscountType() === 'percentage') {
            $discountAmount = $orderAmount * ($promotion->getDiscountValue() / 100);
            if ($promotion->getMaxDiscountAmount()) {
                $discountAmount = min($discountAmount, $promotion->getMaxDiscountAmount());
            }
        } else {
            $discountAmount = $promotion->getDiscountValue();
        }

        $newTotal = max(0, $orderAmount - $discountAmount);

        return [
            'promotion_id' => $promotion->getId(),
            'code' => $promotion->getCode(),
            'discount_amount' => round($discountAmount, 2),
            'new_total' => round($newTotal, 2),
        ];
    }
}
