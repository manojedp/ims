<?php

namespace App\Models;

use CodeIgniter\Model;

class RolePermissionModel extends Model
{
    protected $table = 'role_permissions';
    protected $primaryKey = 'role_permission_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['role_id', 'permission_id', 'created_by'];

    public function roleHasPermission(int $roleId, string $permissionCode): bool
    {
        return $this->select('role_permissions.role_permission_id')
            ->join('permissions', 'permissions.permission_id = role_permissions.permission_id')
            ->where('role_permissions.role_id', $roleId)
            ->where('permissions.permission_code', $permissionCode)
            ->where('permissions.is_active', 1)
            ->first() !== null;
    }
}
