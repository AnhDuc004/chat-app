<?php

namespace App\Infrastructure\Repositories;

use App\Models\Promotion;
use App\Helpers\DomainException;
use Illuminate\Support\Facades\DB;
use App\Domain\Entities\Promotion as EntitiesPromotion;
use App\Domain\Repositories\PromotionRepositoryInterface;
use Illuminate\Support\Facades\Log;

class PromotionRepository implements PromotionRepositoryInterface
{
    public function getAll(int $providerId): array
    {
        return Promotion::with('provider.ProviderProfile')
            ->where('provider_id', $providerId)
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn($model) => $this->toDomain($model)->toArray())
            ->all();
    }

    public function getPromosForClient(int $providerId, int $clientId, float $orderAmount): array
    {
        $now = now();

        return Promotion::where('provider_id', $providerId)
            ->where('is_active', 1)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->where(function ($query) use ($orderAmount) {
                $query->whereNull('min_order_amount')
                    ->orWhere('min_order_amount', '<=', $orderAmount);
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->whereNotIn('id', function ($query) use ($clientId) {
                $query->select('promotion_id')
                    ->from('promotion_usage')
                    ->where('client_id', $clientId);
            })
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn($model) => $this->toDomain($model)->toArray())
            ->all();
    }

    public function findById(int $id): ?EntitiesPromotion
    {
        $providerId = auth()->id();

        $model = Promotion::with('provider.ProviderProfile')
            ->where('id', $id)
            ->where('provider_id', $providerId)
            ->firstOrFail();

        return $this->toDomain($model);
    }

    public function findPromotionForPayment(int $id): ?EntitiesPromotion
    {
        $model = Promotion::with('provider.ProviderProfile')
            ->where('id', $id)
            ->firstOrFail();

        return $this->toDomain($model);
    }

    public function create(EntitiesPromotion $promotion): EntitiesPromotion
    {
        return DB::transaction(function () use ($promotion) {
            $providerId = auth()->id();

            $model = Promotion::create($this->mapEntityToAttributes($promotion, $providerId));

            return $this->toDomain($model);
        });
    }

    public function update(int $id, EntitiesPromotion $promotion): EntitiesPromotion
    {
        return DB::transaction(function () use ($id, $promotion) {
            $providerId = auth()->id();
            $model = Promotion::where('id', $id)
                ->where('provider_id', $providerId)
                ->firstOrFail();

            $model->update($this->mapEntityToAttributes($promotion, $providerId));

            return $this->toDomain($model);
        });
    }

    private function mapEntityToAttributes(EntitiesPromotion $promotion, int $providerId): array
    {
        return [
            'provider_id' => $providerId,
            'code' => $promotion->getCode(),
            'name' => $promotion->getName(),
            'description' => $promotion->getDescription(),
            'discount_type' => $promotion->getDiscountType(),
            'discount_value' => $promotion->getDiscountValue(),
            'min_order_amount' => $promotion->getMinOrderAmount(),
            'max_discount_amount' => $promotion->getMaxDiscountAmount(),
            'usage_limit' => $promotion->getUsageLimit(),
            'used_count' => $promotion->getUsedCount(),
            'start_date' => $promotion->getStartDate(),
            'end_date' => $promotion->getEndDate(),
            'is_active' => $promotion->isActive(),
        ];
    }

    public function toggleActive(int $id): void
    {
        DB::transaction(function () use ($id) {
            $providerId = auth()->id();

            $promotion = Promotion::where('id', $id)
                ->where('provider_id', $providerId)
                ->firstOrFail();

            $promotion->is_active = !$promotion->is_active;

            $promotion->save();
        });
    }

    public function paginate(int $providerId, int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null)
    {
        $query = Promotion::query()->where('provider_id', $providerId);

        // Filter
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }
        if (isset($filters['discount_type'])) {
            $query->where('discount_type', $filters['discount_type']);
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            });
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $paginator->getCollection()->transform(function ($model) {
            return $this->toDomain($model);
        });
        return $paginator;
    }

    public function findValidPromotion(string $code, float $orderAmount, \DateTime $now): ?EntitiesPromotion
    {
        $user = auth()->user();
        if ($user->role !== 'provider') {
            throw new DomainException('You are not authorized to validate this promotion.', 403);
        }

        $model = Promotion::where('code', $code)
            ->where('start_date', '<=', $now->format('Y-m-d'))
            ->where('end_date', '>=', $now->format('Y-m-d'))
            ->where('is_active', true)
            ->where('min_order_amount', '<=', $orderAmount)
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->where('provider_id', $user->id);

        return $model ? $this->toDomain($model) : null;
    }

    public function findByCode(string $code): ?EntitiesPromotion
    {
        $model = Promotion::where('code', $code)->first();
        return $model ? $this->toDomain($model) : null;
    }

    public function incrementUsedCount(int $promotionId): void
    {
        DB::transaction(function () use ($promotionId) {
            Promotion::where('id', $promotionId)->increment('used_count');
        });
    }

    public function decreaseUsedCount(int $promotionId): void
    {
        Promotion::where('id', $promotionId)
            ->where('used_count', '>', 0)
            ->decrement('used_count');
    }

    private function toDomain(Promotion $model): EntitiesPromotion
    {
        return new EntitiesPromotion(
            id: $model->id,
            providerId: $model->provider_id,
            code: $model->code,
            name: $model->name,
            description: $model->description,
            discountType: $model->discount_type,
            discountValue: $model->discount_value,
            minOrderAmount: (float)$model->min_order_amount,
            maxDiscountAmount: (float)$model->max_discount_amount,
            usageLimit: $model->usage_limit,
            usedCount: $model->used_count,
            startDate: $model->start_date,
            endDate: $model->end_date,
            isActive: (bool) $model->is_active,
            provider: [
                'id' => optional($model->provider)->id,
                'name' => optional($model->provider)->full_name
                    ?? trim(optional($model->provider)->first_name . ' ' . optional($model->provider)->last_name),
                'email' => optional($model->provider)->email,
            ],

        );
    }
}
