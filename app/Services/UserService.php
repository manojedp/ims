<?php

namespace App\Services;

use App\Models\UserModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class UserService
{
    public function __construct(
        private readonly UserModel $userModel = new UserModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->userModel->select('users.*, roles.role_name')
            ->join('roles', 'roles.role_id = users.role_id', 'left')
            ->orderBy('users.user_id', 'ASC')
            ->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $userId = (int) ($payload['user_id'] ?? 0);
        $employeeNo = trim((string) ($payload['employee_no'] ?? ''));
        $username = trim((string) ($payload['username'] ?? ''));
        $password = trim((string) ($payload['password_hash'] ?? ''));
        $fullName = trim((string) ($payload['full_name'] ?? ''));
        $email = trim((string) ($payload['email'] ?? ''));
        $mobile = trim((string) ($payload['mobile'] ?? ''));
        $roleId = (int) ($payload['role_id'] ?? 0);
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($username === '' || $fullName === '' || $roleId <= 0) {
            return ['success' => false, 'message' => 'Username, full name, and role are required.'];
        }

        if ($password !== '' && $userId <= 0) {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $passwordHash = null;
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userIdFromSession = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'employee_no' => $employeeNo === '' ? null : $employeeNo,
            'username' => $username,
            'full_name' => $fullName,
            'email' => $email === '' ? null : $email,
            'mobile' => $mobile === '' ? null : $mobile,
            'role_id' => $roleId,
            'is_active' => $isActive,
            'updated_by' => $userIdFromSession,
        ];

        if ($passwordHash !== null) {
            $data['password_hash'] = $passwordHash;
        }

        if ($userId > 0) {
            $oldData = $this->userModel->find($userId);
            $this->userModel->db->transStart();
            $this->userModel->update($userId, $data);
            $this->userModel->db->transComplete();
            if (! $this->userModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update user.'];
            }
            $this->activityLogService->record('Updated user', 'user', $userId, $userIdFromSession, $request);
            $this->auditLogService->record('users', $userId, 'UPDATE', $oldData, $this->userModel->find($userId), $userIdFromSession, $request);
            return ['success' => true, 'message' => 'User updated successfully.', 'user_id' => $userId];
        }

        $data['created_by'] = $userIdFromSession;
        $this->userModel->db->transStart();
        $userId = (int) $this->userModel->insert($data);
        $this->userModel->db->transComplete();
        if (! $this->userModel->db->transStatus() || $userId <= 0) {
            return ['success' => false, 'message' => 'Unable to create user.'];
        }

        $newData = $this->userModel->find($userId);
        $this->activityLogService->record('Created user', 'user', $userId, $userIdFromSession, $request);
        $this->auditLogService->record('users', $userId, 'INSERT', null, $newData, $userIdFromSession, $request);

        return ['success' => true, 'message' => 'User created successfully.', 'user_id' => $userId];
    }

    public function delete(int $userId, IncomingRequest $request, Session $session): array
    {
        if ($userId <= 0) {
            return ['success' => false, 'message' => 'User id is required.'];
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return ['success' => false, 'message' => 'User not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userIdFromSession = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->userModel->db->transStart();
        $this->userModel->delete($userId);
        $this->userModel->db->transComplete();
        if (! $this->userModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete user.'];
        }

        $this->activityLogService->record('Deleted user', 'user', $userId, $userIdFromSession, $request);
        $this->auditLogService->record('users', $userId, 'DELETE', $user, null, $userIdFromSession, $request);

        return ['success' => true, 'message' => 'User deleted successfully.'];
    }
}
