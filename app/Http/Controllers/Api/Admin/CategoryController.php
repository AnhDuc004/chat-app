<?php

namespace App\Http\Controllers\Api\Admin;

use App\Application\UseCases\Admin\Category\CategoryUseCase;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Helpers\DomainException;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;


/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="My API"
 * )
 */

class CategoryController extends Controller
{
    public function __construct(
        private CategoryUseCase $categoryUseCase
    ) {}

    /**
     * @OA\Get(
     *     path="/api/example",
     *     summary="Lấy danh sách ví dụ",
     *     tags={"Example"},
     *     @OA\Response(response="200", description="Thành công")
     * )
     */


    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = (int) $request->query('per_page', 10);
            $page = (int) $request->query('page', 1);
            $filters = array_filter([
                'is_active' => $request->query('is_active'),
            ], fn($v) => !is_null($v));

            $search = $request->query('search');
            $result = $this->categoryUseCase->paginate($perPage, $page, $filters, $search);
            $data = [
                'data' => array_map(fn($s) => $s->toArray(), $result['data'] ?? []),
                'meta' => $result['meta'] ?? null,
            ];


            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function indexActiveStatus(Request $request)
    {
        try {
            $data = $this->categoryUseCase->getCategoriesByActiveStatus();

            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $category = $this->categoryUseCase->getById($id);

            return ApiResponse::success($category);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('icon_url')) {
                $data['icon_file'] = $request->file('icon_url');
            }

            $this->categoryUseCase->create($data);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        try {
            $data = $request->only([
                'name',
                'description',
                'parent_id',
                'sort_order',
                'is_active',
            ]);

            if ($request->hasFile('icon_url')) {
                $data['icon_file'] = $request->file('icon_url');
            }

            $this->categoryUseCase->update($id, $data);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categoryUseCase->delete($id);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}
