<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Helpers\DomainException;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Admin\AssignRoleRequest;
use App\Http\Requests\Admin\CreateUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Application\Services\UserManageServiceInterface;
use App\Application\UseCases\Admin\UserManage\CreateUserUseCase;
use App\Application\UseCases\Admin\UserManage\UpdateUserUseCase;
use App\Application\UseCases\Admin\UserManage\GetAllUsersUseCase;
use App\Application\UseCases\Admin\UserManage\GetUserByIdUseCase;
use App\Application\UseCases\Admin\UserManage\PaginateUserUseCase;
use App\Application\UseCases\Admin\UserManage\GetTopProvidersUseCase;
use App\Application\UseCases\Admin\UserManage\AssignRoleAndPermissionsUseCase;

class UserManageController
{
    public function __construct(
        private CreateUserUseCase $createUserUseCase,
        private GetUserByIdUseCase $getUserByIdUseCase,
        private GetAllUsersUseCase $getAllUsersUseCase,
        private UpdateUserUseCase $updateUserUseCase,
        private AssignRoleAndPermissionsUseCase $assignRoleAndPermissionsUseCase,
        private PaginateUserUseCase $paginateUseCase,
        private GetTopProvidersUseCase $topProviderUseCase,
    ) {}

    public function listUsers()
    {
        try {
            $users = $this->getAllUsersUseCase->execute();
            $data = array_map(fn($user) => $user->toArray(), $users);
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getUserById($id)
    {
        try {
            $user = $this->getUserByIdUseCase->execute($id);

            return ApiResponse::success($user->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function createUser(CreateUserRequest $request)
    {
        try {
            $data = $request->validated();
            $user = $this->createUserUseCase->execute($data);
            return ApiResponse::success($user->toArray(), 201);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function updateUser(UpdateUserRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $user = $this->updateUserUseCase->execute($id, $data);
            return ApiResponse::success($user->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function assignRoleAndPermissions(AssignRoleRequest $request, int $id)
    {
        try {
            $data = $request->validated();

            $this->assignRoleAndPermissionsUseCase->execute(
                $id,
                $data['roles'],
                $data['permissions'] ?? []
            );

            return ApiResponse::success([], 'Phân quyền thành công');
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), 404);
        }
    }

    public function listUsersPaginate(Request $request)
    {
        try {
            $perPage = (int) $request->query('per_page', 10);
            $page = (int) $request->query('page', 1);
            $filters = array_filter([

                'status' => $request->query('status'),
            ], fn($v) => !is_null($v));

            $search = $request->query('search');
            $result = $this->paginateUseCase->execute($perPage, $page, $filters, $search);
            $data = [
                'data' => array_map(fn($s) => $s->toArray(), $result['data'] ?? []),
                'meta' => $result['meta'] ?? null,
            ];


            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function topProviders()
    {
        $topProviders = $this->topProviderUseCase->execute(10);

        return response()->json([
            'data' => $topProviders,
            'message' => 'Top 10 nhà cung cấp dịch vụ',
        ]);
    }
}
