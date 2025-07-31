<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\RoomEntity;
use App\Domain\Repositories\RoomRepositoryInterface;
use App\Models\Message;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class RoomRepository implements RoomRepositoryInterface
{
    public function findPrivateRoomBetween(array $userIds): ?RoomEntity
    {
        $room = Room::where('type', 'private')
            ->whereHas('users', function ($q) use ($userIds) {
                $q->whereIn('user_id', $userIds);
            })
            ->withCount('users')
            ->having('users_count', count($userIds))
            ->first();

        return $room ? $this->toEntity($room) : null;
    }

    public function create(RoomEntity $roomEntity, array $userIds): RoomEntity
    {
        return DB::transaction(function () use ($roomEntity, $userIds) {
            $room = Room::create([
                'type' => $roomEntity->getType(),
                'name' => $roomEntity->getName(),
                'description' => $roomEntity->getDescription(),
                'created_by' => $roomEntity->getCreatedBy(),
            ]);

            $room->users()->attach(
                collect($userIds)->mapWithKeys(function ($userId) use ($roomEntity) {
                    return [$userId => ['added_by' => $roomEntity->getCreatedBy()]];
                })->toArray()
            );

            return $this->toEntity($room);
        });
    }

    public function findRoomById(int $roomId): ?RoomEntity
    {
        $room = Room::find($roomId);

        if (!$room) {
            return null;
        }
        return $this->toEntity($room);
    }

    public function getRoomMembers(int $roomId): array
    {
        $room = Room::with('users')->find($roomId);
        if (!$room) {
            null;
        }
        return $room->users->toArray();
    }

    public function getRoomsForUserWithLastMessage(int $userId)
    {
        return Room::with([
            'lastMessage',
            'users' => fn($q) => $q->select('users.id', 'users.first_name', 'users.last_name', 'users.avatar'),
        ])
            ->whereHas('users', fn($q) => $q->where('user_id', $userId))
            ->orderByDesc(
                Message::select('created_at')
                    ->whereColumn('room_id', 'rooms.id')
                    ->latest()
                    ->limit(1)
            )
            ->get();
    }

    private function toEntity(Room $room): RoomEntity
    {
        return new RoomEntity(
            id: $room->id,
            type: $room->type,
            name: $room->name,
            description: $room->description,
            created_by: $room->created_by,
            last_message_at: optional($room->last_message_at)?->toDateTimeString()
        );
    }
}
