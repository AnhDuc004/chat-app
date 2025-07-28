<?php

namespace App\Infrastructure\Services;

use App\Application\Services\MonthlyRevenueReportServiceInterface;
use App\Mail\MonthlyRevenueReportMail;
use App\Models\SystemRevenue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class MonthlyRevenueReportService implements MonthlyRevenueReportServiceInterface
{
    public function generateMonthlyReport(int $providerId, int $month, int $year): array
    {
        [$startDate, $endDate] = $this->getDateRange($month, $year);

        $revenues = $this->getProviderRevenues($providerId, $startDate, $endDate);

        return $this->formatReportData($revenues, $month, $year);
    }

    public function sendMonthlyReportsToAllProviders(int $month, int $year): void
    {
        $providers = $this->getAllProviders();

        foreach ($providers as $provider) {
            $reportData = $this->generateMonthlyReport($provider->id, $month, $year);

            $this->sendReportMail($provider, $reportData, $month, $year);
        }
    }

    private function getDateRange(int $month, int $year): array
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = Carbon::create($year, $month, 1)->endOfMonth();

        return [$start, $end];
    }

    private function getProviderRevenues(int $providerId, Carbon $startDate, Carbon $endDate): Collection
    {
        return SystemRevenue::where('provider_id', $providerId)
            ->whereBetween('revenue_date', [$startDate, $endDate])
            ->with(['appointment.service'])
            ->get();
    }

    private function formatReportData(Collection $revenues, int $month, int $year): array
    {
        $totalRevenue = $revenues->sum('appointment_amount');
        $totalCommission = $revenues->sum('commission_amount');

        return [
            'total_revenue' => $totalRevenue,
            'total_commission' => $totalCommission,
            'net_revenue' => $totalRevenue - $totalCommission,
            'appointment_count' => $revenues->count(),
            'revenues' => $revenues,
            'month' => $month,
            'year' => $year,
        ];
    }

    private function getAllProviders(): Collection
    {
        return User::role('Provider')->get();
    }

    private function sendReportMail(User $provider, array $reportData, int $month, int $year): void
    {
        Mail::to($provider->email)->send(
            new MonthlyRevenueReportMail($provider, $reportData, $month, $year)
        );
    }
}
