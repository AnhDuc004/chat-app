<?php

namespace App\Infrastructure\Services;

use App\Application\Services\AppointmentServiceInterface;
use App\Domain\Repositories\AppointmentRepositoryInterface;
use App\Domain\Entities\Appointment;
use App\Helpers\DomainException;
use App\Models\Appointment as ModelsAppointment;

class AppointmentService implements AppointmentServiceInterface
{
    public function __construct(
        private AppointmentRepositoryInterface $appointmentRepo,
    ) {}

    public function getAll(?int $providerId = null): array
    {
        return $this->appointmentRepo->all($providerId);
    }

    public function getMyAppointments(int $clientId): array
    {
        return $this->appointmentRepo->getMyAppointments($clientId);
    }

    public function getById(int $id): ?Appointment
    {
        return $this->appointmentRepo->find($id);
    }

    public function create(array $data): Appointment
    {
        return $this->appointmentRepo->create($data);
    }

    public function update(int $id, array $data): ?Appointment
    {
        return $this->appointmentRepo->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->appointmentRepo->delete($id);
    }

    public function search(string $keyword): array
    {
        return $this->appointmentRepo->search($keyword);
    }

    public function cancel(int $id, array $data): ?Appointment
    {
        return $this->appointmentRepo->update($id, $data);
    }

    public function searchByEmail(?string $email, ?int $providerId = null): array
    {
        return $this->appointmentRepo->searchByEmail($email, $providerId);
    }


    public function findByProviderAndTime(int $providerId, string $date, string $startTime, string $endTime): ?Appointment
    {
        return $this->appointmentRepo->findByProviderAndTime($providerId, $date, $startTime, $endTime);
    }

 public function getClientsWithServicesForProvider(int $providerId): array
{
    $appointmentsByClient = $this->appointmentRepo->getClientsWithServicesByProvider($providerId);

    return $appointmentsByClient->map(function ($appointments) {
        $client = $appointments->first()->client;

        $services = $appointments->map(function ($appointment) {
            return [
                'id' => $appointment->service->id,
                'name' => $appointment->service->name,
                'appointment_date' => $appointment->appointment_date,
            ];
        });

        
        $totalAppointments = $appointments->count();

       
        $latestAppointment = $appointments->sortByDesc('appointment_date')->first();

        
        $latestService = $latestAppointment?->service?->name;

        $totalSpent = $appointments->reduce(function ($carry, $appointment) {
            return $carry + optional($appointment->invoice)->amount; 
        }, 0);

        return [
            'id' => $client->id,
            'name' => $client->first_name . ' ' . $client->last_name,
            'email' => $client->email,
            'profile_img' => $client->profile_img, 
            'phone' => $client->phone,
            'total_appointments' => $totalAppointments,
            'total_spent' => $totalSpent,
            'latest_service' => $latestService,
            'latest_appointment_date' => $latestAppointment?->appointment_date,
          
            'services' => $services,
        ];
    })->values()->toArray();
}


    // Admin method
    public function getAllForAdmin(array $filters = [], int $perPage = 15): array
    {
        return $this->appointmentRepo->allForAdmin($filters, $perPage);
    }

    // Provider method with filtering and pagination
    public function getAllForProvider(?int $providerId, array $filters = [], int $perPage = 10): array
    {
        return $this->appointmentRepo->allForProvider($providerId, $filters, $perPage);
    }
}
