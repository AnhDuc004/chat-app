<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\ChatMessageEntity;
use App\Domain\Repositories\ChatMessageRepositoryInterface;
use App\Models\ChatConversation;
use App\Models\ChatMessage;

class EloquentChatMessageRepository implements ChatMessageRepositoryInterface
{
    public function getMessages(int $userId, int $conversationId): array
    {
        $unreadMessages = ChatMessage::where('conversation_id', $conversationId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->orderBy('created_at')
            ->get();

        if ($unreadMessages->isNotEmpty()) {
            $firstUnread = $unreadMessages->first();

            $beforeMessages = ChatMessage::where('conversation_id', $conversationId)
                ->where(function ($query) use ($userId) {
                    $query->where('sender_id', $userId)
                        ->orWhere('receiver_id', $userId);
                })
                ->where('created_at', '<', $firstUnread->created_at)
                ->orderByDesc('created_at')
                ->limit(max(0, 10 - $unreadMessages->count()))
                ->get();

            $messages = $beforeMessages->reverse()->merge($unreadMessages)->sortByDesc('created_at');
        } else {
            $messages = ChatMessage::where('conversation_id', $conversationId)
                ->where(function ($query) use ($userId) {
                    $query->where('sender_id', $userId)
                        ->orWhere('receiver_id', $userId);
                })
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        }

        return $messages
            ->sortByDesc('created_at')
            ->map(fn(ChatMessage $model) => $this->toEntity($model)->toArray())
            ->values()
            ->all();
    }

    public function loadOlder(int $userId, int $conversationId, string $before): array
    {
        return ChatMessage::where('conversation_id', $conversationId)
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
            })
            ->where('created_at', '<', $before)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn(ChatMessage $model) => $this->toEntity($model)->toArray())
            ->all();
    }

    public function updateMessageStatus(array $messageIds): void
    {
        ChatMessage::whereIn('id', $messageIds)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public function createMessage(array $data): ChatMessageEntity
    {

        $this->markMessagesAsRead($data['conversation_id'], $data['sender_id']);

        $message = ChatMessage::create([
            'conversation_id' => $data['conversation_id'],
            'sender_id'       => $data['sender_id'],
            'receiver_id'     => $data['receiver_id'],
            'message'         => $data['message'] ?? '',
            'message_type'    => $data['message_type'] ?? 'text',
            'attachment_url'  => $data['attachment_url'] ?? null,
            'is_read'         => false,
        ]);

        return $this->toEntity($message);
    }

    protected function markMessagesAsRead(int $conversationId, int $userId): void
    {
        ChatMessage::where('conversation_id', $conversationId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    private function toEntity(ChatMessage $model): ChatMessageEntity
    {
        $sender = $model->sender
            ? [
                'id' => $model->sender->id,
                'first_name' => $model->sender->first_name,
                'last_name' => $model->sender->last_name,
                'profile_img' => $model->sender->profile_img
                    ? asset('storage/profile_images/' . $model->sender->profile_img)
                    : null,
            ]
            : null;

        $receiver = $model->receiver
            ? [
                'id' => $model->receiver->id,
                'first_name' => $model->receiver->first_name,
                'last_name' => $model->receiver->last_name,
                'profile_img' => $model->receiver->profile_img
                    ? asset('storage/profile_images/' . $model->receiver->profile_img)
                    : null,
            ]
            : null;

        return new ChatMessageEntity(
            id: $model->id,
            conversation_id: $model->conversation_id,
            sender_id: $model->sender_id,
            receiver_id: $model->receiver_id,
            message: $model->message,
            message_type: $model->message_type,
            attachment_url: $model->attachment_url,
            is_read: $model->is_read,
            read_at: $model->read_at?->toDateTime(),
            created_at: $model->created_at?->toDateTime(),
            sender: $sender,
            receiver: $receiver,
        );
    }
}
