<?php

namespace App\Mail;

use App\Domain\Entities\Appointment as EntitiesAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Appointment;

class AppointmentConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public EntitiesAppointment $appointment) {}

    public function build()
    {
        return $this->subject('Xác nhận lịch hẹn')
            ->view('emails.appointment_confirmed');
    }
}
