<?php

namespace App\Infrastructure\Services;

use App\Application\Services\SystemBroadcastServiceInterface;
use App\Domain\Entities\Appointment;
use App\Domain\Entities\NotificationEntity;
use App\Domain\Repositories\NotificationRepositoryInterface;
use App\Events\AppointmentBooked;

class SystemBroadcastService implements SystemBroadcastServiceInterface
{
    public function __construct(private NotificationRepositoryInterface $notiRepo) {}

    public function getNotis(int $userId): array
    {
        return $this->notiRepo->getNotis($userId);
    }

    public function createNotification(Appointment $appointment): NotificationEntity
    {
        $provider = $appointment->provider;
        $client = $appointment->client;

        $title = 'Bạn có một lịch hẹn mới';
        $message = sprintf(
            'Khách hàng %s %s đã đặt lịch hẹn dịch vụ "%s" vào lúc %s ngày %s.',
            $client['first_name'],
            $client['last_name'],
            $appointment->service['name'],
            date('H:i', strtotime($appointment->appointment_time)),
            date('d/m/Y', strtotime($appointment->appointment_date))
        );

        $data = [
            'user_id' => $appointment->provider_id,
            'type' => 'appointment.new',
            'title' => $title,
            'message' => $message,
            'is_read' => false,
            'sent_via_email' => false,
            'email_sent_at' => null,
            'created_at' => now(),
        ];

        return $this->notiRepo->createNotification($data);
    }

    public function notifyAppointmentCreatedToProvider(NotificationEntity $notiEntity): void
    {
        broadcast(new AppointmentBooked($notiEntity))->toOthers();
    }
}
