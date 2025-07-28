<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\ProviderProfileEntity;
use App\Domain\Repositories\ProviderProfileRepositoryInterface;
use App\Models\ProviderProfile;

class ProviderProfileRepository implements ProviderProfileRepositoryInterface
{
    public function registerAsProvider(array $data): void
    {
        ProviderProfile::create([
            'user_id'             => $data['user_id'],
            'business_name'       => $data['business_name'],
            'business_description' => $data['business_description'] ?? null,
            'business_address'    => $data['business_address'] ?? null,
            'business_phone'      => $data['business_phone'] ?? null,
            'business_email'      => $data['business_email'] ?? null,
            'business_website'    => $data['business_website'] ?? null,
            'business_license'    => $data['business_license'] ?? null,
            'tax_number'          => $data['tax_number'] ?? null,
            'commission_rate'     => $data['commission_rate'] ?? 5.00,
        ]);
    }

    public function getProviderInfoForClient(int $userId): ?ProviderProfileEntity
    {
        $model = ProviderProfile::where('user_id', $userId)
            ->latest()
            ->first();

        return $model ? $this->toEntity($model) : null;
    }

    public function getProviderProfileByUserId(int $userId): ?ProviderProfileEntity
    {
        $model = ProviderProfile::where('user_id', $userId)
            ->where('status', '!=', 'rejected')
            ->first();
        return $model ? $this->toEntity($model) : null;
    }

    public function getProviderProfileById(int $id): ?ProviderProfileEntity
    {
        $model = ProviderProfile::where('id', $id)
            ->where('status', '!=', 'rejected')
            ->first();
        return $model ? $this->toEntity($model) : null;
    }

    public function getApprovedProvidersByAdmin(): array
    {
        $models = ProviderProfile::where('is_approved', true)
            ->orderByDesc('approved_at')
            ->get();

        return $models->map(fn($model) => $this->toEntity($model)->toArray())->all();
    }

    public function getRejectedProvidersByAdmin(): array
    {
        $models = ProviderProfile::where('is_rejected', true)
            ->orderByDesc('rejected_at')
            ->get();

        return $models->map(fn($model) => $this->toEntity($model)->toArray())->all();
    }

    public function getPendingProvidersByAdmin(): array
    {
        $models = ProviderProfile::where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        return $models->map(fn($model) => $this->toEntity($model)->toArray())->all();
    }

    public function approveProviderByAdmin(int $approvedId, int $id): void
    {
        $provider = ProviderProfile::findOrFail($id);

        $provider->status = 'approved';
        $provider->is_approved = true;
        $provider->approved_at = now();
        $provider->approved_by = $approvedId;
        $provider->save();
    }

    public function rejectProviderByAdmin(int $rejectedId, int $id): void
    {
        $provider = ProviderProfile::findOrFail($id);

        $provider->status = 'rejected';
        $provider->is_rejected = true;
        $provider->rejected_at = now();
        $provider->rejected_by = $rejectedId;
        $provider->save();
    }

    private function toEntity(ProviderProfile $model): ProviderProfileEntity
    {
        return new ProviderProfileEntity(
            id: $model->id,
            user_id: $model->user_id,
            user: optional($model->user)?->only(['email', 'first_name', 'last_name']),
            business_name: $model->business_name,
            business_description: $model->business_description,
            business_address: $model->business_address,
            business_phone: $model->business_phone,
            business_email: $model->business_email,
            business_website: $model->business_website,
            business_license: $model->business_license,
            tax_number: $model->tax_number,
            commission_rate: $model->commission_rate,
            status: $model->status,
            is_approved: $model->is_approved,
            approved_at: $model->approved_at,
            approved_by: $model->approved_by,
            is_rejected: $model->is_rejected,
            rejected_at: $model->rejected_at,
            rejected_by: $model->rejected_by,
            created_at: $model->created_at,
            updated_at: $model->updated_at,
        );
    }
}
