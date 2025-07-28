<?php

namespace App\Infrastructure\Services;

use App\Helpers\DomainException;
use App\Domain\Entities\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Application\Services\CategoryServiceInterface;
use App\Domain\Repositories\CategoryRepositoryInterface;

class CategoryService implements CategoryServiceInterface
{
    public function __construct(
        protected CategoryRepositoryInterface $repository
    ) {}

    public function getAll(): array
    {
        $categories = $this->repository->getAll();
        return $this->transformCategories($categories);
    }

    public function getAllActiveStatus(): array
    {
        $categories = $this->repository->getAllActiveStatus();
        return $this->transformCategories($categories);
    }

    public function getById(int $id): ?array
    {
        $category = $this->repository->findById($id);
        if (!$category) {
            return null;
        }

        $result = [
            'id' => $category->getId(),
            'name' => $category->getName(),
            'description' => $category->getDescription(),
            'icon_url' => $category->getIconUrl(),
            'sort_order' => $category->getSortOrder(),
            'is_active' => $category->isActive(),
        ];

        if ($category->getParentId() === null) {
            $result['parent_name'] = null;
        } else {
            $parent = $this->repository->findById($category->getParentId());
            $result['parent_name'] = $parent?->getName();
        }

        return $result;
    }

    public function create(array $data): Category
    {
        // Xử lý upload file icon nếu có
        if (isset($data['icon_file'])) {
            $path = $data['icon_file']->store('categories/icons', 'public');
            $data['icon_url'] = asset('storage/' . $path);
            unset($data['icon_file']);
        }

        $category = new Category(
            id: null,
            name: $data['name'],
            description: $data['description'] ?? null,
            iconUrl: $data['icon_url'] ?? null,
            parentId: $data['parent_id'] ?? null,
            sortOrder: $data['sort_order'] ?? 0,
            isActive: $data['is_active'] ?? true
        );

        return $this->repository->create($category);
    }

    public function update(int $id, array $data): Category
    {
        $category = $this->repository->findById($id);
        if (!$category) {
            throw new DomainException("Category not found", 404);
        }

        // Nếu có icon mới → xử lý ảnh
        if (isset($data['icon_file'])) {
            $iconUrl = $this->handleImageUpdate($category, $data['icon_file']);
            $data['icon_url'] = $iconUrl;
            unset($data['icon_file']);
        }

        // Gán các field được truyền
        $this->updateCategoryFields($category, $data);

        return $this->repository->update($id, $category);
    }

    private function handleImageUpdate(Category $category, UploadedFile $newFile): string
    {
        $currentUrl = $category->getIconUrl();

        if ($currentUrl) {
            $relativePath = str_replace(asset('storage') . '/', '', $currentUrl);

            $usedElsewhere = $this->repository->isIconUsedElsewhere($currentUrl, $category->getId());

            if (!$usedElsewhere && Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
        }

        $storedPath = $newFile->store('categories/icons', 'public');
        return asset('storage/' . $storedPath);
    }

    private function updateCategoryFields(Category $category, array $data): void
    {
        if (array_key_exists('name', $data)) {
            $category->setName($data['name']);
        }
        if (array_key_exists('description', $data)) {
            $category->setDescription($data['description']);
        }
        if (array_key_exists('icon_url', $data)) {
            $category->setIconUrl($data['icon_url']);
        }
        if (array_key_exists('parent_id', $data)) {
            $category->setParentId($data['parent_id']);
        }
        if (array_key_exists('sort_order', $data)) {
            $category->setSortOrder($data['sort_order']);
        }
        if (array_key_exists('is_active', $data)) {
            $category->setIsActive($data['is_active']);
        }
    }
    public function delete(int $id): void
    {
        $existing = $this->repository->findById($id);

        if (!$existing) {
            throw new DomainException("Category with ID $id not found", 404);
        }

        $this->repository->delete($id);
    }

    private function transformCategories(array $categories): array
    {
        $idNameMap = [];
        foreach ($categories as $cat) {
            $idNameMap[$cat->getId()] = $cat->getName();
        }

        $result = [];
        foreach ($categories as $cat) {
            $item = [
                'id' => $cat->getId(),
                'name' => $cat->getName(),
                'description' => $cat->getDescription(),
                'icon_url' => $cat->getIconUrl(),
                'sort_order' => $cat->getSortOrder(),
                'is_active' => $cat->isActive(),
                'parent_id' => $cat->getParentId(),
                'parentName' => $cat->getParentId() ? ($idNameMap[$cat->getParentId()] ?? null) : null,
            ];
            $result[] = $item;
        }

        return $result;
    }

    public function paginate(int $perPage, int $page, array $filters, ?string $search)
    {
        return $this->repository->paginate($perPage, $page, $filters, $search);
    }
}
