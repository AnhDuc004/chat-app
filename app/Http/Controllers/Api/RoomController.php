<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Chat\AddRoomMembersUseCase;
use App\Application\UseCases\Chat\CreateRoomUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Chat\AddMembersRequest;
use App\Http\Requests\Chat\CreateRoomRequest;

class RoomController
{
    public function __construct(
        protected CreateRoomUseCase $createRoomUseCase,
        protected AddRoomMembersUseCase $addMembersUseCase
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
}
