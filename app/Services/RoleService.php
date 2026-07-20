<?php

namespace App\Services;

use App\Models\RoleModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class RoleService
{
    public function __construct(
        private readonly RoleModel $roleModel = new RoleModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->roleModel->orderBy('role_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $roleId = (int) ($payload['role_id'] ?? 0);
        $roleName = trim((string) ($payload['role_name'] ?? ''));
        $roleCode = trim((string) ($payload['role_code'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($roleName === '') {
            return ['success' => false, 'message' => 'Role name is required.'];
        }

        $duplicate = $this->roleModel->where('role_code', $roleCode)->where('role_id !=', $roleId)->first();
        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Role code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'role_name' => $roleName,
            'role_code' => $roleCode === '' ? null : $roleCode,
            'description' => $description === '' ? null : $description,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($roleId > 0) {
            $oldData = $this->roleModel->find($roleId);
            $this->roleModel->db->transStart();
            $this->roleModel->update($roleId, $data);
            $this->roleModel->db->transComplete();
            if (! $this->roleModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update role.'];
            }
            $this->activityLogService->record('Updated role', 'role', $roleId, $userId, $request);
            $this->auditLogService->record('roles', $roleId, 'UPDATE', $oldData, $this->roleModel->find($roleId), $userId, $request);
            return ['success' => true, 'message' => 'Role updated successfully.', 'role_id' => $roleId];
        }

        $data['created_by'] = $userId;
        $this->roleModel->db->transStart();
        $roleId = (int) $this->roleModel->insert($data);
        $this->roleModel->db->transComplete();
        if (! $this->roleModel->db->transStatus() || $roleId <= 0) {
            return ['success' => false, 'message' => 'Unable to create role.'];
        }

        $newData = $this->roleModel->find($roleId);
        $this->activityLogService->record('Created role', 'role', $roleId, $userId, $request);
        $this->auditLogService->record('roles', $roleId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Role created successfully.', 'role_id' => $roleId];
    }

    public function delete(int $roleId, IncomingRequest $request, Session $session): array
    {
        if ($roleId <= 0) {
            return ['success' => false, 'message' => 'Role id is required.'];
        }

        $role = $this->roleModel->find($roleId);
        if ($role === null) {
            return ['success' => false, 'message' => 'Role not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->roleModel->db->transStart();
        $this->roleModel->delete($roleId);
        $this->roleModel->db->transComplete();
        if (! $this->roleModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete role.'];
        }

        $this->activityLogService->record('Deleted role', 'role', $roleId, $userId, $request);
        $this->auditLogService->record('roles', $roleId, 'DELETE', $role, null, $userId, $request);

        return ['success' => true, 'message' => 'Role deleted successfully.'];
    }
}
