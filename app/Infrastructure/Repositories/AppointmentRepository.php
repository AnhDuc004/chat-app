<?php

namespace App\Infrastructure\Repositories;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use App\Domain\Entities\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment as AppointmentModel;
use App\Domain\Repositories\AppointmentRepositoryInterface;
use App\Models\ProviderProfile;
use App\Models\Review as ReviewModel;
use App\Models\User;
use Illuminate\Support\Optional;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    private const DEFAULT_STATUS = 'pending';
    private const DEFAULT_PAYMENT_STATUS = 'pending';
    private const DEFAULT_PAYMENT_METHOD = 'cash';
    private const DEFAULT_DISCOUNT_AMOUNT = 0;

    public function all(?int $providerId = null): array
    {
        $query = $this->buildBaseQuery();

        if ($providerId) {
            $this->filterByProvider($query, $providerId);
        }

        return $this->executeQueryAndTransform($query);
    }

    public function getMyAppointments(int $clientId): array
    {
        $query = $this->buildBaseQuery();
        $query->where('client_id', $clientId)->orderBy('created_at', 'desc');

        return $this->executeQueryAndTransform($query);
    }

    public function find(int $id): ?Appointment
    {
        $model = AppointmentModel::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function create(array $data): ?Appointment
    {
        $model = AppointmentModel::create($data);
        return $model ? $this->toEntity($model) : null;
    }

    public function update(int $id, array $data): ?Appointment
    {
        $model = $this->findModelById($id);

        if (!$model) {
            return null;
        }

        $model->update($data);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->findModelById($id);

        if (!$model) {
            return false;
        }

        // Delete related system_revenue records first to avoid foreign key constraint
        DB::table('system_revenue')->where('appointment_id', $id)->delete();

        return $model->delete();
    }

    public function search(string $keyword): array
    {
        $query = $this->buildBaseQuery();
        $this->applyKeywordSearch($query, $keyword);

        return $this->executeQueryAndTransform($query);
    }

    public function cancel(int $id, array $data): ?Appointment
    {
        $model = $this->findModelById($id);

        if (!$model) {
            return null;
        }

        $model->update($data);
        return $this->toEntity($model);
    }

    public function findByIdAndUser(int $id, int $userId): mixed
    {
        $model = AppointmentModel::where('id', $id)->where('client_id', $userId)->first();

        return $model ? $this->toEntity($model) : null;
    }

    public function searchByEmail(?string $email, ?int $providerId = null): array
    {
        $query = $this->buildBaseQuery();

        if ($email) {
            $this->filterByEmail($query, $email);
        }

        if ($providerId) {
            $this->filterByProvider($query, $providerId);
        }

        return $this->executeQueryAndTransform($query);
    }

    private function buildBaseQuery()
    {
        return AppointmentModel::with([
            'provider:id,first_name,last_name',
            'client:id,first_name,last_name,email',
            'service:id,name',
            'review:id,appointment_id,rating,comment,is_anonymous'
        ]);
    }

    private function findModelById(int $id): ?AppointmentModel
    {
        return AppointmentModel::find($id);
    }

    private function filterByProvider($query, int $providerId): void
    {
        $query->ofProvider($providerId);
    }

    private function filterByEmail($query, string $email): void
    {
        $query->whereHas('client', function ($q) use ($email) {
            $q->where('email', 'like', "%{$email}%");
        });
    }

    private function applyKeywordSearch($query, string $keyword): void
    {
        $query->where(function ($q) use ($keyword) {
            $q->where('notes', 'like', "%{$keyword}%")
                ->orWhere('status', 'like', "%{$keyword}%");
        });
    }

    private function executeQueryAndTransform($query): array
    {
        $models = $query->get();
        return array_map(fn($model) => $this->toEntity($model), $models->all());
    }
    public function getBookedSlots(int $providerId, string $date): array
    {
        return AppointmentModel::where('provider_id', $providerId)
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->pluck('appointment_time')
            ->map(fn($t) => Carbon::parse($t)->format('H:i'))
            ->toArray();
    }

    public function findByProviderAndTime(int $providerId, string $date, string $startTime, string $endTime): ?Appointment
    {
        $model = AppointmentModel::where('provider_id', $providerId)
            ->where('appointment_date', $date)
            ->where('appointment_time', $startTime)
            ->where('end_time', $endTime)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->first();

        return $model ? $this->toEntity($model) : null;
    }

    public function getClientsWithServicesByProvider(int $providerId): Collection
    {
        return AppointmentModel::with(['client', 'service'])
            ->where('provider_id', $providerId)
            ->whereNotIn('status', ['pending', 'cancelled', 'no_show'])
            ->orderBy('appointment_date', 'desc')
            ->get()
            ->groupBy('client_id');
    }

    private function extractProviderData($model): array
    {
        return optional($model->provider)?->only(['id', 'first_name', 'last_name'])
            ?? ['id' => null, 'first_name' => null, 'last_name' => null];
    }

    private function extractClientData($model): array
    {
        return optional($model->client)?->only(['id', 'first_name', 'last_name', 'email'])
            ?? ['id' => null, 'first_name' => null, 'last_name' => null, 'email' => null];
    }

    private function extractServiceData($model): array
    {
        $service = optional($model->service);

        return [
            'id' => $service->id ?? null,
            'name' => $service->name ?? null,
            'description' => $service->description ?? null,
            'duration' => $service->duration ?? null,
            'price' => $service->price ?? null,
            'image_url' => $service->image_url
                ? asset('storage/services/' . ltrim($service->image_url, '/'))
                : null,
        ];
    }


    private function formatDateTime($datetime): ?string
    {
        return optional($datetime)?->toDateTimeString();
    }

    // Admin method
    public function allForAdmin(array $filters = [], int $perPage = 15): array
    {
        $query = $this->buildBaseQuery();

        $this->applyFilters($query, $filters);
        $this->applyOrdering($query, $filters);

        $paginator = $this->paginateWithColumns($query, $perPage);

        return $this->formatPaginatedResult($paginator);
    }

    private function applyFilters($query, array $filters): void
    {
        $filterMap = [
            'search' => fn($value) => $this->applyProviderSearch($query, $value),
            'status' => fn($value) => $query->where('status', $value),
            'payment_status' => fn($value) => $query->where('payment_status', $value),
            'date_from' => fn($value) => $query->where('appointment_date', '>=', $value),
            'date_to' => fn($value) => $query->where('appointment_date', '<=', $value)
        ];

        foreach ($filterMap as $filterKey => $filterCallback) {
            if (!empty($filters[$filterKey])) {
                $filterCallback($filters[$filterKey]);
            }
        }
    }

    private function applyOrdering($query, array $filters = []): void
    {
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        $allowedSortFields = [
            'created_at',
            'appointment_date',
            'appointment_time',
            'status',
            'payment_status',
            'total_amount'
        ];

        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }
    }

    private function paginateWithColumns($query, int $perPage)
    {
        $columns = [
            'id',
            'provider_id',
            'client_id',
            'service_id',
            'appointment_date',
            'appointment_time',
            'end_time',
            'status',
            'notes',
            'provider_notes',
            'total_amount',
            'discount_amount',
            'commission_amount',
            'payment_status',
            'payment_method',
            'payment_transaction_id',
            'cancelled_at',
            'cancelled_by',
            'cancellation_reason',
            'created_at',
            'updated_at'
        ];

        return $query->select($columns)->paginate($perPage);
    }

    private function formatPaginatedResult($paginator): array
    {
        return [
            'data' => array_map(fn($model) => $this->toEntity($model), $paginator->items()),
            'pagination' => $this->extractPaginationData($paginator)
        ];
    }

    private function extractPaginationData($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
        ];
    }

    private function applyProviderSearch($query, string $search): void
    {
        $query->whereHas('provider.providerProfile', function ($q) use ($search) {
            $q->where('business_name', 'like', "%{$search}%");
        });
    }

    private function toEntity($model): Appointment
    {
        return new Appointment(
            id: $model->id,
            provider_id: $model->provider_id,
            provider: optional($model->provider?->providerProfile)?->only(['id', 'business_name', 'business_email', 'business_address', 'business_phone'])
                ?? ['id' => null, 'business_name' => null, 'business_email' => null, 'business_address' => null, 'business_phone' => null],
            client_id: $model->client_id,
            client: $this->extractClientData($model),
            service_id: $model->service_id,
            service: $this->extractServiceData($model),
            appointment_date: $model->appointment_date,
            appointment_time: $model->appointment_time,
            end_time: $model->end_time,
            status: $model->status ?? self::DEFAULT_STATUS,
            notes: $model->notes,
            provider_notes: $model->provider_notes,
            total_amount: $model->total_amount,
            discount_amount: $model->discount_amount ?? self::DEFAULT_DISCOUNT_AMOUNT,
            commission_amount: $model->commission_amount,
            payment_status: $model->payment_status ?? self::DEFAULT_PAYMENT_STATUS,
            payment_method: $model->payment_method ?? self::DEFAULT_PAYMENT_METHOD,
            payment_transaction_id: $model->payment_transaction_id,
            cancelled_at: $model->cancelled_at,
            cancelled_by: $model->cancelled_by,
            cancellation_reason: $model->cancellation_reason,
            promotion_id: $model->promotion_id ?? null,
            promotionUsage: $model->promotionUsage ?? null,
            review: optional($model->review)?->only(['id', 'rating', 'comment', 'is_anonymous']) ?? [],
            created_at: $this->formatDateTime($model->created_at),
            updated_at: $this->formatDateTime($model->updated_at)
        );
    }

    public function allForProvider(?int $providerId, array $filters = [], int $perPage = 10): array
    {
        $query = $this->buildBaseQuery();

        // Filter by provider
        if ($providerId) {
            $this->filterByProvider($query, $providerId);
        }

        // Apply filters
        $this->applyProviderFilters($query, $filters);
        $this->applyProviderSorting($query, $filters);

        $paginator = $this->paginateWithColumns($query, $perPage);

        return $this->formatPaginatedResult($paginator);
    }

    private function applyProviderFilters($query, array $filters): void
    {
        $filterMap = [
            'search' => fn($value) => $this->applyClientEmailSearch($query, $value),
            'status' => fn($value) => $query->where('status', $value),
            'payment_status' => fn($value) => $query->where('payment_status', $value),
            'date_from' => fn($value) => $query->where('appointment_date', '>=', $value),
            'date_to' => fn($value) => $query->where('appointment_date', '<=', $value)
        ];

        foreach ($filterMap as $filterKey => $filterCallback) {
            if (!empty($filters[$filterKey])) {
                $filterCallback($filters[$filterKey]);
            }
        }
    }

    private function applyProviderSorting($query, array $filters = []): void
    {
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        $allowedSortFields = [
            'created_at',
            'appointment_date',
            'appointment_time',
            'status',
            'payment_status',
            'total_amount'
        ];

        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }
    }

    private function applyClientEmailSearch($query, string $search): void
    {
        $query->whereHas('client', function ($q) use ($search) {
            $q->where('email', 'like', "%{$search}%");
        });
    }

    public function getAdminRevenueStats(): array
    {
        $query = AppointmentModel::query()
            ->where('payment_status', 'paid');

        $totalRevenue = $query->sum('total_amount');
        $totalCommission = $query->sum('commission_amount');
        $totalAppointments = $query->count();

        $completedAppointments = AppointmentModel::where('status', 'completed')->count();
        $totalAppointmentsAll = AppointmentModel::count();
        $completionRate = $totalAppointmentsAll > 0
            ? round($completedAppointments / $totalAppointmentsAll * 100, 2)
            : 0;

        $totalProviders = ProviderProfile::where('status', 'approved')->distinct('user_id')->count('user_id');
        $totalClients = User::distinct('id')->count('id');

        $revenueByStatus = AppointmentModel::selectRaw('status, SUM(total_amount) as total')
            ->where('payment_status', 'paid')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $monthlyRevenueChart = AppointmentModel::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_amount) as total')
            ->where('payment_status', 'paid')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->pluck('total', 'month')
            ->toArray();

        $monthlyAppointmentsChart = AppointmentModel::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('payment_status', 'paid')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->pluck('count', 'month')
            ->toArray();

        return [
            'total_providers' => $totalProviders,
            'total_clients' => $totalClients,
            'total_revenue' => $totalRevenue,
            'total_commission' => $totalCommission,
            'total_appointments' => $totalAppointments,
            'revenue_by_status' => $revenueByStatus,
            'monthly_chart' => $monthlyRevenueChart,
            'monthly_appointments_chart' => $monthlyAppointmentsChart,
            'completion_rate' => $completionRate,
        ];
    }

    public function getTopProvidersByRating(int $limit = 5): array
    {
        return AppointmentModel::query()
            ->join('reviews as review', 'review.appointment_id', '=', 'appointments.id')
            ->join('users as providers', 'review.provider_id', '=', 'providers.id')
            ->leftJoin('provider_profiles', 'provider_profiles.user_id', '=', 'providers.id')
            ->whereNotNull('review.rating')
            ->select([
                'review.provider_id',
                'provider_profiles.business_name as specialty',
                DB::raw('COUNT(review.id) as reviews_count'),
                DB::raw('AVG(review.rating) as average_rating')
            ])
            ->groupBy(
                'review.provider_id',
                'provider_profiles.business_name',
            )
            ->orderByDesc('average_rating')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'provider_id'     => $item->provider_id,
                    'specialty'       => $item->specialty,
                    'reviews'         => (int) $item->reviews_count,
                    'average_rating'  => round($item->average_rating, 2),
                ];
            })
            ->toArray();
    }

    public function getPopularServices(int $limit = 5): array
    {
        return AppointmentModel::query()
            ->join('services', 'services.id', '=', 'appointments.service_id')
            ->select([
                'services.id',
                'services.name',
                'services.price',
                DB::raw('COUNT(appointments.id) as appointment_count')
            ])
            ->groupBy('services.id', 'services.name', 'services.price')
            ->orderByDesc('appointment_count')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'price' => (float) $item->price,
                    'appointment_count' => (int) $item->appointment_count,
                ];
            })
            ->toArray();
    }

    public function getRecentAppointments(int $limit = 5): array
    {
        return AppointmentModel::with([
            'client:id,first_name',
            'provider:id',
            'provider.providerProfile:id,user_id,business_name',
            'service:id,name,price'
        ])
            ->latest()
            ->take($limit)
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'clientName' => $a->client?->first_name ?? 'Ẩn danh',
                    'providerName' => $a->provider?->providerProfile?->business_name ?? 'Không rõ',
                    'serviceName' => $a->service?->name ?? 'Không rõ',
                    'time' => $a->appointment_date
                        ? $a->appointment_date->format('d/m/Y') . ' ' . $a->appointment_time
                        : '',

                    'date' => $a->appointment_date ? $a->appointment_date->format('d/m/Y H:i') : '',
                    'status' => $a->status,
                    'total_amount' => $a->total_amount,
                ];
            })
            ->toArray();
    }

    public function getProviderDashboardStats(int $providerId): array
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        $todayAppointments = AppointmentModel::where('provider_id', $providerId)
            ->whereDate('appointment_time', $today)
            ->count();

        $weeklyAppointments = AppointmentModel::where('provider_id', $providerId)
            ->whereBetween('appointment_time', [$weekStart, $weekEnd])
            ->count();

        $servedClients = AppointmentModel::where('provider_id', $providerId)
            ->where('status', 'completed')
            ->distinct('client_id')
            ->count('client_id');

        $todayRevenue = AppointmentModel::where('provider_id', $providerId)
            ->where('status', 'completed')
            ->whereDate('appointment_time', $today)
            ->sum('total_amount');

        return [
            'today_appointments' => $todayAppointments,
            'weekly_appointments' => $weeklyAppointments,
            'served_clients' => $servedClients,
            'today_revenue' => $todayRevenue,
        ];
    }

    public function getRevenueByWeek(int $providerId): array
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $revenues = DB::table('appointments')
            ->selectRaw("DATE_FORMAT(appointment_date, '%w') as weekday, SUM(total_amount) as total")
            ->where('provider_id', $providerId)
            ->whereBetween('appointment_date', [$startOfWeek, $endOfWeek])
            ->where('status', 'completed')
            ->groupBy(DB::raw("DATE_FORMAT(appointment_date, '%w')"))
            ->pluck('total', 'weekday')
            ->toArray();

        $weekDays = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
        $result = [];

        for ($i = 1; $i <= 7; $i++) {
            $key = $i % 7;
            $result[] = [
                'day' => $weekDays[$i - 1],
                'value' => isset($revenues[$key]) ? (float)$revenues[$key] : 0
            ];
        }

        return $result;
    }

    public function getAppointmentStatusChart(int $providerId): array
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $appointments = AppointmentModel::selectRaw('status, COUNT(*) as count')
            ->where('provider_id', $providerId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->groupBy('status')
            ->get();

        $allStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

        $result = [];
        foreach ($allStatuses as $status) {
            $result[] = [
                'status' => $status,
                'count' => $appointments->firstWhere('status', $status)?->count ?? 0
            ];
        }

        return $result;
    }

    public function getUpcomingAppointmentsForProvider(int $providerId, int $limit = 5): array
    {
        $appointments = AppointmentModel::where('provider_id', $providerId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('appointment_date', '>=', now()->toDateString())
            ->orderBy('appointment_date')
            ->limit($limit)
            ->with(['client:id,first_name,last_name', 'service:id,name'])
            ->get();

        return $appointments->map(function ($apt) {
            $date = Carbon::parse($apt->appointment_date)->format('Y-m-d');
            $time = $apt->appointment_time;
            $datetime = Carbon::parse("{$date} {$time}");
            return [
                'id' => $apt->id,
                'client_name' => $apt->client->first_name . ' ' . $apt->client->last_name,
                'service_name' => $apt->service->name,
                'time' => $datetime->toDateTimeString(),
            ];
        })->toArray();
    }

    public function getRecentReviews(int $providerId, int $limit = 5): array
    {
        return ReviewModel::with(['client', 'service'])
            ->where('provider_id', $providerId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function ($review) {
                return [
                    'id' => $review->id,
                    'client_name' => $review->is_anonymous ? 'Ẩn danh' : optional($review->client)->first_name . ' ' . optional($review->client)->last_name,
                    'service_name' => optional($review->service)->name,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'is_anonymous' => $review->is_anonymous,
                    'created_at' => $review->created_at?->toDateTimeString(),
                ];
            })
            ->toArray();
    }
}
