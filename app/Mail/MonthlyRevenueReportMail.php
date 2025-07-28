<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MonthlyRevenueReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $provider,
        public $monthlyData,
        public $month,
        public $year
    ) {}

    public function build()
    {
        return $this->subject("Revenue Report - {$this->month}/{$this->year}")
            ->view('emails.monthly_revenue_report');
    }
} 