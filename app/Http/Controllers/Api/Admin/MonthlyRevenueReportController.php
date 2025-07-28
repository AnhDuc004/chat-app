<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendMonthlyRevenueReportJob;
use App\Application\Services\MonthlyRevenueReportServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class MonthlyRevenueReportController extends Controller
{
    private const MESSAGE_DISPATCHED = 'report.dispatched';
    private const MESSAGE_REPORT_TEST = 'report.test_success';
    private const ERROR_PROVIDER_ID_REQUIRED = 'report.provider_id_required';

    public function __construct(
        private MonthlyRevenueReportServiceInterface $reportService
    ) {}

    public function sendMonthlyReport(Request $request): JsonResponse
    {
        [$month, $year] = $this->resolveMonthYear($request);

        SendMonthlyRevenueReportJob::dispatch($month, $year);

        return response()->json([
            'message' => __(
                self::MESSAGE_DISPATCHED,
                ['month' => $month, 'year' => $year]
            ),
            'month' => $month,
            'year' => $year
        ]);
    }

    public function testReport(Request $request): JsonResponse
    {
        $providerId = $request->get('provider_id');

        if (!$providerId) {
            return response()->json([
                'error' => __(self::ERROR_PROVIDER_ID_REQUIRED)
            ], 400);
        }

        [$month, $year] = $this->resolveMonthYear($request);

        $report = $this->reportService->generateMonthlyReport($providerId, $month, $year);

        return response()->json([
            'message' => __(
                self::MESSAGE_REPORT_TEST,
                ['month' => $month, 'year' => $year]
            ),
            'data' => $report
        ]);
    }

    private function resolveMonthYear(Request $request): array
    {
        $month = $request->get('month', Carbon::now()->subMonth()->month);
        $year = $request->get('year', Carbon::now()->subMonth()->year);

        return [$month, $year];
    }
}
