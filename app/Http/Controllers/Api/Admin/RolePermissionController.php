<?php

namespace App\Http\Controllers\Api\Admin;

use App\Application\UseCases\RolePermission\GetRolePermissionDataUseCase;
use Illuminate\Http\Request;

class RolePermissionController
{
    public function __construct(
        private GetRolePermissionDataUseCase $getRolePermissionDataUseCase,
    ) {}


    public function getRolePermissionData(Request $request)
    {
        $userId = $request['user_id'];
        $userId = is_numeric($userId) ? (int) $userId : null;

        $data = $this->getRolePermissionDataUseCase->execute($userId);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
