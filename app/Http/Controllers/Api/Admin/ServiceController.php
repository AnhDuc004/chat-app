<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Application\UseCases\Admin\Service\ServiceUseCase;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Admin\Service\CreateServiceRequest;
use App\Http\Requests\Admin\Service\UpdateServiceRequest;
use App\Application\Services\StorageServiceInterface;

/**
 * @OA\Schema(
 *     schema="Service",
 *     type="object",
 *     title="Service",
 *     required={"id", "name", "price"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="provider_id", type="integer", example=1),
 *     @OA\Property(property="category_id", type="integer", example=2),
 *     @OA\Property(property="name", type="string", example="Cắt tóc nam"),
 *     @OA\Property(property="description", type="string", example="Dịch vụ cắt tóc chuyên nghiệp"),
 *     @OA\Property(property="price", type="number", format="float", example=100000),
 *     @OA\Property(property="duration_minutes", type="integer", example=30),
 *     @OA\Property(property="image_url", type="string", example="/storage/services/abc.jpg"),
 *     @OA\Property(property="is_active", type="boolean", example=true)
 * )
 */

class ServiceController extends Controller
{
    public function __construct(
        private ServiceUseCase $serviceUseCase,
        private StorageServiceInterface $storageService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/services",
     *     tags={"Service"},
     *     summary="Lấy danh sách dịch vụ đang hoạt động",
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         required=false,
     *         description="Số lượng dịch vụ mỗi trang",
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         description="Trang hiện tại",
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="provider_id",
     *         in="query",
     *         required=false,
     *         description="Lọc theo ID của provider",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="price",
     *         in="query",
     *         required=false,
     *         description="Lọc theo giá tiền của provider",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         required=false,
     *         description="Lọc theo ID của category",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="is_active",
     *         in="query",
     *         required=false,
     *         description="Lọc theo trạng thái hoạt động (1: active, 0: inactive)",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         required=false,
     *         description="Tìm kiếm theo tên hoặc mô tả dịch vụ",
     *         @OA\Schema(type="string", example="cắt tóc")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Thành công",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Service")),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    /**
     * @OA\Get(
     *     path="/api/services",
     *     tags={"Service"},
     *     summary="Lấy danh sách dịch vụ đang hoạt động",
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         required=false,
     *         description="Số lượng dịch vụ mỗi trang",
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         description="Trang hiện tại",
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="provider_id",
     *         in="query",
     *         required=false,
     *         description="Lọc theo ID của provider",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="price",
     *         in="query",
     *         required=false,
     *         description="Lọc theo giá tiền của provider",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         required=false,
     *         description="Lọc theo ID của category",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="is_active",
     *         in="query",
     *         required=false,
     *         description="Lọc theo trạng thái hoạt động (1: active, 0: inactive)",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         required=false,
     *         description="Tìm kiếm theo tên hoặc mô tả dịch vụ",
     *         @OA\Schema(type="string", example="cắt tóc")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Thành công",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Service")),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        try {
            $perPage = (int) $request->query('per_page', 10);
            $page = (int) $request->query('page', 1);
            $filters = array_filter([
                'provider_id' => $request->query('provider_id'),
                'category_id' => $request->query('category_id'),
                'is_active' => $request->query('is_active'),
                'price' => $request->query('price'),

            ], fn($v) => !is_null($v));
            $search = $request->query('search');
            $result = $this->serviceUseCase->paginate($perPage, $page, $filters, $search);
            $data = [
                'data' => array_map(fn($s) => $s->toArray(), $result['data'] ?? []),
                'meta' => $result['meta'] ?? null,
            ];
            return ApiResponse::success($data, 'Get services successfully');
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    /**
     * @OA\Get(
     *     path="/api/services/{id}",
     *     summary="Lấy chi tiết dịch vụ theo ID",
     *     tags={"Service"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID dịch vụ",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Thành công"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Không tìm thấy dịch vụ"
     *     )
     * )
     */
    public function show($id)
    {
        try {
            $service = $this->serviceUseCase->getById($id);
            if (!$service) return ApiResponse::fail('Service not found', 404);
            return ApiResponse::success($service->toArray(), 'Get service successfully');
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    /**
     * @OA\Post(
     *     path="/api/services",
     *     summary="Tạo dịch vụ mới",
     *     tags={"Service"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"provider_id","category_id","name","price","duration_minutes","is_active"},
     *             @OA\Property(property="provider_id", type="integer", example=1),
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Cắt tóc nam"),
     *             @OA\Property(property="description", type="string", example="Dịch vụ cắt tóc chuyên nghiệp"),
     *             @OA\Property(property="price", type="number", format="float", example=100000),
     *             @OA\Property(property="duration_minutes", type="integer", example=30),
     *             @OA\Property(property="image_url", type="string", format="binary", nullable=true),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Tạo dịch vụ thành công"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Dữ liệu không hợp lệ"
     *     )
     * )
     */
    public function store(CreateServiceRequest $request)
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('image_url')) {
                $data['image_file'] = $request->file('image_url');
            }
            $service = $this->serviceUseCase->create($data);
            return ApiResponse::success($service->toArray(), 'Service created successfully', 201);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    /**
     * @OA\Put(
     *     path="/api/services/{id}",
     *     summary="Cập nhật dịch vụ",
     *     tags={"Service"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID dịch vụ",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="provider_id", type="integer", example=1),
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Cắt tóc nam"),
     *             @OA\Property(property="description", type="string", example="Dịch vụ cắt tóc chuyên nghiệp"),
     *             @OA\Property(property="price", type="number", format="float", example=100000),
     *             @OA\Property(property="duration_minutes", type="integer", example=30),
     *             @OA\Property(property="image_url", type="string", format="binary", nullable=true),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Cập nhật dịch vụ thành công"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Không tìm thấy dịch vụ"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Dữ liệu không hợp lệ"
     *     )
     * )
     */
    public function update(UpdateServiceRequest $request, $id)
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('image_url')) {
                $data['image_file'] = $request->file('image_url');
            }
            $service = $this->serviceUseCase->update($id, $data);
            return ApiResponse::success($service->toArray(), 'Service updated successfully');
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getTopUsedServices()
    {
        try {
            $services = $this->serviceUseCase->getTopUsedServices(10);

            return ApiResponse::success($services);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}
