<?php

namespace App\Http\Controllers\Api\Admin;

use App\Application\UseCases\Appointment\UseCaseAppointment;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;

class DashBoardController
{
    public function __construct(
        private UseCaseAppointment $useCaseAppointment
    ) {}
    public function getStats()
    {
        try {
            $stats = $this->useCaseAppointment->getAdminRevenueStats();
            return ApiResponse::success($stats);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getTopProvidersByRating()
    {
        try {
            $topProviders = $this->useCaseAppointment->getTopProvidersByRating(5);
            return ApiResponse::success($topProviders);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getPopularServices()
    {
        try {
            $popularServices = $this->useCaseAppointment->getPopularServices(5);
            return ApiResponse::success($popularServices);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getRecentAppointments()
    {
        try {
            $recentAppointments = $this->useCaseAppointment->getRecentAppointments(5);
            return ApiResponse::success($recentAppointments);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getProviderDashboardStats()
    {
        try {
            $stats = $this->useCaseAppointment->getProviderDashboardStats();
            return ApiResponse::success($stats);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getRevenueByWeek()
    {
        try {
            $revenue = $this->useCaseAppointment->getRevenueByWeek();
            return ApiResponse::success($revenue);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getAppointmentStatusChart()
    {
        try {
            $chart = $this->useCaseAppointment->getAppointmentStatusChart();
            return ApiResponse::success($chart);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getUpcomingAppointmentsForProvider(int $limit = 5)
    {
        try {
            $upcomingAppointments = $this->useCaseAppointment->getUpcomingAppointmentsForProvider($limit);
            return ApiResponse::success($upcomingAppointments);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getRecentReviewsForProvider(int $limit = 5)
    {
        try {
            $recentReviews = $this->useCaseAppointment->getRecentReviewsForProvider($limit);
            return ApiResponse::success($recentReviews);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}
