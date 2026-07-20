<?php

namespace App\Services;

use App\Models\DepartmentModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;
use Config\Ims;

class DepartmentService
{
    public function __construct(
        private readonly DepartmentModel $departmentModel = new DepartmentModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function list(): array
    {
        return $this->departmentModel->orderBy('department_id', 'ASC')->findAll();
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{success: bool, message: string, department_id?: int}
     */
    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $departmentId = (int) ($payload['department_id'] ?? 0);
        $departmentName = trim((string) ($payload['department_name'] ?? ''));
        $departmentCode = trim((string) ($payload['department_code'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $isActive = (isset($payload['is_active']) && (string) $payload['is_active'] === '1') ? 1 : 0;

        if ($departmentName === '') {
            return ['success' => false, 'message' => 'Department name is required.'];
        }

        $duplicate = $this->departmentModel->where('department_code', $departmentCode)
            ->where('department_id !=', $departmentId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Department code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'department_name' => $departmentName,
            'department_code' => $departmentCode === '' ? null : $departmentCode,
            'description' => $description === '' ? null : $description,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($departmentId > 0) {
            $oldData = $this->departmentModel->find($departmentId);
            $this->departmentModel->db->transStart();
            $this->departmentModel->update($departmentId, $data);
            $this->departmentModel->db->transComplete();

            if (! $this->departmentModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update department.'];
            }

            $this->activityLogService->record(
                'Updated department',
                'department',
                $departmentId,
                $userId,
                $request,
            );
            $this->auditLogService->record(
                'departments',
                $departmentId,
                'UPDATE',
                $oldData,
                $this->departmentModel->find($departmentId),
                $userId,
                $request,
            );

            return ['success' => true, 'message' => 'Department updated successfully.', 'department_id' => $departmentId];
        }

        $data['created_by'] = $userId;
        $this->departmentModel->db->transStart();
        $departmentId = (int) $this->departmentModel->insert($data);
        $this->departmentModel->db->transComplete();

        if (! $this->departmentModel->db->transStatus() || $departmentId <= 0) {
            return ['success' => false, 'message' => 'Unable to create department.'];
        }

        $newData = $this->departmentModel->find($departmentId);
        $this->activityLogService->record(
            'Created department',
            'department',
            $departmentId,
            $userId,
            $request,
        );
        $this->auditLogService->record(
            'departments',
            $departmentId,
            'INSERT',
            null,
            $newData,
            $userId,
            $request,
        );

        return ['success' => true, 'message' => 'Department created successfully.', 'department_id' => $departmentId];
    }

    /**
     * @return array{success: bool, message: string}
     */
    public function delete(int $departmentId, IncomingRequest $request, Session $session): array
    {
        if ($departmentId <= 0) {
            return ['success' => false, 'message' => 'Department id is required.'];
        }

        $department = $this->departmentModel->find($departmentId);

        if ($department === null) {
            return ['success' => false, 'message' => 'Department not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->departmentModel->db->transStart();
        $this->departmentModel->delete($departmentId);
        $this->departmentModel->db->transComplete();

        if (! $this->departmentModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete department.'];
        }

        $this->activityLogService->record(
            'Deleted department',
            'department',
            $departmentId,
            $userId,
            $request,
        );
        $this->auditLogService->record(
            'departments',
            $departmentId,
            'DELETE',
            $department,
            null,
            $userId,
            $request,
        );

        return ['success' => true, 'message' => 'Department deleted successfully.'];
    }
}
