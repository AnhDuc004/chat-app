<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Category;

interface CategoryRepositoryInterface
{
    public function create(Category $category): Category;
    public function update(int $id, Category $category): Category;
    public function delete(int $id): void;
    public function getAll(): array;
    public function getAllActiveStatus(): array;
    public function findById(int $id): ?Category;
    public function isIconUsedElsewhere(string $iconUrl, int $excludeId): bool;
    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null);
}
