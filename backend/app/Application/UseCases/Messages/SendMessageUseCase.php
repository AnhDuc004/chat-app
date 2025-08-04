<?php

namespace App\Application\UseCases\Messages;

use App\Domain\Entities\MessageEntity;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Application\Services\AuthServiceInterface;
use App\Application\Services\MessageServiceInterface;
use App\Domain\Repositories\UploadedFileRepositoryInterface;
use App\Events\MessageSent;
use Illuminate\Http\UploadedFile;

class SendMessageUseCase
{
    public function __construct(
        private MessageRepositoryInterface $messageRepo,
        private AuthServiceInterface $authService,
        private MessageServiceInterface $messageService,
        private UploadedFileRepositoryInterface $uploadedFileRepo,
    ) {}

    public function execute(array $data): MessageEntity
    {
        $user = $this->authService->getCurrentUser();

        $message = new MessageEntity(
            id: null,
            room_id: $data['room_id'],
            room: [],
            user_id: $user->getId(),
            user: [],
            content: $data['content'] ?? null,
            type: $data['type'] ?? 'text',
            status: 'sent',
            metadata: $data['metadata'] ?? null,
            sent_at: new \DateTime(),
            created_at: new \DateTime(),
            updated_at: new \DateTime()
        );

        $savedMessage = $this->messageRepo->save($message);

        // Trường hợp 1: File được gửi trực tiếp (cách cũ)
        if (isset($data['file']) && $data['file'] instanceof UploadedFile) {
            $file = $data['file'];
            $path = $file->store('uploads/messages', 'public');

            $this->uploadedFileRepo->store([
                'message_id' => $savedMessage->getId(),
                'type' => $file->getClientMimeType(),
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'uploaded_by' => $user->getId(),
            ]);
        }

        // Trường hợp 2: File đã được upload trước (có file_id trong metadata)
        if (isset($data['metadata']['file_id'])) {
            $fileId = $data['metadata']['file_id'];

            // Cập nhật message_id cho file đã upload
            $this->uploadedFileRepo->updateMessageId($fileId, $savedMessage->getId());
        }

        $fullMessage = $this->messageRepo->findByIdWithRelations($savedMessage->getId());

        event(new MessageSent($fullMessage));

        return $fullMessage;
    }
}
