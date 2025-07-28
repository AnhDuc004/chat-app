<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAppointmentForProviderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $appointment) {}

    public function build()
    {
        return $this->subject('Lịch hẹn mới được tạo')
            ->view('emails.new_appointment_for_provider');
    }
}
