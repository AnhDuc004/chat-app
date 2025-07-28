<?php

namespace App\Infrastructure\Services;

use App\Application\Services\NotificationServiceInterface;
use App\Mail\AppointmentConfirmedMail;
use App\Domain\Entities\Appointment;
use App\Mail\NewAppointmentForProviderMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class MailNotificationService implements NotificationServiceInterface
{
    public function sendAppointmentConfirmation(Appointment $appointment): void
    {
        $client = Auth::user();
        Mail::to($client->email)->send(new AppointmentConfirmedMail($appointment));
    }

    public function sendNewAppointmentForProvider(Appointment $appointment): void
    {
        Mail::to($appointment->provider['business_email'])->send(new NewAppointmentForProviderMail($appointment));
    }
}
