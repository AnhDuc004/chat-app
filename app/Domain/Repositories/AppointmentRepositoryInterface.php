<?php

namespace App\Domain\Repositories;

use Illuminate\Support\Collection;
use App\Domain\Entities\Appointment;

interface AppointmentRepositoryInterface
{

    public function all(?int $providerId = null): array;

    public function find(int $id): ?Appointment;

    public function create(array $data): ?Appointment;

    public function update(int $id, array $data): ?Appointment;

    public function delete(int $id): bool;

    public function search(string $keyword): array;

    public function searchByEmail(?string $email, ?int $providerId = null): array;

    public function cancel(int $id, array $data): ?Appointment;

    public function getBookedSlots(int $providerId, string $date): array;

    public function findByProviderAndTime(int $providerId, string $date, string $startTime, string $endTime): ?Appointment;

    public function getClientsWithServicesByProvider(int $providerId): Collection;

    public function getMyAppointments(int $clientId): array;

    public function allForProvider(?int $providerId, array $filters = [], int $perPage = 10): array;

    public function findByIdAndUser(int $id, int $userId): mixed;

    public function getAdminRevenueStats(): array;

    public function getTopProvidersByRating(int $limit = 5): array;

    public function getPopularServices(int $limit = 5): array;

    public function getRecentAppointments(int $limit = 5): array;

    public function getProviderDashboardStats(int $providerId): array;

    public function getRevenueByWeek(int $providerId): array;

    public function getAppointmentStatusChart(int $providerId): array;

    public function getUpcomingAppointmentsForProvider(int $providerId, int $limit = 5): array;

    public function getRecentReviews(int $providerId, int $limit = 5): array;
}
