<?php

namespace App\Application\UseCases\Messages;

use App\Domain\Repositories\MessageStatusRepositoryInterface;

class GetMessageReadersUseCase
{
    public function __construct(
        private MessageStatusRepositoryInterface $repo
    ) {}

    public function execute(int $messageId): array
    {
        return $this->repo->getReadersByMessage($messageId);
    }
}
