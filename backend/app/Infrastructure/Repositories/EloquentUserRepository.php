<?php

namespace App\Infrastructure\Repositories;

use DateTime;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserRepositoryInterface;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function store(array $data): void
    {
        User::create($data);
    }

    public function findById(int $id): ?UserEntity
    {
        $model = User::find($id);

        if (!$model) return null;

        return $this->toEntity($model);
    }

    public function findByEmail(string $email): ?UserEntity
    {
        $model = User::where('email', $email)->first();

        if (!$model) return null;

        return $this->toEntity($model);
    }

    public function getProfileClient(): ?UserEntity
    {
        $authUser = auth()->user();
        if (!$authUser) {
            return null;
        }
        $authUser->load('presence');

        return $this->toEntity($authUser, hidePassword: true);
    }

    public function changePassword(int $id, string $hashedPassword): bool
    {
        return User::where('id', $id)->update(['password' => $hashedPassword]);
    }

    public function updatePassword(int $userId, string $hashedPassword): void
    {
        User::where('id', $userId)->update(['password' => $hashedPassword]);
    }

    public function updateLanguage(int $userId, string $language): void
    {
        User::where('id', $userId)->update(['language' => $language]);
    }

    public function update(int $id, array $data): bool
    {
        $user = User::find($id);
        if (!$user) {
            return false;
        }
        return $user->update($data);
    }

    public function getTopProvidersByAppointments(int $limit = 10): array
    {
        return User::select(
            'users.id',
            'users.first_name',
            'users.last_name',
            'users.email',
            'users.avatar',
            DB::raw('COUNT(appointments.id) as total_appointments')
        )
            ->join('appointments', 'appointments.provider_id', '=', 'users.id')
            ->whereIn('appointments.status', ['confirmed', 'completed'])
            ->where('users.status', 'active')
            ->groupBy('users.id', 'users.first_name', 'users.last_name', 'users.email', 'users.avatar')
            ->orderByDesc('total_appointments')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    private function toEntity(User $model, bool $hidePassword = false): UserEntity
    {
        $firstName = $model->first_name ?? '';
        $lastName = $model->last_name ?? '';
        $userName = $model->username ?? '';

        return new UserEntity(
            id: $model->id,
            first_name: $firstName,
            last_name: $lastName,
            username: $userName,
            email: $model->email,
            avatar: $model->avatar,
            phone: $model->phone,
            email_verified_at: $model->email_verified_at ? new \DateTime($model->email_verified_at) : null,
            password: $hidePassword ? null : $model->password,
            bio: $model->bio ?? null,
            status: $model->status ?? 'pending',
            roles: $model->getRoleNames()->toArray(),
            remember_token: $model->remember_token,
            created_at: $model->created_at ? new \DateTime($model->created_at) : null,
            updated_at: $model->updated_at ? new \DateTime($model->updated_at) : null
        );
    }
}
