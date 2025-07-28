<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Noti\NotiUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;

class NotificationController
{
    public function __construct(private NotiUseCase $notiUC) {}
    public function getNotis()
    {
        try {
            $data = $this->notiUC->getNotis();
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }
}
