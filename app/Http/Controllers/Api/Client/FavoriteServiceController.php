<?php

namespace App\Http\Controllers\Api\Client;

use App\Application\UseCases\Client\FavoriteService\AddFavoriteUseCase;
use App\Application\UseCases\Client\FavoriteService\ListFavoritesUseCase;
use App\Application\UseCases\Client\FavoriteService\RemoveFavoriteUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Client\AddFavoriteRequest;
use App\Http\Requests\Client\DeleteFavoriteRequest;
use Illuminate\Http\Request;

class FavoriteServiceController
{

    public function __construct(
        protected AddFavoriteUseCase $addUC,
        protected RemoveFavoriteUseCase $removeUC,
        protected ListFavoritesUseCase $listUC
    ) {}

    public function add(AddFavoriteRequest $request)
    {
        try {
            $user = auth()->user();
            $data = $request->validated();
            $favorite = $this->addUC->execute($user->id, $data['service_id']);

            return ApiResponse::success($favorite->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function remove(int $serviceId)
    {
        try {
            $this->removeUC->execute($serviceId);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }


    public function list()
    {
        $user = auth()->user();
        $favorites = $this->listUC->execute($user->id);

        return ApiResponse::success($favorites);
    }
}
