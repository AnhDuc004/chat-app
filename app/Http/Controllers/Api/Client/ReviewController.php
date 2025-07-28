<?php

namespace App\Http\Controllers\Api\Client;

use App\Application\UseCases\Client\Review\CreateReviewUseCase;
use App\Application\UseCases\Client\Review\DeleteReviewUseCase;
use App\Application\UseCases\Client\Review\GetAllForProviderUseCase;
use App\Application\UseCases\Client\Review\GetReviewByIdUseCase;
use App\Application\UseCases\Client\Review\ListReviewsUseCase;
use App\Application\UseCases\Client\Review\UpdateReviewUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Client\ReviewRequest;
use Illuminate\Support\Facades\Auth;

class ReviewController
{

    public function __construct(
        protected ListReviewsUseCase $listUC,
        protected CreateReviewUseCase $createUC,
        protected GetReviewByIdUseCase $getUC,
        protected UpdateReviewUseCase $updateUC,
        protected DeleteReviewUseCase $deleteUC,
        protected GetAllForProviderUseCase $getAllForProviderUC,
    ) {}

    public function getAll(int $serviceId)
    {
        $data = array_map(fn($r) => $r->toArray(), $this->listUC->execute($serviceId));

        return ApiResponse::success($data);
    }

    public function create(ReviewRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->createUC->execute($data);
            return ApiResponse::success($result->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getById(int $id)
    {
        try {
            $review = $this->getUC->execute($id);
            return ApiResponse::success($review->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function update(ReviewRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            $result = $this->updateUC->execute($id, $data);
            return ApiResponse::success($result->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->deleteUC->execute($id);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function myReviews()
    {
        $providerId = Auth::id();
        $reviews = $this->getAllForProviderUC->execute($providerId);
        $result = array_map(fn($r) => $r->toArray(), $reviews);

        return ApiResponse::success($result);
    }
}
