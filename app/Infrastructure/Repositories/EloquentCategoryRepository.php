<?php

namespace App\Infrastructure\Repositories;

use Illuminate\Support\Facades\DB;
use App\Models\Category as EloquentCategory;
use App\Domain\Entities\Category as DomainCategory;
use App\Domain\Repositories\CategoryRepositoryInterface;

class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    public function getAll(): array
    {
        return EloquentCategory::all()
            ->map(fn($model) => $this->toDomain($model))
            ->all();
    }

    public function getAllActiveStatus(): array
    {
        return EloquentCategory::where('is_active', config('constant.ACTIVE'))
            ->get()
            ->map(fn($model) => $this->toDomain($model))
            ->all();
    }

    public function findById(int $id): ?DomainCategory
    {
        $model = EloquentCategory::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function create(DomainCategory $category): DomainCategory
    {
        return DB::transaction(function () use ($category) {
            $model = EloquentCategory::create([
                'name' => $category->getName(),
                'description' => $category->getDescription(),
                'icon_url' => $category->getIconUrl(),
                'parent_id' => $category->getParentId(),
                'sort_order' => $category->getSortOrder(),
                'is_active' => $category->isActive(),
            ]);

            return $this->toDomain($model);
        });
    }

    public function update(int $id, DomainCategory $category): DomainCategory
    {
        return DB::transaction(function () use ($id, $category) {
            $model = EloquentCategory::findOrFail($id);

            $model->update([
                'name' => $category->getName(),
                'description' => $category->getDescription(),
                'icon_url' => $category->getIconUrl(),
                'parent_id' => $category->getParentId(),
                'sort_order' => $category->getSortOrder(),
                'is_active' => $category->isActive(),
            ]);

            return $this->toDomain($model);
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $category = EloquentCategory::findOrFail($id);
            $category->is_active = config('constant.INACTIVE');
            $category->save();
        });
    }

    private function toDomain(EloquentCategory $model): DomainCategory
    {
        return new DomainCategory(
            id: $model->id,
            name: $model->name,
            description: $model->description,
            iconUrl: $model->icon_url,
            parentId: $model->parent_id,
            sortOrder: $model->sort_order,
            isActive: (bool) $model->is_active,
        );
    }

    public function isIconUsedElsewhere(string $iconUrl, int $excludeId): bool
    {
        return EloquentCategory::where('icon_url', $iconUrl)
            ->where('id', '<>', $excludeId)
            ->exists();
    }

    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null)
    {
        $query = EloquentCategory::query();

        // Filter
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $paginator->getCollection()->transform(function ($model) {
            return $this->toDomain($model);
        });
        return $paginator;
    }
}
