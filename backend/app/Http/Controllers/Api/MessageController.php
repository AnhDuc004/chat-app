<?php

namespace App\Http\Controllers\Api;

use App\Application\Services\MessageServiceInterface;
use App\Application\UseCases\Messages\DeleteMessageUseCase;
use App\Application\UseCases\Messages\GetMessageListUseCase;
use App\Application\UseCases\Messages\GetMessageReadersUseCase;
use App\Application\UseCases\Messages\MarkMessageAsReadUseCase;
use App\Application\UseCases\Messages\UpdateMessageUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Chat\UpdateMessageRequest;
use Illuminate\Http\Request;

class MessageController
{
    public function __construct(
        private MessageServiceInterface $messageService,
        private GetMessageListUseCase $getMessageListUseCase,
        private DeleteMessageUseCase $deleteMessageUseCase,
        private UpdateMessageUseCase $updateMessageUseCase,
        protected MarkMessageAsReadUseCase $markAsRead,
        protected GetMessageReadersUseCase $getReaders,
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

    public function destroy($id)
    {
        try {
            $this->deleteMessageUseCase->execute($id);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }

    public function update(UpdateMessageRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            $mess = $this->updateMessageUseCase->execute($data);
            return ApiResponse::success($mess);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }

    public function read($id)
    {
        try {
            $status = $this->markAsRead->execute($id);
            return ApiResponse::success($status);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }

    public function readers($id)
    {
        $readers = $this->getReaders->execute($id);
        return ApiResponse::success($readers);
    }
}
