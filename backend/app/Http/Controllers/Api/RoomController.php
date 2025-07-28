<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Chat\AddRoomMembersUseCase;
use App\Application\UseCases\Chat\CreateRoomUseCase;
use App\Application\UseCases\Chat\GetRoomListUseCase;
use App\Application\UseCases\Messages\SendMessageUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Chat\AddMembersRequest;
use App\Http\Requests\Chat\CreateRoomRequest;
use App\Http\Requests\Chat\SendMessageRequest;

class RoomController
{
    public function __construct(
        protected CreateRoomUseCase $createRoomUseCase,
        protected AddRoomMembersUseCase $addMembersUseCase,
        protected SendMessageUseCase $sendMessageUseCase,
        protected GetRoomListUseCase $getRoomListUseCase
    ) {}

    public function createRoom(CreateRoomRequest $request)
    {
        try {
            $data = $request->validated();

            $room = $this->createRoomUseCase->execute($data);
            return ApiResponse::success($room->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }

    public function addMembers(AddMembersRequest $request, int $roomId)
    {
        try {
            $data = $request->validated();
            $userIds = $data['user_ids'];
            $addedUsers = $this->addMembersUseCase->execute($roomId, $userIds);
            return ApiResponse::success($addedUsers);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }

    public function send(SendMessageRequest $request)
    {
        try {
            $message = $this->sendMessageUseCase->execute($request->validated());
            return ApiResponse::success($message->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }

    public function listRooms()
    {
        try {
            $rooms = $this->getRoomListUseCase->execute();
            return ApiResponse::success($rooms);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage());
        }
    }
}
