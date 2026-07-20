<?php

namespace App\Services;

use App\Models\PriorityModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Session\Session;

class PriorityService
{
    public function __construct(
        private readonly PriorityModel $priorityModel = new PriorityModel(),
        private readonly ActivityLogService $activityLogService = new ActivityLogService(),
        private readonly AuditLogService $auditLogService = new AuditLogService(),
    ) {
    }

    public function list(): array
    {
        return $this->priorityModel->orderBy('priority_id', 'ASC')->findAll();
    }

    public function save(array $payload, IncomingRequest $request, Session $session): array
    {
        $priorityId = (int) ($payload['priority_id'] ?? 0);
        $priorityName = trim((string) ($payload['priority_name'] ?? ''));
        $priorityCode = trim((string) ($payload['priority_code'] ?? ''));
        $slaMinutes = (int) ($payload['sla_minutes'] ?? 0);
        $colorCode = trim((string) ($payload['color_code'] ?? ''));
        $isActive = isset($payload['is_active']) && (string) $payload['is_active'] === '1' ? 1 : 0;

        if ($priorityName === '') {
            return ['success' => false, 'message' => 'Priority name is required.'];
        }

        $duplicate = $this->priorityModel->where('priority_code', $priorityCode)->where('priority_id !=', $priorityId)->first();
        if ($duplicate !== null) {
            return ['success' => false, 'message' => 'Priority code must be unique.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $data = [
            'priority_name' => $priorityName,
            'priority_code' => $priorityCode === '' ? null : $priorityCode,
            'sla_minutes' => $slaMinutes > 0 ? $slaMinutes : null,
            'color_code' => $colorCode === '' ? null : $colorCode,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];

        if ($priorityId > 0) {
            $oldData = $this->priorityModel->find($priorityId);
            $this->priorityModel->db->transStart();
            $this->priorityModel->update($priorityId, $data);
            $this->priorityModel->db->transComplete();
            if (! $this->priorityModel->db->transStatus()) {
                return ['success' => false, 'message' => 'Unable to update priority.'];
            }
            $this->activityLogService->record('Updated priority', 'priority', $priorityId, $userId, $request);
            $this->auditLogService->record('priorities', $priorityId, 'UPDATE', $oldData, $this->priorityModel->find($priorityId), $userId, $request);
            return ['success' => true, 'message' => 'Priority updated successfully.', 'priority_id' => $priorityId];
        }

        $data['created_by'] = $userId;
        $this->priorityModel->db->transStart();
        $priorityId = (int) $this->priorityModel->insert($data);
        $this->priorityModel->db->transComplete();
        if (! $this->priorityModel->db->transStatus() || $priorityId <= 0) {
            return ['success' => false, 'message' => 'Unable to create priority.'];
        }

        $newData = $this->priorityModel->find($priorityId);
        $this->activityLogService->record('Created priority', 'priority', $priorityId, $userId, $request);
        $this->auditLogService->record('priorities', $priorityId, 'INSERT', null, $newData, $userId, $request);

        return ['success' => true, 'message' => 'Priority created successfully.', 'priority_id' => $priorityId];
    }

    public function delete(int $priorityId, IncomingRequest $request, Session $session): array
    {
        if ($priorityId <= 0) {
            return ['success' => false, 'message' => 'Priority id is required.'];
        }

        $priority = $this->priorityModel->find($priorityId);
        if ($priority === null) {
            return ['success' => false, 'message' => 'Priority not found.'];
        }

        $currentUser = $session->get(config('Ims')->sessionUserKey);
        $userId = is_array($currentUser) && isset($currentUser['user_id']) ? (int) $currentUser['user_id'] : null;

        $this->priorityModel->db->transStart();
        $this->priorityModel->delete($priorityId);
        $this->priorityModel->db->transComplete();
        if (! $this->priorityModel->db->transStatus()) {
            return ['success' => false, 'message' => 'Unable to delete priority.'];
        }

        $this->activityLogService->record('Deleted priority', 'priority', $priorityId, $userId, $request);
        $this->auditLogService->record('priorities', $priorityId, 'DELETE', $priority, null, $userId, $request);

        return ['success' => true, 'message' => 'Priority deleted successfully.'];
    }
}
