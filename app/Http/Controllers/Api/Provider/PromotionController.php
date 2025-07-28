<?php

namespace App\Http\Controllers\Api\Provider;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Helpers\DomainException;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\StorePromotionRequest;
use App\Http\Requests\Provider\UpdatePromotionRequest;
use App\Application\UseCases\Provider\PromotionUseCase;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PromotionController extends Controller
{
    public function __construct(
        private PromotionUseCase $promotionUseCase,
    )
    {}

    public function index(Request $request): JsonResponse
    {
        try {
            $providerId = auth()->id();
            $perPage = (int) $request->query('per_page', 10);
            $page = (int) $request->query('page', 1);
            $filters = array_filter([

                'discount_type' => $request->query('discount_type'),
                'is_active' => $request->query('is_active'),
            ], fn($v) => !is_null($v));

            $search = $request->query('search');
            $result = $this->promotionUseCase->paginate($providerId ,$perPage, $page, $filters, $search);
            $data = [
                'data' => array_map(fn($s) => $s->toArray(), $result['data'] ?? []),
                'meta' => $result['meta'] ?? null,
            ];


            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getAllByProvider()
    {
        try {
            $providerId = auth()->id();
            $promotions = $this->promotionUseCase->getAllByProvider($providerId);

            return ApiResponse::success($promotions);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $promotion = $this->promotionUseCase->getById($id);

            return ApiResponse::success($promotion);
        } catch (ModelNotFoundException $e) {
            return ApiResponse::fail('Promotion not found or does not belong to you.', 404);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function store(StorePromotionRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $this->promotionUseCase->create($data);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function update(UpdatePromotionRequest $request, int $id): JsonResponse
    {
        try {
            $data = $request->validated();

            $this->promotionUseCase->update($id, $data);

            return ApiResponse::success();
        } catch (ModelNotFoundException $e) {
            return ApiResponse::fail('Promotion not found or does not belong to you.', 404);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function toggleActive(int $id): JsonResponse
    {
        try {
            $this->promotionUseCase->toggleActive($id);

            return ApiResponse::success();
        } catch (ModelNotFoundException $e) {
            return ApiResponse::fail('Promotion not found or does not belong to you.', 404);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    /**
     * Validate a promotion code against an order amount.
     *
     * Purpose:
     * - This endpoint verifies whether a given promotion code is valid and applicable
     *   for a specific order amount.
     * - Checks include: existence of the promotion, active status, start and end dates,
     *   usage limits, and whether the order amount meets the promotion’s minimum requirements.
     * - Returns the promotion details if valid, or a domain error if the code is invalid
     *   or conditions are not met.
     *
     * @param Request $request The incoming HTTP request containing the promotion code and order amount.
     * @return JsonResponse A standardized success response with promotion details, or an error response.
     */
    public function validatePromotion(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'code' => 'required|string',
                'order_amount' => 'required|numeric|min:0',
            ]);

            $promotion = $this->promotionUseCase->validatePromotion(
                $request->input('code'),
                $request->input('order_amount'),
            );

            return ApiResponse::success($promotion->toArray());
        } catch (ModelNotFoundException $e) {
            return ApiResponse::fail('Promotion not found or does not belong to you.', 404);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    /**
     * Increment the usage count of a promotion.
     *
     * Purpose:
     * - This endpoint should be called after a user successfully applies a promotion code,
     *   to update the number of times the promotion has been used (used_count) in the database.
     * - Ensures accurate tracking of how many times a promotion has been redeemed, and helps
     *   enforce any usage limits (if defined).
     *
     * @param int $id The ID of the promotion to increment usage for.
     * @return JsonResponse A standardized success response or domain error response.
     */
    public function incrementUsage(int $id)
    {
        try {
            $this->promotionUseCase->incrementPromotionUsage($id);

            return ApiResponse::success();
        } catch (ModelNotFoundException $e) {
            return ApiResponse::fail('Promotion not found or does not belong to you.', 404);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}
