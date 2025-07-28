<?php

namespace App\Infrastructure\Actions;

use App\Models\User;

class AssignRoleToUser
{
    public function execute(int $userId, array $roles = [], array $permissions = []): void
    {
        $user = User::findOrFail($userId);
        $user->syncRoles([$roles]);

        if (!empty($permissions)) {
            $user->syncPermissions($permissions);
        }
    }
}
