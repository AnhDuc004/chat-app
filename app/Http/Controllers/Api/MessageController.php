<?php

namespace App\Http\Controllers\Api;

use App\Application\Services\MessageServiceInterface;
use App\Application\UseCases\Messages\GetMessageListUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use Illuminate\Http\Request;

class MessageController
{
    public function __construct(
        private MessageServiceInterface $messageService,
        private GetMessageListUseCase $getMessageListUseCase
    ) {}

    public function listMess(Request $request, $roomId)
    {
        try {
            $perPage = $request->get('per_page', 20);

            $messages = $this->getMessageListUseCase->execute($roomId, $perPage);
            return ApiResponse::success($messages);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }
}
