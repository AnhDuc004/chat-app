<?php

namespace App\Application\Services;

use App\Domain\Entities\Appointment;

interface NotificationServiceInterface
{
    public function sendAppointmentConfirmation(Appointment $appointment): void;

    public function sendNewAppointmentForProvider(Appointment $appointment): void;
}
