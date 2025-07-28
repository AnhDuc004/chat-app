<?php

namespace App\Http\Controllers\API;

use App\Application\UseCases\Admin\SystemRevenue\SystemRevenueUseCase;
use App\Helpers\ApiResponse;
use App\Http\Requests\Admin\SystemRevenue\TotalRevenueRequest;
use App\Http\Requests\Admin\SystemRevenue\SystemRevenueRequest;

class SystemRevenueController
{

    public function __construct(private SystemRevenueUseCase $useCase) {}

    public function index(SystemRevenueRequest $request)
    {
        $filters = $request->validated();
        $result = $this->useCase->getPaginatedWithFilters($filters);
        return ApiResponse::success($result);
    }

    public function total(TotalRevenueRequest $request)
    {
        $data = $request->validated();
        $total = $this->useCase->getTotalRevenueByDateRange($data['from'], $data['to']);
        return ApiResponse::success(['total_revenue' => $total]);
    }
}
