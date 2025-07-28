<?php

namespace App\Jobs;

use App\Domain\Entities\ChatMessageEntity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LogChatMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public ChatMessageEntity $message
    ) {}

    public function handle(): void
    {
        Log::info('Message sent: ' . $this->message->getMessage());
    }
}
