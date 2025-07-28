<?php

namespace App\Console\Commands;

use App\Jobs\SendMonthlyRevenueReportJob;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendMonthlyRevenueReportCommand extends Command
{
    protected $signature = 'revenue:send-monthly-report {--month=} {--year=}';
    protected $description = 'Send monthly revenue report to all providers';

    protected const START_MESSAGE = 'Sending monthly revenue report for %s/%s...';
    protected const COMPLETION_MESSAGE = 'Dispatched the job to send monthly revenue reports!';

    public function handle()
    {
        [$month, $year] = $this->getTargetMonthAndYear();

        $this->logStart($month, $year);
        $this->dispatchReportJob($month, $year);
        $this->logCompletion();
    }

    protected function getTargetMonthAndYear(): array
    {
        $month = $this->option('month') ?: Carbon::now()->subMonth()->month;
        $year = $this->option('year') ?: Carbon::now()->subMonth()->year;

        return [$month, $year];
    }

    protected function logStart(int $month, int $year): void
    {
        $this->info(sprintf(self::START_MESSAGE, $month, $year));
    }

    protected function dispatchReportJob(int $month, int $year): void
    {
        SendMonthlyRevenueReportJob::dispatch($month, $year);
    }

    protected function logCompletion(): void
    {
        $this->info(self::COMPLETION_MESSAGE);
    }
}
