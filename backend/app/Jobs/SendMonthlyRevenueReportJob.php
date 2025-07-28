<?php

namespace App\Jobs;

use App\Application\Services\MonthlyRevenueReportServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendMonthlyRevenueReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $month,
        public int $year
    ) {}

    public function handle(MonthlyRevenueReportServiceInterface $reportService): void
    {
        $reportService->sendMonthlyReportsToAllProviders($this->month, $this->year);
    }
} 