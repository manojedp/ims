<?php

namespace App\Services;

use App\Models\DesignationModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class DesignationService
{
    public function __construct(
        private readonly DesignationModel $designationModel = new DesignationModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->designationModel->orderBy('designation_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $designationId = (int) ($payload['designation_id'] ?? 0);
        $designationName = trim((string) ($payload['designation_name'] ?? ''));
        $designationCode = trim((string) ($payload['designation_code'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($designationName === '') {
            return ['success' => false, 'message' => 'Designation name is required.'];
        }

        $duplicate = $this->designationModel->where('designation_code', $designationCode)
            ->where('designation_id !=', $designationId)
            ->first();

        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Designation code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'designation_name' => $designationName,
            'designation_code' => $designationCode === '' ? null : $designationCode,
            'description' => $description === '' ? null : $description,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($designationId > 0) {
            $oldData = $this->designationModel->find($designationId);
            $this->designationModel->db->transStart();
            $this->designationModel->update($designationId, $data);
            $this->designationModel->db->transComplete();

            if (! $this->designationModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update designation.'];
            }

            $this->activityLogService->record('Updated designation', 'designation', $designationId, $userId, $request);
            $this->auditLogService->record('designations', $designationId, 'UPDATE', $oldData, $this->designationModel->find($designationId), $userId, $request);

            return ['success' => true, 'message' => 'Designation updated successfully.', 'designation_id' => $designationId];
        }

        $data['created_by'] = $userId;
        $this->designationModel->db->transStart();
        $designationId = (int) $this->designationModel->insert($data);
        $this->designationModel->db->transComplete();

        if (! $this->designationModel->db->transStatus() || $designationId <= 0) {
            return ['success' => false, 'message' => 'Unable to create designation.'];
        }

        $newData = $this->designationModel->find($designationId);
        $this->activityLogService->record('Created designation', 'designation', $designationId, $userId, $request);
        $this->auditLogService->record('designations', $designationId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Designation created successfully.', 'designation_id' => $designationId];
    }

    public function delete(int $designationId, IncomingRequest $request, Session $session): array
    {
        if ($designationId <= 0) {
            return ['success' => false, 'message' => 'Designation id is required.'];
        }

        $designation = $this->designationModel->find($designationId);

        if ($designation === null) {
            return ['success' => false, 'message' => 'Designation not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->designationModel->db->transStart();
        $this->designationModel->delete($designationId);
        $this->designationModel->db->transComplete();

        if (! $this->designationModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete designation.'];
        }

        $this->activityLogService->record('Deleted designation', 'designation', $designationId, $userId, $request);
        $this->auditLogService->record('designations', $designationId, 'DELETE', $designation, null, $userId, $request);

        return ['success' => true, 'message' => 'Designation deleted successfully.'];
    }
}
