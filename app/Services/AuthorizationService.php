<?php

namespace App\Services;

use App\Models\RolePermissionModel;

class AuthorizationService
{
    public function __construct(private readonly RolePermissionModel $rolePermissionModel = new RolePermissionModel())
    {
    }

    public function hasPermission(int $roleId, string $permissionCode): bool
    {
        return $this->rolePermissionModel->roleHasPermission($roleId, $permissionCode);
    }
}
