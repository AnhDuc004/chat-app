<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\ChatConversationRepositoryInterface;
use App\Domain\Entities\ChatConversationEntity;
use App\Domain\Entities\UserEntity;
use App\Models\ChatConversation;
use DateTime;

class EloquentChatConversationRepository implements ChatConversationRepositoryInterface
{
    public function getConversations(int $userId): array
    {
        $conversations = ChatConversation::with([
            'user1',
            'user2',
            'lastMessage',
            'messages'
        ])
            ->where(function ($query) use ($userId) {
                $query->where('user_id_1', $userId)
                    ->orWhere('user_id_2', $userId);
            })
            ->orderByDesc('last_message_at')
            ->get();

        return $conversations
            ->map(fn($conversation) => $this->toEntity($conversation)->toArray())
            ->all();
    }

    public function createConversation(int $userId1, int $userId2): void
    {
        [$userIdA, $userIdB] = $userId1 < $userId2
            ? [$userId1, $userId2]
            : [$userId2, $userId1];

        ChatConversation::create([
            'user_id_1' => $userIdA,
            'user_id_2' => $userIdB,
            'is_active' => true,
        ]);
    }

    public function getConversationById(int $userId, int $conversationId): ?ChatConversationEntity
    {
        $conversation = ChatConversation::with(['user1', 'user2', 'lastMessage', 'messages'])
            ->where('id', $conversationId)
            ->where(function ($query) use ($userId) {
                $query->where('user_id_1', $userId)
                    ->orWhere('user_id_2', $userId);
            })
            ->first();

        if (!$conversation) return null;

        return $this->toEntity($conversation);
    }

    public function getOrCreateConversation(int $userIdA, int $userIdB): ChatConversationEntity
    {
        $conversation = ChatConversation::where(function ($q) use ($userIdA, $userIdB) {
            $q->where('user_id_1', $userIdA)
                ->where('user_id_2', $userIdB);
        })->orWhere(function ($q) use ($userIdA, $userIdB) {
            $q->where('user_id_1', $userIdB)
                ->where('user_id_2', $userIdA);
        })->first();

        if (!$conversation) {
            [$userId1, $userId2] = $userIdA < $userIdB
                ? [$userIdA, $userIdB]
                : [$userIdB, $userIdA];

            $conversation = ChatConversation::create([
                'user_id_1' => $userId1,
                'user_id_2' => $userId2,
                'is_active' => true,
            ]);
        }

        return $this->toEntity($conversation);
    }

    public function updateLastMessage(int $conversationId, int $lastMessageId, DateTime $lastMessageAt): void
    {
        ChatConversation::where('id', $conversationId)
            ->update([
                'last_message_id' => $lastMessageId,
                'last_message_at' => $lastMessageAt->format('Y-m-d H:i:s'),
            ]);
    }

    private function toEntity(ChatConversation $model): ChatConversationEntity
    {
        $user1 = $model->user1
            ? [
                'id' => $model->user1->id,
                'first_name' => $model->user1->first_name,
                'last_name' => $model->user1->last_name,
                'profile_img' => $model->user1->profile_img
                    ? asset('storage/profile_images/' . $model->user1->profile_img)
                    : null,
            ]
            : null;

        $user2 = $model->user2
            ? [
                'id' => $model->user2->id,
                'first_name' => $model->user2->first_name,
                'last_name' => $model->user2->last_name,
                'profile_img' => $model->user2->profile_img
                    ? asset('storage/profile_images/' . $model->user2->profile_img)
                    : null,
            ]
            : null;

        $currentUserId = auth()->id();
        $unreadCount = $model->messages
            ->filter(fn($msg) => !$msg->is_read && $msg->sender_id !== $currentUserId)
            ->count();

        return new ChatConversationEntity(
            id: $model->id,
            user_id_1: $model->user_id_1,
            user_id_2: $model->user_id_2,
            last_message_id: $model->last_message_id,
            last_message_at: $model->last_message_at?->toDateTime(),
            is_active: $model->is_active,
            created_at: $model->created_at?->toDateTime(),
            updated_at: $model->updated_at?->toDateTime(),
            user1: $user1,
            user2: $user2,
            last_message: $model->lastMessage
                ? [
                    'id' => $model->lastMessage->id,
                    'message' => $model->lastMessage->message,
                    'is_read' => $model->lastMessage->is_read,
                    'sender_id' => $model->lastMessage->sender_id,
                ]
                : [],
            unread_count: $unreadCount
        );
    }
}
