<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserManageRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EloquentUserManageRepository implements UserManageRepositoryInterface
{
    private function prepareData(array $data): array
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
            unset($data['password']);
        }
        return $data;
    }

    public function all(): array
    {
        return User::all()->map(fn($user) => $this->toEntity($user))->toArray();
    }

    public function find(int $id): ?UserEntity
    {
        $user = User::find($id);
        return $user ? $this->toEntity($user) : null;
    }

    public function create(array $data): UserEntity
    {
        $data = $this->prepareData($data);
        $user = User::create($data);
        return $this->toEntity($user);
    }

    public function update(int $id, array $data): UserEntity
    {
        $user = User::find($id);
        $data = $this->prepareData($data);
        $user->update($data);
        return $this->toEntity($user);
    }

    public function assignRole(int $userId, string $role): void
    {
        $user = User::find($userId);
        $user->assignRole($role);
    }

    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null)
    {
        $query = User::query();

        // Filter
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%$search%");
            });
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $paginator->getCollection()->transform(function ($model) {
            return $this->toEntity($model);
        });
        return $paginator;
    }

    public function searchByEmail(string $query, int $limit = 10): Collection
    {
        return User::where('email', 'like', '%' . $query . '%')
            ->where('id', '<>', auth()->id())
            ->limit($limit)
            ->get(['id', 'username', 'email', 'avatar']);
    }

    private function toEntity(User $user): UserEntity
    {
        return new UserEntity(
            id: $user->id,
            first_name: $user->first_name,
            last_name: $user->last_name,
            username: $user->username,
            email: $user->email,
            avatar: $user->avatar,
            phone: $user->phone,
            email_verified_at: $user->email_verified_at,
            password: null,
            bio: $user->bio,
            status: $user->status ?? 'pending',
            remember_token: $user->remember_token,
            created_at: $user->created_at,
            updated_at: $user->updated_at,
            roles: $user->getRoleNames()->toArray()
        );
    }
}
