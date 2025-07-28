<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Chat\ConversationUseCase;
use App\Application\UseCases\Chat\MessageUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Chat\CreateConversationRequest;
use App\Http\Requests\Chat\SendMessageRequest;
use App\Http\Requests\Chat\UpdateMessageStatusRequest;

class SystemMessageController
{
    public function __construct(
        private ConversationUseCase $conversationUC,
        private MessageUseCase $messageUC
    ) {}

    public function getConversations()
    {
        try {
            $data = $this->conversationUC->getConversations();
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function createConversation(CreateConversationRequest $request)
    {
        try {
            $data = $request->validated();
            $conversation = $this->conversationUC->createConversation($data['receiver_id']);
            return ApiResponse::success($conversation);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }


    public function getConversationById(int $conversationId)
    {
        try {
            $data = $this->conversationUC->getConversationById($conversationId);
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function getMessages(int $conversationId)
    {
        try {
            $data = $this->messageUC->getMessages($conversationId);
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function updateMessageStatus(UpdateMessageStatusRequest $request)
    {
        try {
            $data = $request->validated();
            $this->messageUC->updateMessageStatus($data['message_ids']);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function loadOlder(int $conversationId)
    {
        try {
            $before = request()->query('before');
            $data = $this->messageUC->loadOlder($conversationId, $before);
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function sendMessage(SendMessageRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->messageUC->sendMessage($data);
            return ApiResponse::success($result);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }
}
