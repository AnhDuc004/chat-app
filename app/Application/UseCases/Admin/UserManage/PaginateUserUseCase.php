<?php

namespace App\Application\UseCases\Admin\UserManage;

use App\Application\Services\UserManageServiceInterface;

class PaginateUserUseCase
{
    public function __construct(
        protected UserManageServiceInterface $userManageService
    ) {}

    public function execute(int $perPage, int $page, array $filters, ?string $search): array
    {
        $paginator = $this->userManageService->paginate($perPage, $page, $filters, $search);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        ];
    }
}
